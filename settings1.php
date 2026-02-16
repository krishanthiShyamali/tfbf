<?php
    session_start();
    require 'connection.php';
    if(!isset($_SESSION['email'])){
        header('location:login1.php');
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Change Password - The Farmer's Best Friend</title>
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
            --card-shadow: 0 8px 30px rgba(0, 0, 0, 0.12);
        }

        body {
            background: linear-gradient(to bottom, #f8f9fa 0%, #ffffff 100%);
            min-height: 100vh;
        }

        .settings-container {
            max-width: 500px;
            margin: 3rem auto;
        }

        .elegant-card {
            background: white;
            border-radius: 20px;
            box-shadow: var(--card-shadow);
            border: none;
            overflow: hidden;
        }

        .card-header-elegant {
            background: linear-gradient(135deg, #263A4F 0%, #1e2d3f 100%);
            color: white;
            padding: 2rem;
            text-align: center;
        }

        .card-header-elegant i {
            font-size: 3rem;
            margin-bottom: 1rem;
            opacity: 0.9;
        }

        .card-header-elegant h2 {
            margin: 0;
            font-weight: 700;
            font-size: 1.75rem;
        }

        .card-body-elegant {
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

        .form-control-elegant {
            border: 2px solid #e9ecef;
            border-radius: 10px;
            padding: 0.875rem 1.25rem;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: #f8f9fa;
        }

        .form-control-elegant:focus {
            border-color: #34AD54;
            background: white;
            box-shadow: 0 0 0 0.2rem rgba(52, 173, 84, 0.15);
            outline: none;
        }

        .btn-elegant {
            background: var(--primary-gradient);
            border: none;
            border-radius: 10px;
            padding: 0.875rem 2rem;
            font-weight: 600;
            font-size: 1rem;
            color: white;
            width: 100%;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(52, 173, 84, 0.3);
        }

        .btn-elegant:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(52, 173, 84, 0.4);
            color: white;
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
            z-index: 10;
        }

        .input-icon-wrapper .form-control-elegant {
            padding-left: 3rem;
        }

        @media (max-width: 768px) {
            .settings-container {
                margin: 2rem 1rem;
                max-width: 100%;
            }

            .card-body-elegant {
                padding: 1.5rem;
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
            <div class="col-lg-3">
                <div class="d-flex align-items-center justify-content-end">
                    <a class="btn btn-primary btn-square rounded-circle me-2" href="settings1.php" title="Settings"><i class="bi bi-gear"></i></a>
                    <a class="btn btn-primary btn-square rounded-circle me-2" href="logout.php" title="Logout"><i class="bi bi-box-arrow-right"></i></a>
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
                <a href="settings1.php" class="nav-item nav-link active">Settings</a>
                <a href="products.php" class="nav-item nav-link">Product</a>
                <a href="contact.html" class="nav-item nav-link">Contact</a>
            </div>
        </div>
    </nav>

    <?php require 'header_enhanced.php'; ?>

    <div class="settings-container">
        <div class="elegant-card">
            <div class="card-header-elegant">
                <i class="bi bi-shield-lock"></i>
                <h2>Change Password</h2>
                <p class="mb-0 mt-2" style="opacity: 0.9; font-size: 0.95rem;">Update your account password</p>
            </div>
            <div class="card-body-elegant">
                <form method="post" action="setting_script1.php">
                    <div class="form-group-elegant">
                        <label for="oldPassword"><i class="bi bi-key me-2"></i>Old Password</label>
                        <div class="input-icon-wrapper">
                            <i class="bi bi-lock"></i>
                            <input type="password" class="form-control form-control-elegant" id="oldPassword" name="oldPassword" placeholder="Enter your current password" required>
                        </div>
                    </div>
                    <div class="form-group-elegant">
                        <label for="newPassword"><i class="bi bi-key-fill me-2"></i>New Password</label>
                        <div class="input-icon-wrapper">
                            <i class="bi bi-lock-fill"></i>
                            <input type="password" class="form-control form-control-elegant" id="newPassword" name="newPassword" placeholder="Enter your new password" required>
                        </div>
                    </div>
                    <div class="form-group-elegant">
                        <label for="retype"><i class="bi bi-key me-2"></i>Re-type New Password</label>
                        <div class="input-icon-wrapper">
                            <i class="bi bi-lock"></i>
                            <input type="password" class="form-control form-control-elegant" id="retype" name="retype" placeholder="Confirm your new password" required>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-elegant">
                        <i class="bi bi-check-circle me-2"></i>Change Password
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>


        .input-icon-wrapper {
            position: relative;
        }

        .input-icon-wrapper i {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: #6c757d;
            z-index: 10;
        }

        .input-icon-wrapper .form-control-elegant {
            padding-left: 3rem;
        }

        @media (max-width: 768px) {
            .settings-container {
                margin: 2rem 1rem;
                max-width: 100%;
            }

            .card-body-elegant {
                padding: 1.5rem;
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
            <div class="col-lg-3">
                <div class="d-flex align-items-center justify-content-end">
                    <a class="btn btn-primary btn-square rounded-circle me-2" href="settings1.php" title="Settings"><i class="bi bi-gear"></i></a>
                    <a class="btn btn-primary btn-square rounded-circle me-2" href="logout.php" title="Logout"><i class="bi bi-box-arrow-right"></i></a>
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
                <a href="settings1.php" class="nav-item nav-link active">Settings</a>
                <a href="products.php" class="nav-item nav-link">Product</a>
                <a href="contact.html" class="nav-item nav-link">Contact</a>
            </div>
        </div>
    </nav>

    <?php require 'header_enhanced.php'; ?>

    <div class="settings-container">
        <div class="elegant-card">
            <div class="card-header-elegant">
                <i class="bi bi-shield-lock"></i>
                <h2>Change Password</h2>
                <p class="mb-0 mt-2" style="opacity: 0.9; font-size: 0.95rem;">Update your account password</p>
            </div>
            <div class="card-body-elegant">
                <form method="post" action="setting_script1.php">
                    <div class="form-group-elegant">
                        <label for="oldPassword"><i class="bi bi-key me-2"></i>Old Password</label>
                        <div class="input-icon-wrapper">
                            <i class="bi bi-lock"></i>
                            <input type="password" class="form-control form-control-elegant" id="oldPassword" name="oldPassword" placeholder="Enter your current password" required>
                        </div>
                    </div>
                    <div class="form-group-elegant">
                        <label for="newPassword"><i class="bi bi-key-fill me-2"></i>New Password</label>
                        <div class="input-icon-wrapper">
                            <i class="bi bi-lock-fill"></i>
                            <input type="password" class="form-control form-control-elegant" id="newPassword" name="newPassword" placeholder="Enter your new password" required>
                        </div>
                    </div>
                    <div class="form-group-elegant">
                        <label for="retype"><i class="bi bi-key me-2"></i>Re-type New Password</label>
                        <div class="input-icon-wrapper">
                            <i class="bi bi-lock"></i>
                            <input type="password" class="form-control form-control-elegant" id="retype" name="retype" placeholder="Confirm your new password" required>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-elegant">
                        <i class="bi bi-check-circle me-2"></i>Change Password
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
