<?php
require_once 'config.php';
require_once 'includes/Database.php';
require_once 'includes/Security.php';
require_once 'includes/Helper.php';

session_start();
Security::requireLogin('Login1.php');

$user_id = (int)$_SESSION['id'];
$db = Database::getInstance();

// Get cart items
$cartItems = $db->getRows(
    "SELECT ut.id, it.item_code, it.item_name, it.price, ut.quantity 
     FROM users_items ut 
     INNER JOIN market it ON it.item_code = ut.item_id 
     WHERE ut.user_id = ? AND ut.status = 'Added to cart'",
    'i',
    [$user_id]
);

if (empty($cartItems)) {
    Helper::redirect('cart.php', 'Your cart is empty.');
}

$total = 0;
foreach ($cartItems as $item) {
    $total += $item['price'] * $item['quantity'];
}

// Get user shipping addresses
$shippingAddresses = $db->getRows(
    "SELECT * FROM shipping_addresses WHERE user_id = ? ORDER BY is_default DESC, created_at DESC",
    'i',
    [$user_id]
);

// Get user info
$user = $db->getRow("SELECT * FROM user WHERE id = ?", 'i', [$user_id]);

// Process checkout
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['place_order'])) {
    $csrfToken = $_POST['csrf_token'] ?? '';
    if (!Security::verifyCSRFToken($csrfToken)) {
        Helper::redirect('checkout.php', 'Invalid security token.');
    }
    
    $shipping_id = (int)($_POST['shipping_address'] ?? 0);
    $payment_method = Security::sanitize($_POST['payment_method'] ?? 'cash_on_delivery');
    
    if ($shipping_id > 0) {
        $shipping = $db->getRow("SELECT * FROM shipping_addresses WHERE address_id = ? AND user_id = ?", 'ii', [$shipping_id, $user_id]);
    } else {
        // Use form data
        $shipping = [
            'full_name' => Security::sanitize($_POST['full_name'] ?? ''),
            'phone' => Security::sanitize($_POST['phone'] ?? ''),
            'address_line1' => Security::sanitize($_POST['address_line1'] ?? ''),
            'address_line2' => Security::sanitize($_POST['address_line2'] ?? ''),
            'city' => Security::sanitize($_POST['city'] ?? ''),
            'postal_code' => Security::sanitize($_POST['postal_code'] ?? ''),
            'country' => Security::sanitize($_POST['country'] ?? 'Sri Lanka')
        ];
    }
    
    if (empty($shipping['full_name']) || empty($shipping['address_line1'])) {
        Helper::redirect('checkout.php', 'Please provide complete shipping address.');
    }
    
    // Generate order number
    $orderNumber = 'ORD' . date('Ymd') . str_pad($user_id, 4, '0', STR_PAD_LEFT) . rand(1000, 9999);
    $shippingAddress = $shipping['full_name'] . "\n" . 
                      $shipping['phone'] . "\n" . 
                      $shipping['address_line1'] . "\n" . 
                      ($shipping['address_line2'] ?? '') . "\n" . 
                      $shipping['city'] . ', ' . ($shipping['postal_code'] ?? '') . "\n" . 
                      $shipping['country'];
    
    // Create order
    $db->beginTransaction();
    
    try {
        $orderId = $db->execute(
            "INSERT INTO orders (user_id, order_number, total_amount, shipping_address, payment_method, payment_status, order_status) 
             VALUES (?, ?, ?, ?, ?, 'pending', 'processing')",
            'issss',
            [$user_id, $orderNumber, $total + 200, $shippingAddress, $payment_method]
        );
        
        if (!$orderId) {
            throw new Exception('Failed to create order');
        }
        
        $orderId = $db->lastInsertId();
        
        // Update cart items with order ID
        foreach ($cartItems as $item) {
            $db->execute(
                "UPDATE users_items SET status = 'Confirmed', order_id = ? WHERE id = ?",
                'si',
                [$orderNumber, $item['id']]
            );
            
            // Update product quantity
            $db->execute(
                "UPDATE market SET quantity = quantity - ? WHERE item_code = ?",
                'ii',
                [$item['quantity'], $item['item_code']]
            );
        }
        
        // Create notification
        $db->execute(
            "INSERT INTO notifications (user_id, type, title, message, link) VALUES (?, 'order', 'Order Placed', ?, ?)",
            'iss',
            [$user_id, "Your order #{$orderNumber} has been placed successfully!", "order_history.php?order={$orderNumber}"]
        );
        
        $db->commit();
        
        Helper::redirect('order_success.php?order=' . $orderNumber, 'Order placed successfully!');
    } catch (Exception $e) {
        $db->rollback();
        Helper::redirect('checkout.php', 'Order failed. Please try again.');
    }
}

