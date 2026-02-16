<?php
    require_once 'config.php';
    require_once 'includes/Security.php';
    session_start();
    require 'check_if_added.php';
    require 'connection.php';
    
    // Generate CSRF token
    $csrfToken = Security::generateCSRFToken();
    
    // Check if user is logged in
    $isLoggedIn = isset($_SESSION['email']) && isset($_SESSION['id']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Our Products - The Farmer's Best Friend</title>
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
            --card-hover-shadow: 0 12px 40px rgba(0, 0, 0, 0.18);
        }

        body {
            background: linear-gradient(to bottom, #f8f9fa 0%, #ffffff 100%);
            font-family: 'Open Sans', sans-serif;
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

        .navbar-nav .nav-link {
            transition: all 0.3s ease;
            font-weight: 500;
            padding: 0.5rem 1.5rem !important;
        }

        .navbar-nav .nav-link:hover,
        .navbar-nav .nav-link.active {
            background: rgba(255, 255, 255, 0.2);
            border-radius: 8px;
            transform: translateY(-2px);
        }

        .bg-hero {
            background: linear-gradient(135deg, rgba(52, 173, 84, 0.9) 0%, rgba(45, 143, 71, 0.9) 100%), url(../img/carousel-1.png) top right no-repeat !important;
            background-size: cover !important;
            border-radius: 0 0 20px 20px;
            box-shadow: 0 4px 15px rgba(52, 173, 84, 0.3);
            position: relative;
            overflow: hidden;
        }

        .bg-hero .btn {
            border-radius: 50px;
            padding: 0.875rem 2.5rem;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        }

        .bg-hero .btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.3);
        }

        .product-card {
            background: white;
            border-radius: 20px;
            box-shadow: var(--card-shadow);
            border: none;
            overflow: hidden;
            transition: all 0.3s ease;
            height: 100%;
            display: flex;
            flex-direction: column;
            margin-bottom: 2rem;
        }

        .product-card:hover {
            box-shadow: var(--card-hover-shadow);
            transform: translateY(-8px);
        }

        .product-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(52, 173, 84, 0.9);
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            transition: all 0.3s ease;
        }

        .product-card:hover .product-overlay {
            opacity: 1;
        }

        .product-quick-view {
            color: white;
            text-decoration: none;
            font-weight: 600;
            padding: 0.75rem 1.5rem;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 25px;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .product-quick-view:hover {
            background: rgba(255, 255, 255, 0.3);
            color: white;
            transform: scale(1.05);
        }

        .product-price .currency {
            font-size: 1rem;
            margin-right: 0.25rem;
        }

        .product-price .amount {
            font-size: 1.75rem;
        }

        .product-image-wrapper {
            position: relative;
            overflow: hidden;
            height: 250px;
            background: #f8f9fa;
        }

        .product-image-wrapper img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s ease;
        }

        .product-card:hover .product-image-wrapper img {
            transform: scale(1.1);
        }

        .product-badge {
            position: absolute;
            top: 15px;
            right: 15px;
            background: rgba(52, 173, 84, 0.95);
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
        }

        .product-body {
            padding: 1.5rem;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }

        .product-code {
            font-size: 0.85rem;
            color: #6c757d;
            font-weight: 500;
            margin-bottom: 0.5rem;
        }

        .product-name {
            font-size: 1.25rem;
            font-weight: 700;
            color: #263A4F;
            margin-bottom: 1rem;
            min-height: 3rem;
        }

        .product-price {
            font-size: 1.5rem;
            font-weight: 700;
            color: #34AD54;
            margin-bottom: 0.5rem;
        }

        .product-stock {
            font-size: 0.9rem;
            color: #6c757d;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .product-stock i {
            color: #34AD54;
        }

        .quantity-selector {
            margin-bottom: 1rem;
        }

        .quantity-selector label {
            font-size: 0.9rem;
            font-weight: 600;
            color: #263A4F;
            margin-bottom: 0.5rem;
            display: block;
        }

        .quantity-input {
            border: 2px solid #e9ecef;
            border-radius: 8px;
            padding: 0.5rem;
            width: 100%;
            text-align: center;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .quantity-input:focus {
            border-color: #34AD54;
            outline: none;
            box-shadow: 0 0 0 0.2rem rgba(52, 173, 84, 0.15);
        }

        .btn-add-cart {
            background: var(--primary-gradient);
            border: none;
            border-radius: 10px;
            padding: 0.875rem 1.5rem;
            font-weight: 600;
            color: white;
            width: 100%;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(52, 173, 84, 0.3);
            margin-top: auto;
        }

        .btn-add-cart:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(52, 173, 84, 0.4);
            color: white;
        }

        .btn-in-cart {
            background: linear-gradient(135deg, #28a745 0%, #218838 100%);
            border: none;
            border-radius: 10px;
            padding: 0.875rem 1.5rem;
            font-weight: 600;
            color: white;
            width: 100%;
            cursor: not-allowed;
            opacity: 0.8;
        }

        .btn-login-required {
            background: linear-gradient(135deg, #6c757d 0%, #5a6268 100%);
            border: none;
            border-radius: 10px;
            padding: 0.875rem 1.5rem;
            font-weight: 600;
            color: white;
            width: 100%;
            text-decoration: none;
            display: block;
            text-align: center;
            transition: all 0.3s ease;
        }

        .btn-login-required:hover {
            transform: translateY(-2px);
            color: white;
            text-decoration: none;
        }

        .empty-products {
            text-align: center;
            padding: 4rem 2rem;
            background: white;
            border-radius: 20px;
            box-shadow: var(--card-shadow);
        }

        .empty-products i {
            font-size: 5rem;
            color: #dee2e6;
            margin-bottom: 1.5rem;
        }

        .empty-products h3 {
            color: #6c757d;
            margin-bottom: 1rem;
            font-weight: 700;
        }

        .empty-products p {
            color: #adb5bd;
            font-size: 1.1rem;
        }

        .btn-outline-primary {
            border: 2px solid #34AD54;
            color: #34AD54;
            border-radius: 25px;
            padding: 0.5rem 1.5rem;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-outline-primary:hover {
            background: var(--primary-gradient);
            border-color: #34AD54;
            color: white;
            transform: translateY(-2px);
        }

        .btn-outline-primary.active {
            background: var(--primary-gradient);
            border-color: #34AD54;
            color: white;
        }

        .navbar {
            background: var(--primary-gradient) !important;
            box-shadow: 0 4px 15px rgba(52, 173, 84, 0.3);
        }

        .navbar-nav .nav-link {
            transition: all 0.3s ease;
            font-weight: 500;
            padding: 0.5rem 1.5rem !important;
        }

        .navbar-nav .nav-link:hover,
        .navbar-nav .nav-link.active {
            background: rgba(255, 255, 255, 0.2);
            border-radius: 8px;
            transform: translateY(-2px);
        }

        .elegant-footer {
            background: linear-gradient(135deg, #1e2d3f 0%, #263A4F 50%, #1e2d3f 100%);
            margin-top: 4rem;
            position: relative;
            overflow: hidden;
        }

        .elegant-footer::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: var(--primary-gradient);
        }

        .footer-content {
            padding: 4rem 0 2rem;
        }

        .footer-section h5 {
            color: #ffffff;
            font-weight: 700;
            margin-bottom: 1.5rem;
            font-size: 1.25rem;
            position: relative;
            padding-bottom: 0.75rem;
        }

        .footer-section h5::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 50px;
            height: 3px;
            background: var(--primary-gradient);
            border-radius: 2px;
        }

        .footer-section p,
        .footer-section a {
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            transition: all 0.3s ease;
            line-height: 1.8;
        }

        .footer-section a:hover {
            color: #34AD54;
            transform: translateX(5px);
        }

        .footer-contact-item {
            display: flex;
            align-items: flex-start;
            margin-bottom: 1.25rem;
        }

        .footer-contact-item i {
            color: #34AD54;
            font-size: 1.2rem;
            margin-right: 1rem;
            margin-top: 0.25rem;
            flex-shrink: 0;
        }

        .footer-links {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .footer-links li {
            margin-bottom: 0.75rem;
        }

        .footer-links a {
            display: flex;
            align-items: center;
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .footer-links a i {
            margin-right: 0.75rem;
            color: #34AD54;
            font-size: 0.9rem;
            transition: all 0.3s ease;
        }

        .footer-links a:hover {
            color: #34AD54;
            transform: translateX(5px);
        }

        .footer-links a:hover i {
            transform: translateX(3px);
        }

        .footer-social {
            display: flex;
            gap: 1rem;
            margin-top: 1.5rem;
        }

        .footer-social a {
            width: 45px;
            height: 45px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            transition: all 0.3s ease;
            border: 2px solid transparent;
        }

        .footer-social a:hover {
            background: var(--primary-gradient);
            border-color: #34AD54;
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(52, 173, 84, 0.3);
        }

        .footer-bottom {
            background: rgba(0, 0, 0, 0.3);
            padding: 1.5rem 0;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }

        .footer-bottom p {
            color: rgba(255, 255, 255, 0.7);
            margin: 0;
        }

        .footer-bottom a {
            color: #34AD54;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .footer-bottom a:hover {
            color: #2d8f47;
            text-decoration: underline;
        }

        .back-to-top {
            border-radius: 50px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
            transition: all 0.3s ease;
        }

        .back-to-top:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.3);
        }

        @media (max-width: 768px) {
            .product-image-wrapper {
                height: 200px;
            }
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg bg-primary navbar-dark shadow-sm px-3 px-lg-5">
        <a href="index.html" class="navbar-brand d-flex d-lg-none">
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarCollapse">
            <div class="navbar-nav mx-auto py-0">
                <a href="index.html" class="nav-item nav-link">Home</a>
                <a href="about.html" class="nav-item nav-link">About</a>
                <a href="service.html" class="nav-item nav-link">Service</a>
                <a href="products.php" class="nav-item nav-link active">Product</a>
                <a href="contact.html" class="nav-item nav-link">Contact</a>
            </div>
        </div>
    </nav>
  
    <!-- Products Hero Section -->
    <div class="container-fluid py-5 mb-5" style="background: linear-gradient(135deg, rgba(52, 173, 84, 0.1) 0%, rgba(45, 143, 71, 0.1) 100%);">
        <div class="container text-center">
            <h6 class="text-primary text-uppercase mb-3" style="letter-spacing: 2px; font-weight: 600;">Our Products</h6>
            <h1 class="display-4 mb-4" style="color: #263A4F; font-weight: 700;">Premium Ornamental Flowers & Plants</h1>
            <p class="lead mb-0" style="color: #6c757d; max-width: 700px; margin: 0 auto;">Discover a wide variety of beautiful ornamental flowers, plants, seeds, and gardening supplies. Quality products for your garden and home.</p>
        </div>
    </div>

    <!-- Products Section -->
    <div class="container mb-5">
        <div class="row mb-4">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center flex-wrap">
                    <div>
                        <h3 class="mb-0" style="color: #263A4F; font-weight: 700;">All Products</h3>
                        <p class="text-muted mb-0">Browse our complete collection</p>
                </div>
                    <div class="d-flex gap-2 mt-3 mt-md-0">
                        <button class="btn btn-outline-primary" onclick="filterProducts('all')">
                            <i class="bi bi-grid me-2"></i>All
                        </button>
                        <button class="btn btn-outline-primary" onclick="filterProducts('flowers')">
                            <i class="bi bi-flower2 me-2"></i>Flowers
                        </button>
                        <button class="btn btn-outline-primary" onclick="filterProducts('plants')">
                            <i class="bi bi-tree me-2"></i>Plants
                        </button>
            </div>
        </div>
    </div>
        </div>
        <div class="row" id="products-container">
        <?php
            $sql = "SELECT item_code, item_name, quantity, price, image FROM market WHERE quantity > 0 ORDER BY item_code DESC";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    $item_code = $row['item_code'];
                    $item_name = htmlspecialchars($row['item_name']);
                    $quantity = $row['quantity'];
                    $price = number_format($row['price'], 2);
                    $image = htmlspecialchars($row['image']);
            ?>
            <div class="col-lg-3 col-md-4 col-sm-6 mb-4 product-item" data-category="all">
                <div class="product-card">
                    <div class="product-image-wrapper">
                        <img src="<?php echo $image; ?>" alt="<?php echo $item_name; ?>" onerror="this.src='img/default-product.jpg'">
                        <div class="product-badge">
                            <i class="bi bi-tag-fill me-1"></i>#<?php echo $item_code; ?>
                        </div>
                        <div class="product-overlay">
                            <a href="#" class="product-quick-view" data-bs-toggle="modal" data-bs-target="#productModal<?php echo $item_code; ?>">
                                <i class="bi bi-eye"></i> Quick View
                            </a>
                        </div>
                    </div>
                    <div class="product-body">
                        <div class="product-code">
                            <i class="bi bi-hash me-1"></i>Item Code: <?php echo $item_code; ?>
                        </div>
                        <h3 class="product-name"><?php echo $item_name; ?></h3>
                        <div class="product-price">
                            <span class="currency">Rs.</span>
                            <span class="amount"><?php echo $price; ?></span>
                        </div>
                        <div class="product-stock">
                            <i class="bi bi-check-circle-fill"></i>
                            <span><?php echo $quantity; ?> pieces available</span>
                        </div>
                        <form action="cart_add.php" method="post" class="product-form">
                            <div class="quantity-selector">
                                <label for="quantity<?php echo $item_code; ?>">
                                    <i class="bi bi-123 me-1"></i>Quantity:
                                </label>
                            <input type="hidden" name="id" value="<?php echo $item_code; ?>">
                                <input type="number" name="quantity" id="quantity<?php echo $item_code; ?>" 
                                       class="quantity-input" value="1" min="1" max="<?php echo $quantity; ?>" required>
                        </div>
                    <?php if (!isset($_SESSION['email'])) { ?>
                                <a href="Login1.php" class="btn btn-login-required">
                                    <i class="bi bi-box-arrow-in-right me-2"></i>Login to Buy
                                </a>
                    <?php } else { ?>
                        <?php if (check_if_added_to_cart($item_code)) { ?>
                                    <button type="button" class="btn btn-in-cart" disabled>
                                        <i class="bi bi-check-circle me-2"></i>Added to Cart
                                    </button>
                        <?php } else { ?>
                                    <button type="submit" name="submit" class="btn btn-add-cart">
                                        <i class="bi bi-cart-plus me-2"></i>Add to Cart
                                    </button>
                        <?php } ?>
                    <?php } ?>
                        </form>
                </div>
            </div>
        </div>
        <?php
                }
            } else {
            ?>
            <div class="col-12">
                <div class="empty-products">
                    <i class="bi bi-inbox"></i>
                    <h3>No Products Available</h3>
                    <p>Check back soon for new products!</p>
                </div>
            </div>
            <?php
            }
            ?>
        </div>
    </div>

    <!-- Elegant Footer -->
    <footer class="elegant-footer text-white">
        <div class="container footer-content">
            <div class="row g-4">
                <!-- About Section -->
                <div class="col-lg-4 col-md-6 footer-section">
                    <h5>About OFGMS</h5>
                    <p>Ornamental Flower Growers Management System - Your trusted partner in cultivating beauty, sustainability, and success in the ornamental flower industry.</p>
                    <div class="footer-social">
                        <a href="#" title="Facebook"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" title="Twitter"><i class="fab fa-twitter"></i></a>
                        <a href="#" title="Instagram"><i class="fab fa-instagram"></i></a>
                        <a href="#" title="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                        <a href="#" title="YouTube"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>

                <!-- Quick Links -->
                <div class="col-lg-2 col-md-6 footer-section">
                    <h5>Quick Links</h5>
                    <ul class="footer-links">
                        <li><a href="index.html"><i class="bi bi-chevron-right"></i>Home</a></li>
                        <li><a href="about.html"><i class="bi bi-chevron-right"></i>About Us</a></li>
                        <li><a href="service.html"><i class="bi bi-chevron-right"></i>Services</a></li>
                        <li><a href="products.php"><i class="bi bi-chevron-right"></i>Products</a></li>
                        <li><a href="contact.html"><i class="bi bi-chevron-right"></i>Contact</a></li>
                    </ul>
                </div>

                <!-- Services -->
                <div class="col-lg-2 col-md-6 footer-section">
                    <h5>Our Services</h5>
                    <ul class="footer-links">
                        <li><a href="service.html"><i class="bi bi-chevron-right"></i>Marketplace</a></li>
                        <li><a href="service.html"><i class="bi bi-chevron-right"></i>Plant Care</a></li>
                        <li><a href="test.php"><i class="bi bi-chevron-right"></i>Expert Chat</a></li>
                        <li><a href="blog.php"><i class="bi bi-chevron-right"></i>Blog & Guides</a></li>
                        <li><a href="service.html"><i class="bi bi-chevron-right"></i>Analytics</a></li>
                    </ul>
                </div>

                <!-- Contact Info -->
                <div class="col-lg-4 col-md-6 footer-section">
                    <h5>Get In Touch</h5>
                    <div class="footer-contact-item">
                        <i class="bi bi-geo-alt-fill"></i>
                        <div>
                            <p class="mb-0">301/B, Rockhill, Badulla, Sri Lanka</p>
                        </div>
                    </div>
                    <div class="footer-contact-item">
                        <i class="bi bi-envelope-fill"></i>
                        <div>
                            <p class="mb-0"><a href="mailto:shyamalikrishnthi3@gmail.com">shyamalikrishnthi3@gmail.com</a></p>
                        </div>
                    </div>
                    <div class="footer-contact-item">
                        <i class="bi bi-telephone-fill"></i>
                        <div>
                            <p class="mb-0"><a href="tel:+94789243156">0789243156</a></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-md-6 text-center text-md-start">
                        <p class="mb-0">&copy; <?php echo date('Y'); ?> <a href="#">OFGMS</a>. All Rights Reserved.</p>
                    </div>
                    <div class="col-md-6 text-center text-md-end">
                        <p class="mb-0">Designed by <a href="#">Shyamali</a></p>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <a href="#" class="btn btn-secondary py-3 fs-4 back-to-top"><i class="bi bi-arrow-up"></i></a>

    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="lib/easing/easing.min.js"></script>
    <script src="lib/waypoints/waypoints.min.js"></script>
    <script src="lib/counterup/counterup.min.js"></script>
    <script src="lib/owlcarousel/owl.carousel.min.js"></script>
    <script src="js/main.js"></script>
    <script>
        function filterProducts(category) {
            const products = document.querySelectorAll('.product-item');
            const buttons = document.querySelectorAll('.btn-outline-primary');
            
            // Update active button
            buttons.forEach(btn => {
                btn.classList.remove('active');
                if (btn.textContent.trim().toLowerCase().includes(category.toLowerCase()) || 
                    (category === 'all' && btn.textContent.trim().toLowerCase().includes('all'))) {
                    btn.classList.add('active');
                }
            });
            
            // Filter products
            products.forEach(product => {
                if (category === 'all') {
                    product.style.display = 'block';
                } else {
                    const productCategory = product.getAttribute('data-category');
                    product.style.display = (productCategory === category || productCategory === 'all') ? 'block' : 'none';
                }
            });
        }
        
        // Set 'All' button as active by default
        document.addEventListener('DOMContentLoaded', function() {
            const allButton = document.querySelector('.btn-outline-primary');
            if (allButton) {
                allButton.classList.add('active');
            }
        });
    </script>
</body>
</html>