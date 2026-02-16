<?php
session_start();

if (!isset($_SESSION['userID'])) {
    header("Location: Adminlogin.php");
    exit();
}

require 'connection.php';

// Get statistics
$userCountSql = "SELECT COUNT(*) as count FROM user";
$userCountResult = $conn->query($userCountSql);
$userCount = $userCountResult->fetch_assoc()['count'];

$plantCountSql = "SELECT COUNT(*) as count FROM plant";
$plantCountResult = $conn->query($plantCountSql);
$plantCount = $plantCountResult->fetch_assoc()['count'];

$marketItemCountSql = "SELECT COUNT(*) as count FROM market";
$marketItemCountResult = $conn->query($marketItemCountSql);
$marketItemCount = $marketItemCountResult->fetch_assoc()['count'];

// Get admin name
$adminName = isset($_SESSION['userName']) ? $_SESSION['userName'] : 'Admin';

// Get recent users (last 5)
$recentUsersSql = "SELECT id, name, email, city FROM user ORDER BY id DESC LIMIT 5";
$recentUsersResult = $conn->query($recentUsersSql);

// Get all available plants
$recentPlantsSql = "SELECT PlantID, Name, Description FROM plant ORDER BY PlantID DESC";
$recentPlantsResult = $conn->query($recentPlantsSql);

// Get recent market items (last 5)
$recentMarketSql = "SELECT item_code, item_name, price, quantity FROM market ORDER BY item_code DESC LIMIT 5";
$recentMarketResult = $conn->query($recentMarketSql);

