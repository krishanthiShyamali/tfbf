<?php
require_once 'config.php';
require_once 'includes/Security.php';
session_start();
$csrfToken = Security::generateCSRFToken();

// Check if already logged in (but don't redirect - allow viewing login form)
$alreadyLoggedIn = isset($_SESSION['email']) && isset($_SESSION['id']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>User Login - The Farmer's Best Friend</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <link href="img/favicon.ico" rel="icon">
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600&family=Roboto:wght@500;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <link href="css/mobile-enhancements.css" rel="stylesheet">
    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #34AD54 0%, #2d8f47 100%);
            --secondary-gradient: linear-gradient(135deg, #FF9933 0%, #ff8800 100%);
            --card-shadow: 0 10px 40px rgba(0, 0, 0, 0.15);
        }

        body {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .login-container {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem 1rem;
        }

        .login-card {
            background: white;
            border-radius: 25px;
            box-shadow: var(--card-shadow);
            border: none;
            overflow: hidden;
            max-width: 450px;
            width: 100%;
        }

        .login-header {
            background: var(--primary-gradient);
            color: white;
            padding: 2.5rem 2rem;
            text-align: center;
        }

        .login-header i {
            font-size: 4rem;
            margin-bottom: 1rem;
            opacity: 0.95;
        }

        .login-header h1 {
            margin: 0;
            font-weight: 700;
            font-size: 2rem;
        }

        .login-header p {
            margin: 0.5rem 0 0 0;
            opacity: 0.9;
            font-size: 0.95rem;
        }

        .login-body {
            padding: 2.5rem;
        }

        .form-group-elegant {
            margin-bottom: 1.5rem;
        }

        .form-group-elegant label {
            font-weight: 600;
            color: #263A4F;
            margin-bottom: 0.75rem;
            display: block;
            font-size: 0.95rem;
        }

        .input-icon-wrapper {
            position: relative;
        }

        .input-icon-wrapper i {
            position: absolute;
            left: 1.25rem;
            top: 50%;
            transform: translateY(-50%);
            color: #6c757d;
            z-index: 10;
            font-size: 1.1rem;
        }

        .form-control-elegant {
            border: 2px solid #e9ecef;
            border-radius: 12px;
            padding: 0.875rem 1.25rem 0.875rem 3.5rem;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: #f8f9fa;
            width: 100%;
        }

        .form-control-elegant:focus {
            border-color: #34AD54;
            background: white;
            box-shadow: 0 0 0 0.2rem rgba(52, 173, 84, 0.15);
            outline: none;
        }

        .btn-login {
            background: var(--primary-gradient);
            border: none;
            border-radius: 12px;
            padding: 0.875rem 2rem;
            font-weight: 600;
            font-size: 1rem;
            color: white;
            width: 100%;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(52, 173, 84, 0.3);
            margin-bottom: 1rem;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(52, 173, 84, 0.4);
            color: white;
        }

        .btn-secondary-action {
            background: white;
            border: 2px solid #34AD54;
            border-radius: 12px;
            padding: 0.875rem 2rem;
            font-weight: 600;
            font-size: 1rem;
            color: #34AD54;
            width: 100%;
            transition: all 0.3s ease;
            margin-bottom: 0.75rem;
        }

        .btn-secondary-action:hover {
            background: #34AD54;
            color: white;
            transform: translateY(-2px);
        }

        .divider {
            text-align: center;
            margin: 1.5rem 0;
            position: relative;
        }

        .divider::before {
            content: '';
            position: absolute;
            left: 0;
            top: 50%;
            width: 100%;
            height: 1px;
            background: #e9ecef;
        }

        .divider span {
            background: white;
            padding: 0 1rem;
            position: relative;
            color: #6c757d;
            font-size: 0.9rem;
        }

        .alert {
            border-radius: 12px;
            margin-bottom: 1.5rem;
        }

        .info-text {
            background: #e7f3ff;
            border-left: 4px solid #34AD54;
            padding: 0.75rem 1rem;
            border-radius: 8px;
            margin-bottom: 1.5rem;
            color: #263A4F;
            font-size: 0.9rem;
        }

        @media (max-width: 768px) {
            .login-body {
                padding: 2rem 1.5rem;
            }

            .login-header {
                padding: 2rem 1.5rem;
            }

            .login-header i {
                font-size: 3rem;
            }

            .login-header h1 {
                font-size: 1.5rem;
            }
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
    
    <div class="login-container">
        <div class="login-card">
            <div class="login-header">
                <i class="bi bi-person-circle"></i>
                <h1>Login</h1>
                <p>Welcome back! Please login to continue</p>
            </div>
            <div class="login-body">
                <?php
                // Display flash messages if any
                if (isset($_SESSION['flash_message'])) {
                    $message = $_SESSION['flash_message'];
                    $messageType = $_SESSION['flash_message_type'] ?? 'info';
                    unset($_SESSION['flash_message']);
                    unset($_SESSION['flash_message_type']);
                    echo '<div class="alert alert-' . htmlspecialchars($messageType) . ' alert-dismissible fade show" role="alert">';
                    echo htmlspecialchars($message);
                    echo '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>';
                    echo '</div>';
                }
                ?>
                <form method="post" action="login1.submit.php">
                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken); ?>">
                    <div class="form-group-elegant">
                        <label for="email"><i class="bi bi-envelope me-2"></i>Email Address</label>
                        <div class="input-icon-wrapper">
                            <i class="bi bi-envelope"></i>
                            <input type="email" class="form-control form-control-elegant" id="email" name="email" 
                                   placeholder="Enter your email" pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,3}$" required>
                        </div>
                    </div>
                    <div class="form-group-elegant">
                        <label for="password"><i class="bi bi-lock me-2"></i>Password</label>
                        <div class="input-icon-wrapper">
                            <i class="bi bi-lock-fill"></i>
                            <input type="password" class="form-control form-control-elegant" id="password" name="password" 
                                   placeholder="Enter your password (min. 6 characters)" pattern=".{6,}" required>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-login">
                        <i class="bi bi-box-arrow-in-right me-2"></i>Login
                    </button>
                </form>
                <div class="divider">
                    <span>OR</span>
                </div>
                <a href="signup.php" class="btn btn-secondary-action">
                    <i class="bi bi-person-plus me-2"></i>Create New Account
                </a>
            </div>
            </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>