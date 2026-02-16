<?php
require_once 'config.php';
require_once 'includes/Security.php';
require_once 'includes/Database.php';
require_once 'includes/Helper.php';

session_start();

// Check if user is logged in
$isLoggedIn = isset($_SESSION['email']) && isset($_SESSION['id']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>New - The Farmer's Best Friend</title>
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
            --card-shadow: 0 8px 30px rgba(0, 0, 0, 0.12);
        }

        body {
            background: linear-gradient(to bottom, #f8f9fa 0%, #ffffff 100%);
            font-family: 'Open Sans', sans-serif;
        }

        .new-content {
            padding: 4rem 0;
            text-align: center;
        }

        .new-content h1 {
            color: #263A4F;
            font-weight: 700;
            margin-bottom: 1rem;
        }

        .new-content p {
            color: #6c757d;
            font-size: 1.1rem;
            margin-bottom: 2rem;
        }

        .feature-card {
            background: white;
            border-radius: 15px;
            box-shadow: var(--card-shadow);
            padding: 2rem;
            margin-bottom: 2rem;
            transition: all 0.3s ease;
        }

        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 40px rgba(0, 0, 0, 0.15);
        }

        .feature-icon {
            font-size: 3rem;
            color: #34AD54;
            margin-bottom: 1rem;
        }
    </style>
</head>
<body>
    <?php require 'header_enhanced.php'; ?>

    <div class="container new-content">
        <div class="row">
            <div class="col-12 mb-5">
                <h1 class="display-4">✨ New Features</h1>
                <p class="lead">Discover the latest additions to The Farmer's Best Friend</p>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="feature-card">
                    <i class="bi bi-star-fill feature-icon"></i>
                    <h3>New Products</h3>
                    <p>Check out our latest ornamental flowers and plants</p>
                    <a href="products.php" class="btn btn-primary">View Products</a>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="feature-card">
                    <i class="bi bi-lightbulb-fill feature-icon"></i>
                    <h3>New Tips</h3>
                    <p>Learn the latest gardening tips and tricks</p>
                    <a href="blog.php" class="btn btn-primary">Read Blog</a>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="feature-card">
                    <i class="bi bi-gift-fill feature-icon"></i>
                    <h3>Special Offers</h3>
                    <p>Don't miss out on our exclusive deals</p>
                    <a href="products.php" class="btn btn-primary">Shop Now</a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="lib/easing/easing.min.js"></script>
    <script src="lib/waypoints/waypoints.min.js"></script>
    <script src="lib/counterup/counterup.min.js"></script>
    <script src="lib/owlcarousel/owl.carousel.min.js"></script>
    <script src="js/main.js"></script>
</body>
</html>

