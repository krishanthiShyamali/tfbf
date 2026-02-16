<?php
require_once 'config.php';
require_once 'includes/Database.php';
require_once 'includes/Security.php';
require_once 'includes/Helper.php';

session_start();
Security::requireLogin('Login1.php');

$user_id = (int)$_SESSION['id'];
$db = Database::getInstance();

// Get cart items with product details
$cartItems = $db->getRows(
    "SELECT ut.id, it.item_code, it.item_name, it.price, it.image, it.quantity as available_qty, ut.quantity 
     FROM users_items ut 
     INNER JOIN market it ON it.item_code = ut.item_id 
     WHERE ut.user_id = ? AND ut.status = 'Added to cart'",
    'i',
    [$user_id]
);

$total = 0;
$itemCount = 0;
foreach ($cartItems as $item) {
    $total += $item['price'] * $item['quantity'];
    $itemCount += $item['quantity'];
}

// Get CSRF token
$csrfToken = Security::generateCSRFToken();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Shopping Cart - <?php echo SITE_NAME; ?></title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <link href="img/favicon.ico" rel="icon">
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600&family=Roboto:wght@500;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <style>
        .cart-item { border-bottom: 1px solid #eee; padding: 15px 0; }
        .quantity-input { width: 70px; text-align: center; }
        .cart-summary { background: #f8f9fa; padding: 20px; border-radius: 10px; }
        @media (max-width: 768px) {
            .cart-item { flex-direction: column; }
            .quantity-controls { margin-top: 10px; }
        }
    </style>
</head>
<body>
    <?php include 'header_enhanced.php'; ?>
    
    <div class="container-fluid bg-primary py-5 mb-5">
        <div class="container py-5">
            <div class="row justify-content-start">
                <div class="col-lg-8 text-center text-lg-start">
                    <h1 class="display-1 text-white mb-md-4">Shopping Cart</h1>
                    <p class="text-white">Review your items before checkout</p>
                </div>
            </div>
        </div>
    </div>

    <div class="container mb-5">
        <?php Helper::displayFlashMessage(); ?>
        
        <?php if (empty($cartItems)): ?>
            <div class="text-center py-5">
                <i class="bi bi-cart-x display-1 text-muted"></i>
                <h3 class="mt-3">Your cart is empty</h3>
                <p class="text-muted">Add some items to your cart to continue shopping.</p>
                <a href="products.php" class="btn btn-primary mt-3">Continue Shopping</a>
            </div>
        <?php else: ?>
            <div class="row">
                <div class="col-lg-8">
                    <div class="card">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0"><i class="bi bi-cart"></i> Cart Items (<?php echo $itemCount; ?>)</h5>
                        </div>
                        <div class="card-body">
                            <?php foreach ($cartItems as $item): ?>
                                <div class="cart-item d-flex align-items-center">
                                    <div class="flex-shrink-0">
                                        <img src="<?php echo Security::escape($item['image']); ?>" 
                                             alt="<?php echo Security::escape($item['item_name']); ?>" 
                                             class="img-thumbnail" style="width: 100px; height: 100px; object-fit: cover;">
                                    </div>
                                    <div class="flex-grow-1 ms-3">
                                        <h5><?php echo Security::escape($item['item_name']); ?></h5>
                                        <p class="text-muted mb-1">Price: <?php echo Helper::formatCurrency($item['price']); ?></p>
                                        <p class="text-muted mb-0">Available: <?php echo $item['available_qty']; ?> units</p>
                                    </div>
                                    <div class="quantity-controls ms-3">
                                        <div class="input-group mb-2">
                                            <button class="btn btn-outline-secondary btn-sm" 
                                                    onclick="updateQuantity(<?php echo $item['item_code']; ?>, <?php echo $item['quantity'] - 1; ?>)">-</button>
                                            <input type="number" 
                                                   class="form-control quantity-input" 
                                                   id="qty_<?php echo $item['item_code']; ?>"
                                                   value="<?php echo $item['quantity']; ?>" 
                                                   min="1" 
                                                   max="<?php echo $item['available_qty']; ?>"
                                                   onchange="updateQuantity(<?php echo $item['item_code']; ?>, this.value)">
                                            <button class="btn btn-outline-secondary btn-sm" 
                                                    onclick="updateQuantity(<?php echo $item['item_code']; ?>, <?php echo $item['quantity'] + 1; ?>)">+</button>
                                        </div>
                                        <button class="btn btn-danger btn-sm w-100" 
                                                onclick="removeItem(<?php echo $item['item_code']; ?>)">
                                            <i class="bi bi-trash"></i> Remove
                                        </button>
                                    </div>
                                    <div class="ms-3 text-end">
                                        <h5 class="text-primary"><?php echo Helper::formatCurrency($item['price'] * $item['quantity']); ?></h5>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4 mt-4 mt-lg-0">
                    <div class="cart-summary">
                        <h5 class="mb-4">Order Summary</h5>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Subtotal:</span>
                            <span id="subtotal"><?php echo Helper::formatCurrency($total); ?></span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Shipping:</span>
                            <span>Rs. 200.00</span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between mb-4">
                            <strong>Total:</strong>
                            <strong class="text-primary" id="total"><?php echo Helper::formatCurrency($total + 200); ?></strong>
                        </div>
                        <a href="checkout.php" class="btn btn-primary w-100 btn-lg">
                            <i class="bi bi-credit-card"></i> Proceed to Checkout
                        </a>
                        <a href="products.php" class="btn btn-outline-secondary w-100 mt-2">
                            Continue Shopping
                        </a>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function updateQuantity(itemId, quantity) {
            if (quantity < 1) return;
            
            $.ajax({
                url: 'cart_update.php',
                method: 'POST',
                data: {
                    action: 'update',
                    item_id: itemId,
                    quantity: quantity
                },
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        location.reload();
                    } else {
                        alert(response.message);
                    }
                },
                error: function() {
                    alert('An error occurred. Please try again.');
                }
            });
        }
        
        function removeItem(itemId) {
            if (!confirm('Are you sure you want to remove this item from your cart?')) {
                return;
            }
            
            $.ajax({
                url: 'cart_update.php',
                method: 'POST',
                data: {
                    action: 'remove',
                    item_id: itemId
                },
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        location.reload();
                    } else {
                        alert(response.message);
                    }
                },
                error: function() {
                    alert('An error occurred. Please try again.');
                }
            });
        }
    </script>
</body>
</html>