$csrfToken = Security::generateCSRFToken();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Checkout - <?php echo SITE_NAME; ?></title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <link href="img/favicon.ico" rel="icon">
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600&family=Roboto:wght@500;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
</head>
<body>
    <?php include 'header_enhanced.php'; ?>
    
    <div class="container mb-5 mt-4">
        <h2 class="mb-4">Checkout</h2>
        
        <form method="POST" action="checkout.php">
            <input type="hidden" name="csrf_token" value="<?php echo $csrfToken; ?>">
            
            <div class="row">
                <div class="col-lg-8">
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5>Shipping Address</h5>
                        </div>
                        <div class="card-body">
                            <?php if (!empty($shippingAddresses)): ?>
                                <div class="mb-3">
                                    <label class="form-label">Select Saved Address</label>
                                    <select class="form-select" name="shipping_address" id="shipping_select" onchange="toggleAddressForm()">
                                        <option value="0">Add New Address</option>
                                        <?php foreach ($shippingAddresses as $addr): ?>
                                            <option value="<?php echo $addr['address_id']; ?>">
                                                <?php echo Security::escape($addr['full_name'] . ' - ' . $addr['address_line1'] . ', ' . $addr['city']); ?>
                                                <?php if ($addr['is_default']): ?> (Default)<?php endif; ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            <?php endif; ?>
                            
                            <div id="address_form">
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label class="form-label">Full Name *</label>
                                        <input type="text" class="form-control" name="full_name" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Phone *</label>
                                        <input type="tel" class="form-control" name="phone" required>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Address Line 1 *</label>
                                    <input type="text" class="form-control" name="address_line1" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Address Line 2</label>
                                    <input type="text" class="form-control" name="address_line2">
                                </div>
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label class="form-label">City *</label>
                                        <input type="text" class="form-control" name="city" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Postal Code</label>
                                        <input type="text" class="form-control" name="postal_code">
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Country</label>
                                    <input type="text" class="form-control" name="country" value="Sri Lanka" required>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="card">
                        <div class="card-header">
                            <h5>Payment Method</h5>
                        </div>
                        <div class="card-body">
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="radio" name="payment_method" value="cash_on_delivery" id="cod" checked>
                                <label class="form-check-label" for="cod">
                                    Cash on Delivery
                                </label>
                            </div>
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="radio" name="payment_method" value="bank_transfer" id="bank">
                                <label class="form-check-label" for="bank">
                                    Bank Transfer
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4">
                    <div class="card">
                        <div class="card-header">
                            <h5>Order Summary</h5>
                        </div>
                        <div class="card-body">
                            <?php foreach ($cartItems as $item): ?>
                                <div class="d-flex justify-content-between mb-2">
                                    <span><?php echo Security::escape($item['item_name']); ?> x<?php echo $item['quantity']; ?></span>
                                    <span><?php echo Helper::formatCurrency($item['price'] * $item['quantity']); ?></span>
                                </div>
                            <?php endforeach; ?>
                            <hr>
                            <div class="d-flex justify-content-between mb-2">
                                <span>Subtotal:</span>
                                <span><?php echo Helper::formatCurrency($total); ?></span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span>Shipping:</span>
                                <span>Rs. 200.00</span>
                            </div>
                            <hr>
                            <div class="d-flex justify-content-between">
                                <strong>Total:</strong>
                                <strong class="text-primary"><?php echo Helper::formatCurrency($total + 200); ?></strong>
                            </div>
                            <button type="submit" name="place_order" class="btn btn-primary w-100 mt-3">
                                <i class="bi bi-check-circle"></i> Place Order
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
    
    <script>
        function toggleAddressForm() {
            const select = document.getElementById('shipping_select');
            const form = document.getElementById('address_form');
            if (select.value === '0') {
                form.style.display = 'block';
                form.querySelectorAll('input').forEach(input => input.required = true);
            } else {
                form.style.display = 'none';
                form.querySelectorAll('input').forEach(input => input.required = false);
            }
        }
    </script>
