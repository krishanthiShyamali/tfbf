<?php
require_once 'config.php';
require_once 'includes/Database.php';
require_once 'includes/Security.php';
require_once 'includes/Helper.php';

session_start();
Security::requireLogin('Login1.php');

$user_id = (int)$_SESSION['id'];
$db = Database::getInstance();

// Get user stats
$stats = [
    'total_orders' => $db->getRow("SELECT COUNT(*) as count FROM orders WHERE user_id = ?", 'i', [$user_id])['count'] ?? 0,
    'total_spent' => $db->getRow("SELECT SUM(total_amount) as total FROM orders WHERE user_id = ? AND payment_status = 'paid'", 'i', [$user_id])['total'] ?? 0,
    'cart_items' => Helper::getCartCount($user_id),
    'my_plants' => $db->getRow("SELECT COUNT(*) as count FROM user_plants WHERE UserID = ?", 'i', [$user_id])['count'] ?? 0,
];

// Get recent orders
$recentOrders = $db->getRows(
    "SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC LIMIT 5",
    'i',
    [$user_id]
);

// Get recent notifications
$notifications = $db->getRows(
    "SELECT * FROM notifications WHERE user_id = ? ORDER BY created_at DESC LIMIT 5",
    'i',
    [$user_id]
);

// Get user's plants
$userPlants = $db->getRows(
    "SELECT p.* FROM plant p
     INNER JOIN user_plants up ON p.PlantID = up.PlantID
     WHERE up.UserID = ?
     LIMIT 6",
    'i',
    [$user_id]
);

// Get user info
$user = $db->getRow("SELECT * FROM user WHERE id = ?", 'i', [$user_id]);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Dashboard - <?php echo SITE_NAME; ?></title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <link href="img/favicon.ico" rel="icon">
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        .stat-card { transition: transform 0.2s; }
        .stat-card:hover { transform: translateY(-5px); }
    </style>
