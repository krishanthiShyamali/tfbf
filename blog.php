<?php
require_once 'config.php';
require_once 'includes/Database.php';
require_once 'includes/Security.php';
require_once 'includes/Helper.php';

session_start();
$db = Database::getInstance();

// Get filter parameters
$category = isset($_GET['category']) ? Security::sanitize($_GET['category']) : '';
$search = isset($_GET['search']) ? Security::sanitize($_GET['search']) : '';
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$perPage = 6;
$offset = ($page - 1) * $perPage;

// Build query
$whereConditions = ["bp.status = 'published'"];
$params = [];
$types = '';

if (!empty($category)) {
    $whereConditions[] = "bp.category = ?";
    $params[] = $category;
    $types .= 's';
}

if (!empty($search)) {
    $whereConditions[] = "(bp.title LIKE ? OR bp.content LIKE ? OR bp.excerpt LIKE ?)";
    $searchTerm = "%$search%";
    $params[] = $searchTerm;
    $params[] = $searchTerm;
    $params[] = $searchTerm;
    $types .= 'sss';
}

$whereClause = implode(' AND ', $whereConditions);

// Get total count
$countQuery = "SELECT COUNT(*) as total 
               FROM blog_posts bp 
               INNER JOIN user u ON u.id = bp.author_id 
               WHERE $whereClause";
$totalResult = $db->getRow($countQuery, $types, $params);
$totalPosts = $totalResult['total'] ?? 0;
$totalPages = ceil($totalPosts / $perPage);

// Get blog posts
$query = "SELECT bp.*, u.name as author_name, u.email as author_email 
          FROM blog_posts bp
          INNER JOIN user u ON u.id = bp.author_id
          WHERE $whereClause
          ORDER BY bp.created_at DESC
          LIMIT ? OFFSET ?";
$params[] = $perPage;
$params[] = $offset;
$types .= 'ii';

$posts = $db->getRows($query, $types, $params);

// Get all categories for filter
$categories = $db->getRows(
    "SELECT DISTINCT category FROM blog_posts WHERE status = 'published' AND category IS NOT NULL AND category != '' ORDER BY category",
    '',
    []
);

// Check if user is logged in
$isLoggedIn = isset($_SESSION['id']);