// Get pending blog posts for approval
$pendingBlogsCount = 0;
$pendingBlogsResult = null;
try {
    $pendingBlogsSql = "SELECT bp.post_id, bp.title, bp.created_at, u.name as author_name, bp.category 
                        FROM blog_posts bp 
                        INNER JOIN user u ON u.id = bp.author_id 
                        WHERE bp.status = 'pending' 
                        ORDER BY bp.created_at DESC";
    $pendingBlogsResult = $conn->query($pendingBlogsSql);
    $pendingBlogsCount = $pendingBlogsResult ? $pendingBlogsResult->num_rows : 0;
} catch (Exception $e) {
    // Table doesn't exist yet, set defaults
    $pendingBlogsCount = 0;
    $pendingBlogsResult = null;
    error_log("Blog posts table query failed: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>TFBF - Admin Dashboard</title>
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
        .dashboard-card {
            transition: transform 0.3s, box-shadow 0.3s;
            border: none;
            border-radius: 10px;
        }
        .dashboard-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }
        .stat-icon {
            font-size: 3rem;
            opacity: 0.8;
        }
        .stat-number {
            font-size: 2.5rem;
            font-weight: bold;
        }
        .recent-item {
            border-left: 3px solid #007bff;
            padding-left: 15px;
            margin-bottom: 10px;
        }
        .action-btn {
            margin: 5px;
        }
    </style>
</head>

<body>
    <!-- Header -->
    <div class="container-fluid px-5 d-none d-lg-block bg-light">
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
                    <span class="me-3">Welcome, <strong><?php echo htmlspecialchars($adminName); ?></strong></span>
                    <a class="btn btn-primary btn-square rounded-circle me-2" href="settingsadmin.php" title="Settings">
                        <i class="bi bi-gear"></i>
                    </a>
                    <a class="btn btn-danger btn-square rounded-circle me-2" href="logoutadmin.php" title="Logout">
                        <i class="bi bi-box-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg bg-primary navbar-dark shadow-sm py-3 py-lg-0 px-3 px-lg-5">
        <a href="index.html" class="navbar-brand d-flex d-lg-none">
            <h1 class="m-0 display-4 text-secondary"><span class="text-white">The Farmer's </span>Best Friend</h1>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarCollapse">
            <div class="navbar-nav mx-auto py-0">
                <h1 class="m-0 display-6 text-secondary"><span class="text-white">Admin Dashboard</span></h1>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container-fluid mt-4">
        <!-- Statistics Cards -->
        <div class="row mb-4">
            <div class="col-md-4 mb-3">
                <div class="card dashboard-card border-primary h-100">
                    <div class="card-body text-center">
                        <i class="bi bi-people stat-icon text-primary"></i>
                        <h5 class="card-title mt-3">Total Users</h5>
                        <p class="stat-number text-primary mb-0"><?php echo $userCount; ?></p>
                        <small class="text-muted">Registered users</small>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-3">
                <div class="card dashboard-card border-success h-100">
                    <div class="card-body text-center">
                        <i class="bi bi-flower1 stat-icon text-success"></i>
                        <h5 class="card-title mt-3">Total Plants</h5>
                        <p class="stat-number text-success mb-0"><?php echo $plantCount; ?></p>
                        <small class="text-muted">Plants in system</small>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-3">
                <div class="card dashboard-card border-info h-100">
                    <div class="card-body text-center">
                        <i class="bi bi-basket stat-icon text-info"></i>
                        <h5 class="card-title mt-3">Market Items</h5>
                        <p class="stat-number text-info mb-0"><?php echo $marketItemCount; ?></p>
                        <small class="text-muted">Items for sale</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pending Blog Posts Alert -->
        <?php if ($pendingBlogsCount > 0): ?>
        <div class="row mb-4">
            <div class="col-12">
                <div class="alert alert-warning alert-dismissible fade show" role="alert">
                    <h5 class="alert-heading">
                        <i class="bi bi-exclamation-triangle-fill"></i> 
                        <?php echo $pendingBlogsCount; ?> Blog Post<?php echo $pendingBlogsCount > 1 ? 's' : ''; ?> Pending Approval
                    </h5>
                    <p class="mb-2">You have <?php echo $pendingBlogsCount; ?> user-submitted blog post<?php echo $pendingBlogsCount > 1 ? 's' : ''; ?> waiting for your review.</p>
                    <a href="admin_blog.php?filter=pending" class="btn btn-warning btn-sm">
                        <i class="bi bi-eye"></i> Review Pending Posts
                    </a>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <!-- Quick Actions -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="bi bi-lightning-charge"></i> Quick Actions</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-3 mb-2">
                                <a href="Addplant.php" class="btn btn-primary w-100 action-btn">
                                    <i class="bi bi-plus-circle"></i> Add New Plant
                                </a>
                            </div>
                            <div class="col-md-3 mb-2">
                                <a href="editdelete.php" class="btn btn-warning w-100 action-btn">
                                    <i class="bi bi-pencil-square"></i> Edit/Delete Plants
                                </a>
                            </div>
                            <div class="col-md-3 mb-2">
                                <a href="index.html" class="btn btn-success w-100 action-btn">
                                    <i class="bi bi-house"></i> View Website
                                </a>
                            </div>
                            <div class="col-md-3 mb-2">
                                <a href="admin_blog.php" class="btn btn-info w-100 action-btn">
                                    <i class="bi bi-journal-text"></i> Blog Management
                                    <?php if ($pendingBlogsCount > 0): ?>
                                        <span class="badge bg-danger ms-1"><?php echo $pendingBlogsCount; ?></span>
                                    <?php endif; ?>
                                </a>
                            </div>
                            <div class="col-md-3 mb-2">
                                <a href="settingsadmin.php" class="btn btn-secondary w-100 action-btn">
                                    <i class="bi bi-gear"></i> Settings
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pending Blog Posts Section -->
        <?php if ($pendingBlogsCount > 0): ?>
        <div class="row mb-4">
            <div class="col-12">
                <div class="card border-warning">
                    <div class="card-header bg-warning text-dark">
                        <h5 class="mb-0">
                            <i class="bi bi-clock-history"></i> Pending Blog Posts
                            <span class="badge bg-danger ms-2"><?php echo $pendingBlogsCount; ?></span>
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Title</th>
                                        <th>Author</th>
                                        <th>Category</th>
                                        <th>Submitted</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    if ($pendingBlogsResult && $pendingBlogsResult->num_rows > 0):
                                        while($blog = $pendingBlogsResult->fetch_assoc()): 
                                    ?>
                                    <tr>
                                        <td>
                                            <strong><?php echo htmlspecialchars($blog['title']); ?></strong>
                                        </td>
                                        <td><?php echo htmlspecialchars($blog['author_name']); ?></td>
                                        <td>
                                            <span class="badge bg-secondary">
                                                <?php echo htmlspecialchars($blog['category'] ?? 'Uncategorized'); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <small class="text-muted">
                                                <?php echo date('M j, Y', strtotime($blog['created_at'])); ?>
                                            </small>
                                        </td>
                                        <td>
                                            <a href="admin_blog.php?view=1&id=<?php echo $blog['post_id']; ?>" 
                                               class="btn btn-sm btn-info" title="View">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                            <a href="blog_approve.php?approve=1&id=<?php echo $blog['post_id']; ?>" 
                                               class="btn btn-sm btn-success" 
                                               onclick="return confirm('Approve this blog post?')" 
                                               title="Approve">
                                                <i class="bi bi-check-circle"></i>
                                            </a>
                                            <a href="blog_approve.php?reject=1&id=<?php echo $blog['post_id']; ?>" 
                                               class="btn btn-sm btn-danger" 
                                               onclick="return confirm('Reject this blog post?')" 
                                               title="Reject">
                                                <i class="bi bi-x-circle"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    <?php 
                                        endwhile;
                                    endif; 
                                    ?>
                                </tbody>
                            </table>
                        </div>
                        <div class="mt-3">
                            <a href="admin_blog.php?filter=pending" class="btn btn-warning">
                                <i class="bi bi-arrow-right"></i> View All Pending Posts
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <!-- Recent Data Tables -->
        <div class="row">
            <!-- Recent Users -->
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="bi bi-people"></i> Recent Users</h5>
                    </div>
                    <div class="card-body">
                        <?php if ($recentUsersResult->num_rows > 0): ?>
                            <div class="table-responsive" style="max-height: 300px; overflow-y: auto;">
                                <table class="table table-sm">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Name</th>
                                            <th>City</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php while($user = $recentUsersResult->fetch_assoc()): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($user['id']); ?></td>
                                            <td><?php echo htmlspecialchars($user['name']); ?></td>
                                            <td><?php echo htmlspecialchars($user['city']); ?></td>
                                        </tr>
                                        <?php endwhile; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <p class="text-muted">No users found.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Available Plants -->
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0">
                            <i class="bi bi-flower1"></i> Available Plants
                            <span class="badge bg-light text-success ms-2"><?php echo $plantCount; ?></span>
                        </h5>
                    </div>
                    <div class="card-body">
                        <?php 
                        $plantsCount = $recentPlantsResult->num_rows;
                        if ($plantsCount > 0): 
                        ?>
                            <div class="table-responsive" style="max-height: 400px; overflow-y: auto;">
                                <table class="table table-sm table-hover">
                                    <thead class="table-light sticky-top">
                                        <tr>
                                            <th>ID</th>
                                            <th>Name</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php 
                                        while($plant = $recentPlantsResult->fetch_assoc()): 
                                            // Handle both PlantID and plantid column names
                                            $plantId = isset($plant['PlantID']) ? $plant['PlantID'] : (isset($plant['plantid']) ? $plant['plantid'] : 'N/A');
                                            $plantName = isset($plant['Name']) ? $plant['Name'] : (isset($plant['name']) ? $plant['name'] : '');
                                        ?>
                                        <tr>
                                            <td><strong style="color: #34AD54;"><?php echo htmlspecialchars($plantId); ?></strong></td>
                                            <td><?php echo htmlspecialchars($plantName); ?></td>
                                        </tr>
                                        <?php endwhile; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <p class="text-muted">No plants found.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Recent Market Items -->
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <div class="card-header bg-info text-white">
                        <h5 class="mb-0"><i class="bi bi-basket"></i> Recent Market Items</h5>
                    </div>
                    <div class="card-body">
                        <?php if ($recentMarketResult->num_rows > 0): ?>
                            <div class="table-responsive" style="max-height: 300px; overflow-y: auto;">
                                <table class="table table-sm">
                                    <thead>
                                        <tr>
                                            <th>Code</th>
                                            <th>Item</th>
                                            <th>Price</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php while($item = $recentMarketResult->fetch_assoc()): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($item['item_code']); ?></td>
                                            <td><?php echo htmlspecialchars($item['item_name']); ?></td>
                                            <td>Rs. <?php echo htmlspecialchars($item['price']); ?></td>
                                        </tr>
                                        <?php endwhile; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <p class="text-muted">No market items found.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Management Sections -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-secondary text-white">
                        <h5 class="mb-0"><i class="bi bi-tools"></i> Management Tools</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <h6><i class="bi bi-flower1 text-success"></i> Plant Management</h6>
                                <ul class="list-group">
                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                        <span><i class="bi bi-plus-circle"></i> Add New Plant</span>
                                        <a href="Addplant.php" class="btn btn-sm btn-primary">Go</a>
                                    </li>
                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                        <span><i class="bi bi-pencil-square"></i> Edit/Delete Plants</span>
                                        <a href="editdelete.php" class="btn btn-sm btn-warning">Go</a>
                                    </li>
                                </ul>
                            </div>
                            <div class="col-md-6 mb-3">
                                <h6><i class="bi bi-people text-primary"></i> User Management</h6>
                                <ul class="list-group">
                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                        <span><i class="bi bi-eye"></i> View All Users</span>
                                        <span class="badge bg-primary rounded-pill"><?php echo $userCount; ?> users</span>
                                    </li>
                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                        <span><i class="bi bi-basket text-info"></i> Market Items</span>
                                        <span class="badge bg-info rounded-pill"><?php echo $marketItemCount; ?> items</span>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <div class="container-fluid bg-dark text-white py-3 mt-5">
        <div class="container text-center">
            <p class="mb-0">&copy; <a class="text-secondary fw-bold" href="#">OFGMS</a>. All Rights Reserved. 
            Admin Dashboard - Logged in as: <strong><?php echo htmlspecialchars($adminName); ?></strong></p>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="lib/easing/easing.min.js"></script>
    <script src="lib/waypoints/waypoints.min.js"></script>
    <script src="lib/counterup/counterup.min.js"></script>
    <script src="lib/owlcarousel/owl.carousel.min.js"></script>
    <script src="js/main.js"></script>
</body>
</html>

<?php
$conn->close();
?>
