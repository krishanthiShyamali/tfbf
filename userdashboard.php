<?php

session_start();

if (!isset($_SESSION['id'])) {
    header("Location: login1.php");
    exit();
}


require 'connection.php';
?>
<?php 
        
        if (isset($_GET['action']) && isset($_GET['id'])) {
            $userID = $_SESSION['id'];
            $plantID = $_GET['id'];

            if ($_GET['action'] == 'add') {
                $addPlantSql = "INSERT INTO user_plants (UserID, PlantID) VALUES ($userID, $plantID)";
                $conn->query($addPlantSql);
            } elseif ($_GET['action'] == 'remove') {
                $removePlantSql = "DELETE FROM user_plants WHERE UserID = $userID AND plantr_id = $plantID";
                $conn->query($removePlantSql);
            }

           
            
            
        }
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>User Dashboard - The Farmer's Best Friend</title>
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
            --card-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            --card-hover-shadow: 0 8px 30px rgba(0, 0, 0, 0.12);
        }

        body {
            background: linear-gradient(to bottom, #f8f9fa 0%, #ffffff 100%);
            min-height: 100vh;
        }

        .elegant-card {
            background: white;
            border-radius: 15px;
            box-shadow: var(--card-shadow);
            border: none;
            transition: all 0.3s ease;
            overflow: hidden;
            margin-bottom: 2rem;
        }

        .elegant-card:hover {
            box-shadow: var(--card-hover-shadow);
            transform: translateY(-5px);
        }

        .elegant-card .card-header {
            background: linear-gradient(135deg, #263A4F 0%, #1e2d3f 100%);
            color: white;
            padding: 1.25rem 1.5rem;
            border: none;
            font-weight: 600;
            font-size: 1.1rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .elegant-card .card-header i {
            font-size: 1.3rem;
        }

        .elegant-card .card-body {
            padding: 1.5rem;
        }

        .plant-item {
            padding: 1rem 1.25rem;
            border: none;
            border-bottom: 1px solid #f0f0f0;
            transition: all 0.2s ease;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .plant-item:last-child {
            border-bottom: none;
        }

        .plant-item:hover {
            background: linear-gradient(90deg, #f8f9fa 0%, #ffffff 100%);
            padding-left: 1.5rem;
        }

        .plant-item .plant-name {
            font-size: 1rem;
            font-weight: 500;
            color: #263A4F;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .plant-item .plant-name i {
            color: #34AD54;
            font-size: 1.1rem;
        }

        .btn-elegant {
            border-radius: 8px;
            padding: 0.5rem 1.25rem;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        .btn-elegant:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }

        .btn-add {
            background: var(--primary-gradient);
            border: none;
            color: white;
        }

        .btn-add:hover {
            background: linear-gradient(135deg, #2d8f47 0%, #34AD54 100%);
            color: white;
        }

        .btn-remove {
            background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
            border: none;
            color: white;
        }

        .btn-remove:hover {
            background: linear-gradient(135deg, #c82333 0%, #dc3545 100%);
            color: white;
        }

        .empty-state {
            text-align: center;
            padding: 3rem 2rem;
            color: #6c757d;
        }

        .empty-state i {
            font-size: 4rem;
            color: #dee2e6;
            margin-bottom: 1rem;
        }

        .empty-state h4 {
            color: #6c757d;
            font-weight: 600;
            margin-bottom: 0.5rem;
        }

        .empty-state p {
            color: #adb5bd;
            font-size: 0.95rem;
        }

        .quick-links-card {
            background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
        }

        .quick-link-item {
            padding: 1rem 1.25rem;
            border: none;
            border-bottom: 1px solid #f0f0f0;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            color: #263A4F;
        }

        .quick-link-item:last-child {
            border-bottom: none;
        }

        .quick-link-item:hover {
            background: linear-gradient(90deg, #34AD54 0%, #2d8f47 100%);
            color: white;
            padding-left: 1.5rem;
            transform: translateX(5px);
        }

        .quick-link-item:hover i {
            color: white;
        }

        .quick-link-item i {
            font-size: 1.2rem;
            color: #34AD54;
            width: 24px;
            transition: all 0.2s ease;
        }

        .quick-link-item span {
            font-weight: 500;
            font-size: 1rem;
        }

        .plant-link {
            color: #34AD54;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .plant-link:hover {
            color: #2d8f47;
            text-decoration: underline;
        }

        .plant-link i {
            font-size: 0.9rem;
        }

        .stats-badge {
            display: inline-block;
            background: rgba(52, 173, 84, 0.1);
            color: #34AD54;
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
            margin-left: 10px;
        }

        @media (max-width: 768px) {
            .elegant-card {
                margin-bottom: 1.5rem;
            }

            .plant-item {
                flex-direction: column;
                align-items: flex-start;
                gap: 10px;
            }

            .plant-item .btn-elegant {
                width: 100%;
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
                    <a class="btn btn-primary btn-square rounded-circle me-2" href="logout.php" title="Logout"><i class="bi bi-box-arrow-right"></i></a>
                    <a class="btn btn-primary btn-square rounded-circle me-2" href="settings1.php" title="Settings"><i class="bi bi-gear"></i></a>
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
                <h1 class="m-0 display-6 text-secondary"><span class="text-white">User Dashboard</span></h1>
            </div>
        </div>
    </nav>

    <?php require 'header_enhanced.php'; ?>

    <div class="container mb-5 mt-4">
        <div class="row">
            <!-- Available Plants Card -->
            <div class="col-lg-6 mb-4">
                <div class="elegant-card">
                    <div class="card-header">
                        <i class="bi bi-list-ul"></i>
                        <span>Available Plants</span>
                        <?php
                        $countSql = "SELECT COUNT(*) as count FROM plant";
                        $countResult = $conn->query($countSql);
                        $count = $countResult->fetch_assoc()['count'] ?? 0;
                        if ($count > 0) {
                            echo '<span class="stats-badge">' . $count . ' plants</span>';
                        }
                        ?>
                    </div>
                    <div class="card-body p-0">
                        <?php
                        $sql = "SELECT * FROM plant";
                        $result = $conn->query($sql);

                        if ($result->num_rows > 0) {
                            echo '<div class="list-group list-group-flush">';
                            while ($row = $result->fetch_assoc()) {
                                echo '<div class="plant-item">';
                                echo '<div class="plant-name">';
                                echo '<i class="bi bi-flower2"></i>';
                                echo '<span>' . htmlspecialchars($row['Name']) . '</span>';
                                echo '</div>';
                                echo '<a class="btn btn-elegant btn-add btn-sm" href="userdashboard.php?action=add&id=' . $row['PlantID'] . '">';
                                echo '<i class="bi bi-plus-circle me-1"></i>Add to My List';
                                echo '</a>';
                                echo '</div>';
                            }
                            echo '</div>';
                        } else {
                            echo '<div class="empty-state">';
                            echo '<i class="bi bi-inbox"></i>';
                            echo '<h4>No Plants Available</h4>';
                            echo '<p>Check back later for new plants</p>';
                            echo '</div>';
                        }
                        ?>
                    </div>
                </div>
            </div>

            <!-- My Plant List Card -->
            <div class="col-lg-6 mb-4">
                <div class="elegant-card">
                    <div class="card-header">
                        <i class="bi bi-bookmark-heart"></i>
                        <span>My Plant List</span>
                        <?php
                        $userID = $_SESSION['id'];
                        $userCountSql = "SELECT COUNT(*) as count FROM user_plants WHERE UserID = $userID";
                        $userCountResult = $conn->query($userCountSql);
                        $userCount = $userCountResult->fetch_assoc()['count'] ?? 0;
                        if ($userCount > 0) {
                            echo '<span class="stats-badge">' . $userCount . ' plants</span>';
                        }
                        ?>
                    </div>
                    <div class="card-body p-0">
                        <?php
                        $userPlantSql = "SELECT p.*,up.* FROM plant p JOIN user_plants up ON p.PlantID = up.PlantID WHERE up.UserID = $userID";
                        $userPlantResult = $conn->query($userPlantSql);

                        if ($userPlantResult->num_rows > 0) {
                            echo '<div class="list-group list-group-flush">';
                            while ($row = $userPlantResult->fetch_assoc()) {
                                echo '<div class="plant-item">';
                                echo '<a href="plantdetails.php?id=' . $row['PlantID'] . '" class="plant-link">';
                                echo '<i class="bi bi-arrow-right-circle"></i>';
                                echo '<span>' . htmlspecialchars($row['Name']) . '</span>';
                                echo '</a>';
                                echo '<a class="btn btn-elegant btn-remove btn-sm" href="userdashboard.php?action=remove&id=' . $row['plantr_id'] . '" onclick="return confirm(\'Remove this plant from your list?\')">';
                                echo '<i class="bi bi-trash me-1"></i>Remove';
                                echo '</a>';
                                echo '</div>';
                            }
                            echo '</div>';
                        } else {
                            echo '<div class="empty-state">';
                            echo '<i class="bi bi-inbox"></i>';
                            echo '<h4>Your Plant List is Empty</h4>';
                            echo '<p>Start adding plants from the available list to get started</p>';
                            echo '</div>';
                        }
                        ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Links Card -->
        <div class="row">
            <div class="col-12">
                <div class="elegant-card quick-links-card">
                    <div class="card-header">
                        <i class="bi bi-lightning-charge"></i>
                        <span>Quick Links</span>
                    </div>
                    <div class="card-body p-0">
                        <div class="list-group list-group-flush">
                            <a href="market.php" class="quick-link-item">
                                <i class="bi bi-plus-circle-fill"></i>
                                <span>Add Items To Market</span>
                            </a>
                            <a href="products.php" class="quick-link-item">
                                <i class="bi bi-cart-fill"></i>
                                <span>Buy Items From Market</span>
                            </a>
                            <a href="test.php" class="quick-link-item">
                                <i class="bi bi-chat-dots-fill"></i>
                                <span>Chat Service</span>
                            </a>
                        </div>
                    </div>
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