// Get flash messages
$blogError = $_SESSION['blog_error'] ?? '';
$blogSuccess = $_SESSION['blog_success'] ?? '';
unset($_SESSION['blog_error']);
unset($_SESSION['blog_success']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Blog - The Farmer's Best Friend</title>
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

        .blog-hero {
            background: var(--primary-gradient);
            color: white;
            padding: 4rem 0;
            text-align: center;
            margin-bottom: 3rem;
        }

        .blog-hero h1 {
            font-size: 3rem;
            font-weight: 700;
            margin-bottom: 1rem;
        }

        .blog-hero p {
            font-size: 1.2rem;
            opacity: 0.9;
        }

        .blog-card {
            background: white;
            border-radius: 15px;
            box-shadow: var(--card-shadow);
            border: none;
            overflow: hidden;
            transition: all 0.3s ease;
            height: 100%;
            display: flex;
            flex-direction: column;
            margin-bottom: 2rem;
        }

        .blog-card:hover {
            box-shadow: var(--card-hover-shadow);
            transform: translateY(-8px);
        }

        .blog-card-image {
            width: 100%;
            height: 250px;
            object-fit: cover;
            background: linear-gradient(135deg, #34AD54 0%, #2d8f47 100%);
        }

        .blog-card-body {
            padding: 1.5rem;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }

        .blog-card-category {
            display: inline-block;
            background: rgba(52, 173, 84, 0.1);
            color: #34AD54;
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
            margin-bottom: 1rem;
        }

        .blog-card-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: #263A4F;
            margin-bottom: 1rem;
            line-height: 1.3;
        }

        .blog-card-title a {
            color: inherit;
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .blog-card-title a:hover {
            color: #34AD54;
        }

        .blog-card-excerpt {
            color: #6c757d;
            margin-bottom: 1rem;
            flex-grow: 1;
            line-height: 1.6;
        }

        .blog-card-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 1rem;
            border-top: 1px solid #f0f0f0;
            font-size: 0.9rem;
            color: #6c757d;
        }

        .blog-card-author {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .blog-card-author i {
            color: #34AD54;
        }

        .blog-card-views {
            display: flex;
            align-items: center;
            gap: 0.25rem;
        }

        .blog-card-views i {
            color: #6c757d;
        }

        .filter-section {
            background: white;
            border-radius: 15px;
            box-shadow: var(--card-shadow);
            padding: 1.5rem;
            margin-bottom: 2rem;
        }

        .filter-section h5 {
            color: #263A4F;
            font-weight: 700;
            margin-bottom: 1rem;
        }

        .category-filter {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
            margin-bottom: 1rem;
        }

        .category-btn {
            padding: 0.5rem 1rem;
            border: 2px solid #e9ecef;
            background: white;
            color: #6c757d;
            border-radius: 25px;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
            font-size: 0.9rem;
        }

        .category-btn:hover,
        .category-btn.active {
            background: var(--primary-gradient);
            border-color: #34AD54;
            color: white;
        }

        .search-box {
            position: relative;
        }

        .search-box input {
            border-radius: 25px;
            padding: 0.75rem 1rem 0.75rem 3rem;
            border: 2px solid #e9ecef;
            width: 100%;
            transition: all 0.3s ease;
        }

        .search-box input:focus {
            border-color: #34AD54;
            outline: none;
            box-shadow: 0 0 0 0.2rem rgba(52, 173, 84, 0.15);
        }

        .search-box i {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: #6c757d;
        }

        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
            background: white;
            border-radius: 15px;
            box-shadow: var(--card-shadow);
        }

        .empty-state i {
            font-size: 5rem;
            color: #dee2e6;
            margin-bottom: 1.5rem;
        }

        .empty-state h3 {
            color: #6c757d;
            margin-bottom: 1rem;
            font-weight: 700;
        }

        .empty-state p {
            color: #adb5bd;
            font-size: 1.1rem;
        }

        .pagination {
            justify-content: center;
            margin-top: 3rem;
        }

        .page-link {
            color: #34AD54;
            border-color: #e9ecef;
            padding: 0.75rem 1rem;
        }

        .page-link:hover {
            background-color: #34AD54;
            border-color: #34AD54;
            color: white;
        }

        .page-item.active .page-link {
            background-color: #34AD54;
            border-color: #34AD54;
        }

        .create-post-btn {
            background: var(--primary-gradient);
            color: white;
            padding: 0.75rem 2rem;
            border-radius: 25px;
            text-decoration: none;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(52, 173, 84, 0.3);
        }

        .create-post-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(52, 173, 84, 0.4);
            color: white;
        }
    </style>