</head>
<body>
    <?php include 'header_enhanced.php'; ?>
    
    <div class="container-fluid bg-primary py-5 mb-5">
        <div class="container">
            <h1 class="text-white">Welcome, <?php echo Security::escape($user['name'] ?? 'User'); ?>!</h1>
            <p class="text-white">Manage your plants, orders, and more</p>
        </div>
    </div>
    
    <div class="container mb-5">
        <?php Helper::displayFlashMessage(); ?>
        
        <!-- Statistics Cards -->
        <div class="row mb-4">
            <div class="col-md-3 col-sm-6 mb-3">
                <div class="card stat-card border-primary h-100">
                    <div class="card-body text-center">
                        <i class="bi bi-bag-check display-4 text-primary"></i>
                        <h3 class="mt-2"><?php echo $stats['total_orders']; ?></h3>
                        <p class="text-muted mb-0">Total Orders</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6 mb-3">
                <div class="card stat-card border-success h-100">
                    <div class="card-body text-center">
                        <i class="bi bi-currency-dollar display-4 text-success"></i>
                        <h3 class="mt-2"><?php echo Helper::formatCurrency($stats['total_spent']); ?></h3>
                        <p class="text-muted mb-0">Total Spent</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6 mb-3">
                <div class="card stat-card border-info h-100">
                    <div class="card-body text-center">
                        <i class="bi bi-cart display-4 text-info"></i>
                        <h3 class="mt-2"><?php echo $stats['cart_items']; ?></h3>
                        <p class="text-muted mb-0">Cart Items</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6 mb-3">
                <div class="card stat-card border-warning h-100">
                    <div class="card-body text-center">
                        <i class="bi bi-flower1 display-4 text-warning"></i>
                        <h3 class="mt-2"><?php echo $stats['my_plants']; ?></h3>
                        <p class="text-muted mb-0">My Plants</p>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="row">
            <!-- Quick Actions -->
            <div class="col-lg-3 mb-4">
                <div class="card">
                    <div class="card-header">
                        <h5>Quick Actions</h5>
                    </div>
                    <div class="list-group list-group-flush">
                        <a href="products.php" class="list-group-item list-group-item-action">
                            <i class="bi bi-shop"></i> Browse Products
                        </a>
                        <a href="cart.php" class="list-group-item list-group-item-action">
                            <i class="bi bi-cart"></i> Shopping Cart (<?php echo $stats['cart_items']; ?>)
                        </a>
                        <a href="order_history.php" class="list-group-item list-group-item-action">
                            <i class="bi bi-clock-history"></i> Order History
                        </a>
                        <a href="market.php" class="list-group-item list-group-item-action">
                            <i class="bi bi-plus-circle"></i> Sell Items
                        </a>
                        <a href="user_profile.php" class="list-group-item list-group-item-action">
                            <i class="bi bi-person"></i> My Profile
                        </a>
                        <a href="notifications.php" class="list-group-item list-group-item-action">
                            <i class="bi bi-bell"></i> Notifications
                            <?php 
                            $unread = $db->getRow("SELECT COUNT(*) as count FROM notifications WHERE user_id = ? AND `read` = 0", 'i', [$user_id])['count'] ?? 0;
                            if ($unread > 0): ?>
                                <span class="badge bg-danger"><?php echo $unread; ?></span>
                            <?php endif; ?>
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- Main Content -->
            <div class="col-lg-9">
                <!-- Recent Orders -->
                <div class="card mb-4">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5>Recent Orders</h5>
                        <a href="order_history.php" class="btn btn-sm btn-outline-primary">View All</a>
                    </div>
                    <div class="card-body">
                        <?php if (empty($recentOrders)): ?>
                            <p class="text-muted">No orders yet. <a href="products.php">Start shopping!</a></p>
                        <?php else: ?>
                            <div class="table-responsive">
                                <table class="table table-sm">
                                    <thead>
                                        <tr>
                                            <th>Order #</th>
                                            <th>Date</th>
                                            <th>Total</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($recentOrders as $order): ?>
                                            <tr>
                                                <td><?php echo Security::escape($order['order_number']); ?></td>
                                                <td><?php echo Helper::formatDate($order['created_at'], 'M j, Y'); ?></td>
                                                <td><?php echo Helper::formatCurrency($order['total_amount']); ?></td>
                                                <td>
                                                    <span class="badge bg-<?php 
                                                        echo $order['order_status'] === 'completed' ? 'success' : 'primary';
                                                    ?>">
                                                        <?php echo ucfirst($order['order_status']); ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <a href="order_history.php?order=<?php echo urlencode($order['order_number']); ?>" 
                                                       class="btn btn-sm btn-outline-primary">View</a>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                
                <!-- My Plants -->
                <div class="card mb-4">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5>My Plants</h5>
                        <a href="userdashboard.php" class="btn btn-sm btn-outline-primary">Manage Plants</a>
                    </div>
                    <div class="card-body">
                        <?php if (empty($userPlants)): ?>
                            <p class="text-muted">No plants added yet. <a href="userdashboard.php">Add plants to your list!</a></p>
                        <?php else: ?>
                            <div class="row">
                                <?php foreach ($userPlants as $plant): ?>
                                    <div class="col-md-4 mb-3">
                                        <div class="card">
                                            <img src="<?php echo Security::escape($plant['image'] ?? 'img/plant.jpg'); ?>" 
                                                 class="card-img-top" 
                                                 style="height: 150px; object-fit: cover;">
                                            <div class="card-body">
                                                <h6 class="card-title"><?php echo Security::escape($plant['Name']); ?></h6>
                                                <a href="plantdetails.php?id=<?php echo $plant['PlantID']; ?>" 
                                                   class="btn btn-sm btn-outline-primary">View Details</a>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                
                <!-- Notifications -->
                <?php if (!empty($notifications)): ?>
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5>Recent Notifications</h5>
                            <a href="notifications.php" class="btn btn-sm btn-outline-primary">View All</a>
                        </div>
                        <div class="card-body">
                            <div class="list-group">
                                <?php foreach ($notifications as $notif): ?>
                                    <a href="<?php echo Security::escape($notif['link'] ?? '#'); ?>" 
                                       class="list-group-item list-group-item-action <?php echo $notif['read'] ? '' : 'active'; ?>">
                                        <div class="d-flex w-100 justify-content-between">
                                            <h6 class="mb-1"><?php echo Security::escape($notif['title']); ?></h6>
                                            <small><?php echo Helper::formatDate($notif['created_at'], 'M j'); ?></small>
                                        </div>
                                        <p class="mb-1"><?php echo Security::escape($notif['message']); ?></p>
                                    </a>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>