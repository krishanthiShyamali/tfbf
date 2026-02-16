<?php
require_once 'config.php';
require_once 'includes/Database.php';
require_once 'includes/Security.php';
require_once 'includes/Helper.php';

session_start();

// Check if form is submitted
if (isset($_POST['submit'])) {
    // Verify CSRF token
    if (isset($_POST['csrf_token']) && !Security::verifyCSRFToken($_POST['csrf_token'])) {
        $error = 'Invalid security token. Please try again.';
    } else {
        $email = Security::sanitize($_POST['email']);
        $password = $_POST['password'];
        
        if (!Security::validateEmail($email)) {
            $error = 'Invalid email format.';
        } else {
            $db = Database::getInstance();
            $admin = $db->getRow(
                "SELECT AdminID, Email, password, Name FROM admin WHERE Email = ?",
                's',
                [$email]
            );
            
            if ($admin) {
                // Check password (support both hashed and plaintext for migration)
                $passwordValid = false;
                
                if (password_verify($password, $admin['password'])) {
                    $passwordValid = true;
                } elseif ($admin['password'] === $password) {
                    // Plaintext password - migrate to hash
                    $passwordValid = true;
                    $newHash = Security::hashPassword($password);
                    $db->execute(
                        "UPDATE admin SET password = ? WHERE AdminID = ?",
                        'si',
                        [$newHash, $admin['AdminID']]
                    );
                }
                
                if ($passwordValid) {
                    Security::regenerateSession();
                    $_SESSION['userID'] = $admin['AdminID'];
                    $_SESSION['Email'] = $email;
                    $_SESSION['admin_email'] = $email; // Required for Security::requireAdmin()
                    $_SESSION['userName'] = $admin['Name'];
                    
                    Helper::redirect('admindashboard.php', 'Welcome, ' . Security::escape($admin['Name']) . '!');
                } else {
                    $error = 'Invalid email or password.';
                }
            } else {
                $error = 'Invalid email or password.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Admin Login - TFBF</title>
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
        .container {
            max-width: 400px;
            margin: 50px auto;
        }
    </style>
</head>
<body>
    <div class="container-fluid px-5 d-none d-lg-block">
        <div class="row gx-5 py-3 align-items-center">
            <div class="col-lg-3"></div>
            <div class="col-lg-6">
                <div class="d-flex align-items-center justify-content-center">
                    <a href="index.html" class="navbar-brand ms-lg-5">
                        <h1 class="m-0 display-4 text-primary"><span class="text-secondary">The Farmer's </span>Best Friend</h1>
                    </a>
                </div>
            </div>
            <div class="col-lg-3"></div>
        </div>
    </div>

    <nav class="navbar navbar-expand-lg bg-primary navbar-dark shadow-sm py-3 py-lg-0 px-3 px-lg-5">
        <a href="index.html" class="navbar-brand d-flex d-lg-none">
            <h1 class="m-0 display-4 text-secondary"><span class="text-white">The Farmer's </span>Best Friend</h1>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarCollapse">
            <div class="navbar-nav mx-auto py-0">
                <h1 class="m-0 display-4 text-secondary"><span class="text-white">Admin </span>Login</h1>
            </div>
        </div>
    </nav>

    <div class="container">
        <h2>Login</h2>
        
        <?php if (isset($error)): ?>
            <div class="alert alert-danger"><?php echo Security::escape($error); ?></div>
        <?php endif; ?>

        <form method="post">
            <input type="hidden" name="csrf_token" value="<?php echo Security::generateCSRFToken(); ?>">
            <div class="form-group mb-3">
                <label for="email">Email:</label>
                <input type="email" class="form-control" id="email" name="email" required>
            </div>
            <div class="form-group mb-3">
                <label for="password">Password:</label>
                <input type="password" class="form-control" id="password" name="password" required>
            </div>
            <button type="submit" class="btn btn-primary btn-block" name="submit">Login</button>
        </form>
    </div>

    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