</head>
<body>
    <?php require 'header_enhanced.php'; ?>

    <!-- Blog Hero Section -->
    <div class="blog-hero">
        <div class="container">
            <h1><i class="bi bi-journal-text me-2"></i>Our Blog</h1>
            <p>Discover gardening tips, plant care guides, and expert advice</p>
        </div>
    </div>

    <div class="container mb-5">
        <!-- Flash Messages -->
        <?php if ($blogError): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle me-2"></i><?php echo Security::escape($blogError); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if ($blogSuccess): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle me-2"></i><?php echo Security::escape($blogSuccess); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- Filter and Search Section -->
        <div class="filter-section">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <h5><i class="bi bi-funnel me-2"></i>Filter by Category</h5>
                    <div class="category-filter">
                        <a href="blog.php" class="category-btn <?php echo empty($category) ? 'active' : ''; ?>">
                            All Posts
                        </a>
                        <?php foreach ($categories as $cat): ?>
                            <a href="blog.php?category=<?php echo urlencode($cat['category']); ?>" 
                               class="category-btn <?php echo $category === $cat['category'] ? 'active' : ''; ?>">
                                <?php echo Security::escape($cat['category']); ?>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
                <div class="col-lg-4">
                    <form method="GET" action="blog.php" class="search-box">
                        <input type="hidden" name="category" value="<?php echo Security::escape($category); ?>">
                        <i class="bi bi-search"></i>
                        <input type="text" name="search" placeholder="Search posts..." 
                               value="<?php echo Security::escape($search); ?>">
                    </form>
                </div>
            </div>
        </div>

        <!-- Create Post Button (for logged in users) -->
        <?php if ($isLoggedIn): ?>
            <div class="text-end mb-4">
                <a href="user_blog_handler.php" class="create-post-btn">
                    <i class="bi bi-plus-circle"></i> Create New Post
                </a>
            </div>
        <?php endif; ?>

        <!-- Blog Posts Grid -->
        <?php if (!empty($posts)): ?>
            <div class="row">
                <?php foreach ($posts as $post): ?>
                    <div class="col-lg-4 col-md-6 mb-4">
                        <div class="blog-card">
                            <?php if (!empty($post['featured_image'])): ?>
                                <img src="<?php echo Security::escape($post['featured_image']); ?>" 
                                     alt="<?php echo Security::escape($post['title']); ?>" 
                                     class="blog-card-image"
                                     onerror="this.style.display='none'">
                            <?php else: ?>
                                <div class="blog-card-image d-flex align-items-center justify-content-center text-white">
                                    <i class="bi bi-image" style="font-size: 3rem;"></i>
                                </div>
                            <?php endif; ?>
                            <div class="blog-card-body">
                                <?php if (!empty($post['category'])): ?>
                                    <span class="blog-card-category">
                                        <?php echo Security::escape($post['category']); ?>
                                    </span>
                                <?php endif; ?>
                                <h3 class="blog-card-title">
                                    <a href="blog_post.php?slug=<?php echo urlencode($post['slug']); ?>">
                                        <?php echo Security::escape($post['title']); ?>
                                    </a>
                                </h3>
                                <p class="blog-card-excerpt">
                                    <?php 
                                    $excerpt = !empty($post['excerpt']) 
                                        ? $post['excerpt'] 
                                        : substr(strip_tags($post['content']), 0, 150);
                                    echo Security::escape($excerpt);
                                    if (strlen(strip_tags($post['content'])) > 150) echo '...';
                                    ?>
                                </p>
                                <div class="blog-card-meta">
                                    <div class="blog-card-author">
                                        <i class="bi bi-person-circle"></i>
                                        <span><?php echo Security::escape($post['author_name']); ?></span>
                                    </div>
                                    <div class="blog-card-views">
                                        <i class="bi bi-eye"></i>
                                        <span><?php echo number_format($post['views']); ?></span>
                                    </div>
                                </div>
                                <div class="mt-2">
                                    <small class="text-muted">
                                        <i class="bi bi-calendar3 me-1"></i>
                                        <?php echo date('M d, Y', strtotime($post['created_at'])); ?>
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Pagination -->
            <?php if ($totalPages > 1): ?>
                <nav aria-label="Blog pagination">
                    <ul class="pagination">
                        <?php if ($page > 1): ?>
                            <li class="page-item">
                                <a class="page-link" href="blog.php?page=<?php echo $page - 1; ?><?php echo !empty($category) ? '&category=' . urlencode($category) : ''; ?><?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?>">
                                    Previous
                                </a>
                            </li>
                        <?php endif; ?>
                        
                        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                            <?php if ($i == 1 || $i == $totalPages || ($i >= $page - 2 && $i <= $page + 2)): ?>
                                <li class="page-item <?php echo $i == $page ? 'active' : ''; ?>">
                                    <a class="page-link" href="blog.php?page=<?php echo $i; ?><?php echo !empty($category) ? '&category=' . urlencode($category) : ''; ?><?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?>">
                                        <?php echo $i; ?>
                                    </a>
                                </li>
                            <?php elseif ($i == $page - 3 || $i == $page + 3): ?>
                                <li class="page-item disabled">
                                    <span class="page-link">...</span>
                                </li>
                            <?php endif; ?>
                        <?php endfor; ?>
                        
                        <?php if ($page < $totalPages): ?>
                            <li class="page-item">
                                <a class="page-link" href="blog.php?page=<?php echo $page + 1; ?><?php echo !empty($category) ? '&category=' . urlencode($category) : ''; ?><?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?>">
                                    Next
                                </a>
                            </li>
                        <?php endif; ?>
                    </ul>
                </nav>
            <?php endif; ?>
        <?php else: ?>
            <div class="empty-state">
                <i class="bi bi-inbox"></i>
                <h3>No Blog Posts Found</h3>
                <p>
                    <?php if (!empty($search) || !empty($category)): ?>
                        No posts match your search criteria. Try different filters or search terms.
                    <?php else: ?>
                        No blog posts have been published yet. Check back soon!
                    <?php endif; ?>
                </p>
                <?php if ($isLoggedIn): ?>
                    <a href="user_blog_handler.php" class="create-post-btn mt-3">
                        <i class="bi bi-plus-circle"></i> Be the First to Post
                    </a>
                <?php endif; ?>
            </div>
        <?php endif; ?>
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