</body>
</html>


require_once 'includes/Database.php';
require_once 'includes/Security.php';
require_once 'includes/Helper.php';

session_start();
Security::requireLogin('Login1.php');

$user_id = (int)$_SESSION['id'];
$db = Database::getInstance();

// Get cart items
$cartItems = $db->getRows(
    "SELECT ut.id, it.item_code, it.item_name, it.price, ut.quantity 
     FROM users_items ut 
     INNER JOIN market it ON it.item_code = ut.item_id 
     WHERE ut.user_id = ? AND ut.status = 'Added to cart'",
    'i',
    [$user_id]
);

if (empty($cartItems)) {
    Helper::redirect('cart.php', 'Your cart is empty.');
}

$total = 0;
foreach ($cartItems as $item) {
    $total += $item['price'] * $item['quantity'];
}

// Get user shipping addresses
$shippingAddresses = $db->getRows(
    "SELECT * FROM shipping_addresses WHERE user_id = ? ORDER BY is_default DESC, created_at DESC",
    'i',
    [$user_id]
);

// Get user info
$user = $db->getRow("SELECT * FROM user WHERE id = ?", 'i', [$user_id]);

// Process checkout
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['place_order'])) {
    $csrfToken = $_POST['csrf_token'] ?? '';
    if (!Security::verifyCSRFToken($csrfToken)) {
        Helper::redirect('checkout.php', 'Invalid security token.');
    }
    
    $shipping_id = (int)($_POST['shipping_address'] ?? 0);
    $payment_method = Security::sanitize($_POST['payment_method'] ?? 'cash_on_delivery');
    
    if ($shipping_id > 0) {
        $shipping = $db->getRow("SELECT * FROM shipping_addresses WHERE address_id = ? AND user_id = ?", 'ii', [$shipping_id, $user_id]);
    } else {
        // Use form data
        $shipping = [
            'full_name' => Security::sanitize($_POST['full_name'] ?? ''),
            'phone' => Security::sanitize($_POST['phone'] ?? ''),
            'address_line1' => Security::sanitize($_POST['address_line1'] ?? ''),
            'address_line2' => Security::sanitize($_POST['address_line2'] ?? ''),
            'city' => Security::sanitize($_POST['city'] ?? ''),
            'postal_code' => Security::sanitize($_POST['postal_code'] ?? ''),
            'country' => Security::sanitize($_POST['country'] ?? 'Sri Lanka')
        ];
    }
    
    if (empty($shipping['full_name']) || empty($shipping['address_line1'])) {
        Helper::redirect('checkout.php', 'Please provide complete shipping address.');
    }
    
    // Generate order number
    $orderNumber = 'ORD' . date('Ymd') . str_pad($user_id, 4, '0', STR_PAD_LEFT) . rand(1000, 9999);
    $shippingAddress = $shipping['full_name'] . "\n" . 
                      $shipping['phone'] . "\n" . 
                      $shipping['address_line1'] . "\n" . 
                      ($shipping['address_line2'] ?? '') . "\n" . 
                      $shipping['city'] . ', ' . ($shipping['postal_code'] ?? '') . "\n" . 
                      $shipping['country'];
    
    // Create order
    $db->beginTransaction();
    
    try {
        $orderId = $db->execute(
            "INSERT INTO orders (user_id, order_number, total_amount, shipping_address, payment_method, payment_status, order_status) 
             VALUES (?, ?, ?, ?, ?, 'pending', 'processing')",
            'issss',
            [$user_id, $orderNumber, $total + 200, $shippingAddress, $payment_method]
        );
        
        if (!$orderId) {
            throw new Exception('Failed to create order');
        }
        
        $orderId = $db->lastInsertId();
        
        // Update cart items with order ID
        foreach ($cartItems as $item) {
            $db->execute(
                "UPDATE users_items SET status = 'Confirmed', order_id = ? WHERE id = ?",
                'si',
                [$orderNumber, $item['id']]
            );
            
            // Update product quantity
            $db->execute(
                "UPDATE market SET quantity = quantity - ? WHERE item_code = ?",
                'ii',
                [$item['quantity'], $item['item_code']]
            );
        }
        
        // Create notification
        $db->execute(
            "INSERT INTO notifications (user_id, type, title, message, link) VALUES (?, 'order', 'Order Placed', ?, ?)",
            'iss',
            [$user_id, "Your order #{$orderNumber} has been placed successfully!", "order_history.php?order={$orderNumber}"]
        );
        
        $db->commit();
        
        Helper::redirect('order_success.php?order=' . $orderNumber, 'Order placed successfully!');
    } catch (Exception $e) {
        $db->rollback();
        Helper::redirect('checkout.php', 'Order failed. Please try again.');
    }
}

