<?php
require_once 'config.php';
require_once 'includes/Database.php';
require_once 'includes/Security.php';
require_once 'includes/Helper.php';

session_start();
Security::requireLogin('Login1.php');

$orderNumber = isset($_GET['order']) ? Security::sanitize($_GET['order']) : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Order Success - <?php echo SITE_NAME; ?></title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <link href="img/favicon.ico" rel="icon">
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body>
    <div class="container text-center py-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow">
                    <div class="card-body py-5">
                        <i class="bi bi-check-circle-fill text-success display-1"></i>
                        <h2 class="mt-3">Order Placed Successfully!</h2>
                        <?php if ($orderNumber): ?>
                            <p class="text-muted">Your order number is: <strong><?php echo Security::escape($orderNumber); ?></strong></p>
                        <?php endif; ?>
                        <p class="text-muted">Thank you for your purchase. We'll process your order and notify you once it's shipped.</p>
                        <div class="mt-4">
                            <a href="order_history.php<?php echo $orderNumber ? '?order=' . urlencode($orderNumber) : ''; ?>" 
                               class="btn btn-primary me-2">View Order</a>
                            <a href="products.php" class="btn btn-outline-secondary">Continue Shopping</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>



require_once 'config.php';
require_once 'includes/Database.php';
require_once 'includes/Security.php';
require_once 'includes/Helper.php';

session_start();
Security::requireLogin('Login1.php');

$orderNumber = isset($_GET['order']) ? Security::sanitize($_GET['order']) : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Order Success - <?php echo SITE_NAME; ?></title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <link href="img/favicon.ico" rel="icon">
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body>
    <div class="container text-center py-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow">
                    <div class="card-body py-5">
                        <i class="bi bi-check-circle-fill text-success display-1"></i>
                        <h2 class="mt-3">Order Placed Successfully!</h2>
                        <?php if ($orderNumber): ?>
                            <p class="text-muted">Your order number is: <strong><?php echo Security::escape($orderNumber); ?></strong></p>
                        <?php endif; ?>
                        <p class="text-muted">Thank you for your purchase. We'll process your order and notify you once it's shipped.</p>
                        <div class="mt-4">
                            <a href="order_history.php<?php echo $orderNumber ? '?order=' . urlencode($orderNumber) : ''; ?>" 
                               class="btn btn-primary me-2">View Order</a>
                            <a href="products.php" class="btn btn-outline-secondary">Continue Shopping</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>



