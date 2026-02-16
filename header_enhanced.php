<?php
require_once 'config.php';
require_once 'includes/Database.php';
require_once 'includes/Security.php';
require_once 'includes/Helper.php';

// Get cart count and notifications if user is logged in
$cartCount = 0;
$notificationCount = 0;
if (isset($_SESSION['id'])) {
    $user_id = (int)$_SESSION['id'];
    $cartCount = Helper::getCartCount($user_id);
    $db = Database::getInstance();
    $notificationCount = $db->getRow(
        "SELECT COUNT(*) as count FROM notifications WHERE user_id = ? AND `read` = 0",
        'i',
        [$user_id]
    )['count'] ?? 0;
}
?>
<style>
    /* Fix cart badge cropping */
    .navbar-nav .nav-link.position-relative {
        padding-right: 1.5rem !important;
        overflow: visible !important;
    }
    
    .navbar-nav .badge {
        position: absolute;
        top: -5px;
        right: -5px;
        min-width: 20px;
        height: 20px;
        padding: 0.25em 0.5em;
        font-size: 0.75rem;
        line-height: 1.2;
        z-index: 10;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .navbar {
        overflow: visible !important;
    }
    
    .navbar-collapse {
        overflow: visible !important;
    }
</style>
<nav class="navbar navbar-expand-lg bg-primary navbar-dark shadow-sm py-3 py-lg-0 px-3 px-lg-5">
    <a href="index.html" class="navbar-brand d-flex d-lg-none">
        <h1 class="m-0 display-4 text-secondary"><span class="text-white">Ornamental Flower </span>Growers</h1>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
        <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarCollapse">
        <div class="navbar-nav mx-auto py-0">
            <a href="index.html" class="nav-item nav-link">Home</a>
            <a href="new.php" class="nav-item nav-link">New</a>
            <a href="products.php" class="nav-item nav-link">Products</a>
            <?php if (isset($_SESSION['id'])): ?>
                <a href="userdashboard_enhanced.php" class="nav-item nav-link">Dashboard</a>
                <a href="order_history.php" class="nav-item nav-link">Orders</a>
            <?php endif; ?>
            <a href="blog.php" class="nav-item nav-link">Blog</a>
            <a href="about.html" class="nav-item nav-link">About</a>
            <a href="contact.html" class="nav-item nav-link">Contact</a>
        </div>
        <div class="navbar-nav ms-auto">
            <?php if (isset($_SESSION['id'])): ?>
                <a href="cart.php" class="nav-item nav-link position-relative">
                    <i class="bi bi-cart"></i> Cart
                    <?php if ($cartCount > 0): ?>
                        <span class="badge rounded-pill bg-danger">
                            <?php echo $cartCount; ?>
                        </span>
                    <?php endif; ?>
                </a>
                <a href="notifications.php" class="nav-item nav-link position-relative">
                    <i class="bi bi-bell"></i>
                    <?php if ($notificationCount > 0): ?>
                        <span class="badge rounded-pill bg-danger">
                            <?php echo $notificationCount; ?>
                        </span>
                    <?php endif; ?>
                </a>
                <div class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
                        <i class="bi bi-person-circle"></i> <?php echo Security::escape($_SESSION['userName'] ?? 'User'); ?>
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="userdashboard_enhanced.php">Dashboard</a></li>
                        <li><a class="dropdown-item" href="user_profile.php">My Profile</a></li>
                        <li><a class="dropdown-item" href="settings1.php">Settings</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="logout.php">Logout</a></li>
                    </ul>
                </div>
            <?php else: ?>
                <a href="Login1.php" class="nav-item nav-link">Login</a>
                <a href="signup.php" class="nav-item nav-link">Sign Up</a>
            <?php endif; ?>
        </div>
    </div>
</nav>

