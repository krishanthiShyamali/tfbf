<?php
require_once 'config.php';
require_once 'includes/Database.php';
require_once 'includes/Security.php';
require_once 'includes/Helper.php';

session_start();
Security::requireLogin('Login1.php');

$user_id = (int)$_SESSION['id'];
$db = Database::getInstance();

// Get user info
$user = $db->getRow("SELECT * FROM user WHERE id = ?", 'i', [$user_id]);

// Update profile
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    $csrfToken = $_POST['csrf_token'] ?? '';
    if (!Security::verifyCSRFToken($csrfToken)) {
        Helper::redirect('user_profile.php', 'Invalid security token.');
    }
    
    $name = Security::sanitize($_POST['name'] ?? '');
    $contact = Security::sanitize($_POST['contact'] ?? '');
    $city = Security::sanitize($_POST['city'] ?? '');
    $address = Security::sanitize($_POST['address'] ?? '');
    $bio = Security::sanitize($_POST['bio'] ?? '');
    
    $db->execute(
        "UPDATE user SET name = ?, contact = ?, city = ?, address = ?, bio = ? WHERE id = ?",
        'sssssi',
        [$name, $contact, $city, $address, $bio, $user_id]
    );
    
    $_SESSION['userName'] = $name;
    Helper::redirect('user_profile.php', 'Profile updated successfully!');
}

// Get user stats
$stats = [
    'orders' => $db->getRow("SELECT COUNT(*) as count FROM orders WHERE user_id = ?", 'i', [$user_id])['count'] ?? 0,
    'plants' => $db->getRow("SELECT COUNT(*) as count FROM user_plants WHERE UserID = ?", 'i', [$user_id])['count'] ?? 0,
    'reviews' => $db->getRow("SELECT COUNT(*) as count FROM product_reviews WHERE user_id = ?", 'i', [$user_id])['count'] ?? 0,
];

$csrfToken = Security::generateCSRFToken();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>My Profile - <?php echo SITE_NAME; ?></title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <link href="img/favicon.ico" rel="icon">
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body>
    <?php include 'header_enhanced.php'; ?>
    
    <div class="container mb-5 mt-4">
        <h2 class="mb-4"><i class="bi bi-person-circle"></i> My Profile</h2>
        <?php Helper::displayFlashMessage(); ?>
        
        <div class="row">
            <div class="col-lg-4 mb-4">
                <div class="card">
                    <div class="card-body text-center">
                        <i class="bi bi-person-circle display-1 text-primary"></i>
                        <h4 class="mt-3"><?php echo Security::escape($user['name']); ?></h4>
                        <p class="text-muted"><?php echo Security::escape($user['email']); ?></p>
                        <hr>
                        <div class="row text-center">
                            <div class="col-4">
                                <h5><?php echo $stats['orders']; ?></h5>
                                <small>Orders</small>
                            </div>
                            <div class="col-4">
                                <h5><?php echo $stats['plants']; ?></h5>
                                <small>Plants</small>
                            </div>
                            <div class="col-4">
                                <h5><?php echo $stats['reviews']; ?></h5>
                                <small>Reviews</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header">
                        <h5>Edit Profile</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST">
                            <input type="hidden" name="csrf_token" value="<?php echo $csrfToken; ?>">
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label">Full Name *</label>
                                    <input type="text" class="form-control" name="name" 
                                           value="<?php echo Security::escape($user['name']); ?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Email</label>
                                    <input type="email" class="form-control" 
                                           value="<?php echo Security::escape($user['email']); ?>" disabled>
                                    <small class="text-muted">Email cannot be changed</small>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label">Contact</label>
                                    <input type="tel" class="form-control" name="contact" 
                                           value="<?php echo Security::escape($user['contact'] ?? ''); ?>">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">City</label>
                                    <input type="text" class="form-control" name="city" 
                                           value="<?php echo Security::escape($user['city'] ?? ''); ?>">
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Address</label>
                                <textarea class="form-control" name="address" rows="3"><?php echo Security::escape($user['address'] ?? ''); ?></textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Bio</label>
                                <textarea class="form-control" name="bio" rows="3" 
                                          placeholder="Tell us about yourself..."><?php echo Security::escape($user['bio'] ?? ''); ?></textarea>
                            </div>
                            <button type="submit" name="update_profile" class="btn btn-primary">Update Profile</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>