$csrfToken = Security::generateCSRFToken();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Checkout - <?php echo SITE_NAME; ?></title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <link href="img/favicon.ico" rel="icon">
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600&family=Roboto:wght@500;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
</head>
<body>
    <?php include 'header_enhanced.php'; ?>
    
    <div class="container mb-5 mt-4">
        <h2 class="mb-4">Checkout</h2>
        
        <form method="POST" action="checkout.php">
            <input type="hidden" name="csrf_token" value="<?php echo $csrfToken; ?>">
            
            <div class="row">
                <div class="col-lg-8">
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5>Shipping Address</h5>
                        </div>
                        <div class="card-body">
                            <?php if (!empty($shippingAddresses)): ?>
                                <div class="mb-3">
                                    <label class="form-label">Select Saved Address</label>
                                    <select class="form-select" name="shipping_address" id="shipping_select" onchange="toggleAddressForm()">
                                        <option value="0">Add New Address</option>
                                        <?php foreach ($shippingAddresses as $addr): ?>
                                            <option value="<?php echo $addr['address_id']; ?>">
                                                <?php echo Security::escape($addr['full_name'] . ' - ' . $addr['address_line1'] . ', ' . $addr['city']); ?>
                                                <?php if ($addr['is_default']): ?> (Default)<?php endif; ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            <?php endif; ?>
                            
                            <div id="address_form">
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label class="form-label">Full Name *</label>
                                        <input type="text" class="form-control" name="full_name" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Phone *</label>
                                        <input type="tel" class="form-control" name="phone" required>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Address Line 1 *</label>
                                    <input type="text" class="form-control" name="address_line1" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Address Line 2</label>
                                    <input type="text" class="form-control" name="address_line2">
                                </div>
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label class="form-label">City *</label>
                                        <input type="text" class="form-control" name="city" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Postal Code</label>
                                        <input type="text" class="form-control" name="postal_code">
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Country</label>
                                    <input type="text" class="form-control" name="country" value="Sri Lanka" required>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="card">
                        <div class="card-header">
                            <h5>Payment Method</h5>
                        </div>
                        <div class="card-body">
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="radio" name="payment_method" value="cash_on_delivery" id="cod" checked>
                                <label class="form-check-label" for="cod">
                                    Cash on Delivery
                                </label>
                            </div>
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="radio" name="payment_method" value="bank_transfer" id="bank">
                                <label class="form-check-label" for="bank">
                                    Bank Transfer
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4">
                    <div class="card">
                        <div class="card-header">
                            <h5>Order Summary</h5>
                        </div>
                        <div class="card-body">
                            <?php foreach ($cartItems as $item): ?>
                                <div class="d-flex justify-content-between mb-2">
                                    <span><?php echo Security::escape($item['item_name']); ?> x<?php echo $item['quantity']; ?></span>
                                    <span><?php echo Helper::formatCurrency($item['price'] * $item['quantity']); ?></span>
                                </div>
                            <?php endforeach; ?>
                            <hr>
                            <div class="d-flex justify-content-between mb-2">
                                <span>Subtotal:</span>
                                <span><?php echo Helper::formatCurrency($total); ?></span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span>Shipping:</span>
                                <span>Rs. 200.00</span>
                            </div>
                            <hr>
                            <div class="d-flex justify-content-between">
                                <strong>Total:</strong>
                                <strong class="text-primary"><?php echo Helper::formatCurrency($total + 200); ?></strong>
                            </div>
                            <button type="submit" name="place_order" class="btn btn-primary w-100 mt-3">
                                <i class="bi bi-check-circle"></i> Place Order
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
    
    <script>
        function toggleAddressForm() {
            const select = document.getElementById('shipping_select');
            const form = document.getElementById('address_form');
            if (select.value === '0') {
                form.style.display = 'block';
                form.querySelectorAll('input').forEach(input => input.required = true);
            } else {
                form.style.display = 'none';
                form.querySelectorAll('input').forEach(input => input.required = false);
            }
        }
    </script>
</body>
</html>

