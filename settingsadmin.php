<?php
session_start();
require 'connection.php';
if(!isset($_SESSION['userID'])){
    header('location:Adminlogin.php');
    exit();
}

// Get admin info
$admin_id = $_SESSION['userID'];
$admin_email = $_SESSION['Email'] ?? '';
$admin_name = $_SESSION['userName'] ?? 'Admin';

// Get success/error messages
$success_message = '';
$error_message = '';
if (isset($_GET['success'])) {
    $success_message = 'Password changed successfully!';
}
if (isset($_GET['error'])) {
    $error_message = 'Wrong password! Please try again.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Admin Settings - The Farmer's Best Friend</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <link href="img/favicon.ico" rel="icon">
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600&family=Roboto:wght@500;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <link href="css/mobile-enhancements.css" rel="stylesheet">
    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #34AD54 0%, #2d8f47 100%);
            --secondary-gradient: linear-gradient(135deg, #FF9933 0%, #ff8800 100%);
            --card-shadow: 0 8px 30px rgba(0, 0, 0, 0.12);
            --card-hover-shadow: 0 12px 40px rgba(0, 0, 0, 0.18);
        }

        body {
            background: linear-gradient(to bottom, #f8f9fa 0%, #ffffff 100%);
            font-family: 'Open Sans', sans-serif;
            min-height: 100vh;
        }

        .top-header {
            background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        .navbar {
            background: var(--primary-gradient) !important;
            box-shadow: 0 4px 15px rgba(52, 173, 84, 0.3);
            min-height: 80px;
            padding: 1.5rem 0 !important;
        }

        .settings-container {
            max-width: 600px;
            margin: 3rem auto;
            padding: 0 1rem;
        }

        .elegant-card {
            background: white;
            border-radius: 20px;
            box-shadow: var(--card-shadow);
            border: none;
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .elegant-card:hover {
            box-shadow: var(--card-hover-shadow);
            transform: translateY(-5px);
        }

        .card-header-elegant {
            background: linear-gradient(135deg, #263A4F 0%, #1e2d3f 100%);
            color: white;
            padding: 2.5rem 2rem;
            text-align: center;
            position: relative;
        }

        .card-header-elegant::before {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: var(--primary-gradient);
        }

        .card-header-elegant i {
            font-size: 3.5rem;
            margin-bottom: 1rem;
            opacity: 0.95;
            display: block;
        }

        .card-header-elegant h2 {
            margin: 0;
            font-weight: 700;
            font-size: 1.875rem;
            letter-spacing: 0.5px;
        }

        .card-header-elegant p {
            margin: 0.5rem 0 0 0;
            opacity: 0.9;
            font-size: 0.95rem;
        }

        .card-body-elegant {
            padding: 2.5rem;
        }

        .admin-info {
            background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
            border-radius: 15px;
            padding: 1.5rem;
            margin-bottom: 2rem;
            border: 2px solid #e9ecef;
        }

        .admin-info-item {
            display: flex;
            align-items: center;
            margin-bottom: 1rem;
        }

        .admin-info-item:last-child {
            margin-bottom: 0;
        }

        .admin-info-item i {
            color: #34AD54;
            font-size: 1.25rem;
            width: 30px;
            margin-right: 1rem;
        }

        .admin-info-item span {
            color: #6c757d;
            font-weight: 500;
        }

        .admin-info-item strong {
            color: #263A4F;
            margin-right: 0.5rem;
        }

        .form-group-elegant {
            margin-bottom: 1.75rem;
        }

        .form-group-elegant label {
            font-weight: 600;
            color: #263A4F;
            margin-bottom: 0.75rem;
            display: flex;
            align-items: center;
            font-size: 0.95rem;
        }

        .form-group-elegant label i {
            margin-right: 0.5rem;
            color: #34AD54;
            font-size: 1.1rem;
        }

        .form-control-elegant {
            border: 2px solid #e9ecef;
            border-radius: 12px;
            padding: 0.875rem 1.25rem;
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

        .form-control-elegant::placeholder {
            color: #adb5bd;
        }

        .input-icon-wrapper {
            position: relative;
        }

        .input-icon-wrapper i {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: #6c757d;
            z-index: 1;
        }

        .input-icon-wrapper .form-control-elegant {
            padding-left: 3rem;
        }

        .btn-elegant {
            background: var(--primary-gradient);
            border: none;
            border-radius: 12px;
            padding: 0.875rem 2.5rem;
            font-weight: 600;
            font-size: 1rem;
            color: white;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(52, 173, 84, 0.3);
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }

        .btn-elegant:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(52, 173, 84, 0.4);
            color: white;
        }

        .btn-elegant:active {
            transform: translateY(0);
        }

        .btn-back {
            background: linear-gradient(135deg, #6c757d 0%, #5a6268 100%);
            border: none;
            border-radius: 12px;
            padding: 0.75rem 2rem;
            font-weight: 600;
            color: white;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            margin-top: 1rem;
        }

        .btn-back:hover {
            transform: translateY(-2px);
            color: white;
            text-decoration: none;
        }

        .alert-elegant {
            border-radius: 12px;
            border: none;
            padding: 1rem 1.5rem;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .alert-success-elegant {
            background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%);
            color: #155724;
            border-left: 4px solid #28a745;
        }

        .alert-danger-elegant {
            background: linear-gradient(135deg, #f8d7da 0%, #f5c6cb 100%);
            color: #721c24;
            border-left: 4px solid #dc3545;
        }

        .password-strength {
            margin-top: 0.5rem;
            font-size: 0.85rem;
        }

        .password-strength.weak {
            color: #dc3545;
        }

        .password-strength.medium {
            color: #ffc107;
        }

        .password-strength.strong {
            color: #28a745;
        }

        @media (max-width: 768px) {
            .settings-container {
                margin: 2rem auto;
            }

            .card-body-elegant {
                padding: 2rem 1.5rem;
            }

            .card-header-elegant {
                padding: 2rem 1.5rem;
            }
        }
    </style>
</head>
<body>
    <div class="container-fluid px-5 d-none d-lg-block top-header">
        <div class="row gx-5 py-3 align-items-center">
            <div class="col-lg-3"></div>
            <div class="col-lg-6">
                <div class="d-flex align-items-center justify-content-center">
                    <a href="index.html" class="navbar-brand ms-lg-5">
                        <h1 class="m-0 display-4 text-primary"><span class="text-secondary">The Farmer's </span>Best Friend</h1>
                    </a>
                </div>
            </div>
            <div class="col-lg-3">
                <div class="d-flex align-items-center justify-content-end">
                    <a class="btn btn-primary btn-square rounded-circle me-2" href="logoutadmin.php" title="Logout">
                        <i class="bi bi-box-arrow-right"></i>
                    </a>
                    <a class="btn btn-primary btn-square rounded-circle me-2" href="admindashboard.php" title="Dashboard">
                        <i class="bi bi-speedometer2"></i>
                    </a>
                </div>
            </div>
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
                <a href="index.html" class="nav-item nav-link">Home</a>
                <a href="about.html" class="nav-item nav-link">About</a>
                <a href="settingsadmin.php" class="nav-item nav-link active">Settings</a>
                <a href="products.php" class="nav-item nav-link">Product</a>
                <a href="contact.html" class="nav-item nav-link">Contact</a>
            </div>
        </div>
    </nav>

    <div class="settings-container">
        <div class="elegant-card">
            <div class="card-header-elegant">
                <i class="bi bi-shield-lock"></i>
                <h2>Change Password</h2>
                <p>Update your admin account password</p>
            </div>
            <div class="card-body-elegant">
                <!-- Admin Info -->
                <div class="admin-info">
                    <div class="admin-info-item">
                        <i class="bi bi-person-circle"></i>
                        <div>
                            <strong>Name:</strong>
                            <span><?php echo htmlspecialchars($admin_name); ?></span>
                        </div>
                    </div>
                    <div class="admin-info-item">
                        <i class="bi bi-envelope"></i>
                        <div>
                            <strong>Email:</strong>
                            <span><?php echo htmlspecialchars($admin_email); ?></span>
                        </div>
                    </div>
                </div>

                <!-- Success/Error Messages -->
                <?php if ($success_message): ?>
                    <div class="alert-elegant alert-success-elegant">
                        <i class="bi bi-check-circle-fill"></i>
                        <span><?php echo htmlspecialchars($success_message); ?></span>
                    </div>
                <?php endif; ?>

                <?php if ($error_message): ?>
                    <div class="alert-elegant alert-danger-elegant">
                        <i class="bi bi-exclamation-triangle-fill"></i>
                        <span><?php echo htmlspecialchars($error_message); ?></span>
                    </div>
                <?php endif; ?>

                <!-- Change Password Form -->
                <form method="post" action="settings_script_admin.php" id="changePasswordForm">
                    <div class="form-group-elegant">
                        <label for="oldPassword">
                            <i class="bi bi-key"></i>
                            Old Password
                        </label>
                        <div class="input-icon-wrapper">
                            <i class="bi bi-lock"></i>
                            <input type="password" 
                                   class="form-control form-control-elegant" 
                                   id="oldPassword" 
                                   name="oldPassword" 
                                   placeholder="Enter your current password" 
                                   required>
                        </div>
                    </div>

                    <div class="form-group-elegant">
                        <label for="newPassword">
                            <i class="bi bi-key-fill"></i>
                            New Password
                        </label>
                        <div class="input-icon-wrapper">
                            <i class="bi bi-lock-fill"></i>
                            <input type="password" 
                                   class="form-control form-control-elegant" 
                                   id="newPassword" 
                                   name="newPassword" 
                                   placeholder="Enter your new password (min. 6 characters)" 
                                   minlength="6"
                                   required>
                        </div>
                        <div class="password-strength" id="passwordStrength"></div>
                    </div>

                    <div class="form-group-elegant">
                        <label for="retype">
                            <i class="bi bi-key-fill"></i>
                            Confirm New Password
                        </label>
                        <div class="input-icon-wrapper">
                            <i class="bi bi-lock-fill"></i>
                            <input type="password" 
                                   class="form-control form-control-elegant" 
                                   id="retype" 
                                   name="retype" 
                                   placeholder="Re-enter your new password" 
                                   minlength="6"
                                   required>
                        </div>
                        <div id="passwordMatch" style="margin-top: 0.5rem; font-size: 0.85rem;"></div>
                    </div>

                    <button type="submit" class="btn btn-elegant">
                        <i class="bi bi-check-circle"></i>
                        Change Password
                    </button>
                </form>

                <a href="admindashboard.php" class="btn-back">
                    <i class="bi bi-arrow-left"></i>
                    Back to Dashboard
                </a>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Password strength checker
        document.getElementById('newPassword').addEventListener('input', function() {
            const password = this.value;
            const strengthDiv = document.getElementById('passwordStrength');
            
            if (password.length === 0) {
                strengthDiv.textContent = '';
                strengthDiv.className = 'password-strength';
                return;
            }
            
            let strength = 0;
            if (password.length >= 6) strength++;
            if (password.length >= 8) strength++;
            if (/[a-z]/.test(password) && /[A-Z]/.test(password)) strength++;
            if (/[0-9]/.test(password)) strength++;
            if (/[^a-zA-Z0-9]/.test(password)) strength++;
            
            if (strength <= 2) {
                strengthDiv.textContent = 'Weak password';
                strengthDiv.className = 'password-strength weak';
            } else if (strength <= 3) {
                strengthDiv.textContent = 'Medium password';
                strengthDiv.className = 'password-strength medium';
            } else {
                strengthDiv.textContent = 'Strong password';
                strengthDiv.className = 'password-strength strong';
            }
        });

        // Password match checker
        document.getElementById('retype').addEventListener('input', function() {
            const newPassword = document.getElementById('newPassword').value;
            const retype = this.value;
            const matchDiv = document.getElementById('passwordMatch');
            
            if (retype.length === 0) {
                matchDiv.textContent = '';
                return;
            }
            
            if (newPassword === retype) {
                matchDiv.innerHTML = '<i class="bi bi-check-circle text-success"></i> Passwords match';
                matchDiv.className = 'text-success';
            } else {
                matchDiv.innerHTML = '<i class="bi bi-x-circle text-danger"></i> Passwords do not match';
                matchDiv.className = 'text-danger';
            }
        });

        // Form validation
        document.getElementById('changePasswordForm').addEventListener('submit', function(e) {
            const newPassword = document.getElementById('newPassword').value;
            const retype = document.getElementById('retype').value;
            
            if (newPassword !== retype) {
                e.preventDefault();
                alert('Passwords do not match!');
                return false;
            }
            
            if (newPassword.length < 6) {
                e.preventDefault();
                alert('Password must be at least 6 characters long!');
                return false;
            }
        });
    </script>
</body>
</html>