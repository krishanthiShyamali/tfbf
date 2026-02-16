<?php
require_once 'config.php';
require_once 'includes/Database.php';
require_once 'includes/Security.php';
require_once 'includes/Helper.php';

session_start();
Security::requireLogin('Login1.php');

$user_id = (int)$_SESSION['id'];
$db = Database::getInstance();

// Get orders
$orders = $db->getRows(
    "SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC",
    'i',
    [$user_id]
);

// Get specific order if requested
$orderDetails = null;
if (isset($_GET['order'])) {
    $orderNumber = Security::sanitize($_GET['order']);
    $orderDetails = $db->getRow(
        "SELECT * FROM orders WHERE order_number = ? AND user_id = ?",
        'si',
        [$orderNumber, $user_id]
    );
    
    if ($orderDetails) {
        $orderItems = $db->getRows(
            "SELECT it.item_code, it.item_name, it.price, ut.quantity 
             FROM users_items ut 
             INNER JOIN market it ON it.item_code = ut.item_id 
             WHERE ut.order_id = ? AND ut.user_id = ?",
            'si',
            [$orderNumber, $user_id]
        );
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Order History - <?php echo SITE_NAME; ?></title>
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
        <h2 class="mb-4">Order History</h2>
        
        <?php if ($orderDetails): ?>
            <!-- Order Details -->
            <div class="card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5>Order #<?php echo Security::escape($orderDetails['order_number']); ?></h5>
                    <span class="badge bg-<?php 
                        echo $orderDetails['order_status'] === 'completed' ? 'success' : 
                            ($orderDetails['order_status'] === 'processing' ? 'primary' : 'warning'); 
                    ?>">
                        <?php echo ucfirst($orderDetails['order_status']); ?>
                    </span>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Order Date:</strong> <?php echo Helper::formatDate($orderDetails['created_at'], 'F j, Y g:i A'); ?></p>
                            <p><strong>Payment Method:</strong> <?php echo ucfirst(str_replace('_', ' ', $orderDetails['payment_method'])); ?></p>
                            <p><strong>Payment Status:</strong> <span class="badge bg-<?php echo $orderDetails['payment_status'] === 'paid' ? 'success' : 'warning'; ?>">
                                <?php echo ucfirst($orderDetails['payment_status']); ?>
                            </span></p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Shipping Address:</strong></p>
                            <pre class="bg-light p-3"><?php echo Security::escape($orderDetails['shipping_address']); ?></pre>
                        </div>
                    </div>
                    
                    <hr>
                    <h6>Order Items:</h6>
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Item</th>
                                <th>Price</th>
                                <th>Quantity</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($orderItems as $item): ?>
                                <tr>
                                    <td><?php echo Security::escape($item['item_name']); ?></td>
                                    <td><?php echo Helper::formatCurrency($item['price']); ?></td>
                                    <td><?php echo $item['quantity']; ?></td>
                                    <td><?php echo Helper::formatCurrency($item['price'] * $item['quantity']); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="3">Total:</th>
                                <th><?php echo Helper::formatCurrency($orderDetails['total_amount']); ?></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
            <a href="order_history.php" class="btn btn-secondary">Back to Orders</a>
        <?php else: ?>
            <!-- Orders List -->
            <?php if (empty($orders)): ?>
                <div class="text-center py-5">
                    <i class="bi bi-inbox display-1 text-muted"></i>
                    <h3 class="mt-3">No orders yet</h3>
                    <p class="text-muted">Start shopping to see your orders here.</p>
                    <a href="products.php" class="btn btn-primary mt-3">Start Shopping</a>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Order Number</th>
                                <th>Date</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Payment</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($orders as $order): ?>
                                <tr>
                                    <td><?php echo Security::escape($order['order_number']); ?></td>
                                    <td><?php echo Helper::formatDate($order['created_at'], 'M j, Y'); ?></td>
                                    <td><?php echo Helper::formatCurrency($order['total_amount']); ?></td>
                                    <td>
                                        <span class="badge bg-<?php 
                                            echo $order['order_status'] === 'completed' ? 'success' : 
                                                ($order['order_status'] === 'processing' ? 'primary' : 'warning'); 
                                        ?>">
                                            <?php echo ucfirst($order['order_status']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge bg-<?php echo $order['payment_status'] === 'paid' ? 'success' : 'warning'; ?>">
                                            <?php echo ucfirst($order['payment_status']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <a href="order_history.php?order=<?php echo urlencode($order['order_number']); ?>" 
                                           class="btn btn-sm btn-primary">View Details</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</body>
</html>