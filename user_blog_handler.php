<?php
require_once 'config.php';
require_once 'includes/Database.php';
require_once 'includes/Security.php';
require_once 'includes/Helper.php';

session_start();

// Check if user is logged in
if (!isset($_SESSION['id'])) {
    Helper::redirect('Login1.php', 'Please login to create a blog post.');
}

$user_id = (int)$_SESSION['id'];
$db = Database::getInstance();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_post'])) {
    // Verify CSRF token
    $csrfToken = $_POST['csrf_token'] ?? '';
    if (!Security::verifyCSRFToken($csrfToken)) {
        $_SESSION['blog_error'] = 'Invalid security token. Please try again.';
        header('Location: user_blog_handler.php');
        exit();
    }
    
    // Get and validate input
    $post_type = Security::sanitize($_POST['post_type'] ?? 'article');
    $title = Security::sanitize($_POST['title'] ?? '');
    $content = $_POST['content'] ?? ''; // Don't sanitize HTML content
    $excerpt = Security::sanitize($_POST['excerpt'] ?? '');
    $category = Security::sanitize($_POST['category'] ?? '');
    $tags = Security::sanitize($_POST['tags'] ?? '');
    
    // Validation
    if (empty($title) || empty($content)) {
        $_SESSION['blog_error'] = 'Title and content are required.';
        header('Location: user_blog_handler.php');
        exit();
    }
    
    // Generate slug
    $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $title)));
    $slug = preg_replace('/-+/', '-', $slug); // Remove multiple dashes
    $slug = trim($slug, '-'); // Remove leading/trailing dashes
    
    // Check if slug exists, append number if needed
    $originalSlug = $slug;
    $counter = 1;
    while (true) {
        $existing = $db->getRow("SELECT post_id FROM blog_posts WHERE slug = ?", 's', [$slug]);
        if (!$existing) {
            break;
        }
        $slug = $originalSlug . '-' . $counter;
        $counter++;
    }
    
    // Ensure uploads directory exists
    if (!file_exists(UPLOAD_DIR)) {
        mkdir(UPLOAD_DIR, 0777, true);
    }
    
    // Handle featured image upload
    $featured_image = '';
    if (isset($_FILES['featured_image']) && $_FILES['featured_image']['error'] === UPLOAD_ERR_OK) {
        $validation = Security::validateFileUpload($_FILES['featured_image']);
        if ($validation['success']) {
            $filename = Security::generateSecureFilename($_FILES['featured_image']['name']);
            $target = UPLOAD_DIR . $filename;
            if (move_uploaded_file($_FILES['featured_image']['tmp_name'], $target)) {
                $featured_image = UPLOAD_URL . $filename;
            }
        }
    }
    
    // Handle video file upload (if provided)
    $video_url = '';
    if (isset($_FILES['video_file']) && $_FILES['video_file']['error'] === UPLOAD_ERR_OK) {
        // Check file size (50MB limit for videos)
        if ($_FILES['video_file']['size'] <= 52428800) { // 50MB
            $videoExt = strtolower(pathinfo($_FILES['video_file']['name'], PATHINFO_EXTENSION));
            $allowedVideoTypes = ['mp4', 'avi', 'mov', 'wmv', 'flv', 'webm'];
            
            if (in_array($videoExt, $allowedVideoTypes)) {
                $videoFilename = Security::generateSecureFilename($_FILES['video_file']['name']);
                $videoTarget = UPLOAD_DIR . 'videos/' . $videoFilename;
                
                // Create videos directory if it doesn't exist
                if (!file_exists(UPLOAD_DIR . 'videos/')) {
                    mkdir(UPLOAD_DIR . 'videos/', 0777, true);
                }
                
                if (move_uploaded_file($_FILES['video_file']['tmp_name'], $videoTarget)) {
                    $video_url = UPLOAD_URL . 'videos/' . $videoFilename;
                }
            }
        }
    }
    
    // If video URL is in content (YouTube/Vimeo), extract it
    if ($post_type === 'video' && empty($video_url)) {
        // Check for YouTube URL
        if (preg_match('/(?:youtube\.com\/watch\?v=|youtu\.be\/|youtube\.com\/embed\/)([a-zA-Z0-9_-]+)/', $content, $matches)) {
            $video_url = 'https://www.youtube.com/watch?v=' . $matches[1];
        }
        // Check for Vimeo URL
        elseif (preg_match('/vimeo\.com\/(\d+)/', $content, $matches)) {
            $video_url = 'https://vimeo.com/' . $matches[1];
        }
    }
    
    // Add video URL to content if provided
    if (!empty($video_url) && $post_type === 'video') {
        if (strpos($video_url, 'youtube.com') !== false || strpos($video_url, 'youtu.be') !== false) {
            $video_id = '';
            if (preg_match('/(?:youtube\.com\/watch\?v=|youtu\.be\/|youtube\.com\/embed\/)([a-zA-Z0-9_-]+)/', $video_url, $matches)) {
                $video_id = $matches[1];
            }
            $embed_code = '<div class="video-container mb-3"><iframe width="560" height="315" src="https://www.youtube.com/embed/' . $video_id . '" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe></div>';
            $content = $embed_code . "\n\n" . $content;
        } elseif (strpos($video_url, 'vimeo.com') !== false) {
            if (preg_match('/vimeo\.com\/(\d+)/', $video_url, $matches)) {
                $video_id = $matches[1];
                $embed_code = '<div class="video-container mb-3"><iframe src="https://player.vimeo.com/video/' . $video_id . '" width="560" height="315" frameborder="0" allow="autoplay; fullscreen; picture-in-picture" allowfullscreen></iframe></div>';
                $content = $embed_code . "\n\n" . $content;
            }
        } elseif (!empty($video_url)) {
            // Local video file
            $content = '<div class="video-container mb-3"><video width="560" height="315" controls><source src="' . htmlspecialchars($video_url) . '" type="video/mp4">Your browser does not support the video tag.</video></div>' . "\n\n" . $content;
        }
    }
    
    // Set category based on post type if not provided
    if (empty($category)) {
        $category = ucfirst($post_type);
    }
    
    // Set status to 'pending' for admin approval (or 'draft' if you want users to publish immediately)
    $status = 'pending'; // Change to 'published' if you want immediate publishing
    
    // Check if blog_posts table exists, if not create it
    $conn = $db->getConnection();
    $tableCheck = $conn->query("SHOW TABLES LIKE 'blog_posts'");
    if (!$tableCheck || $tableCheck->num_rows == 0) {
        // Create blog_posts table
        $createTableSql = "CREATE TABLE IF NOT EXISTS `blog_posts` (
            `post_id` INT AUTO_INCREMENT PRIMARY KEY,
            `author_id` INT NOT NULL,
            `title` VARCHAR(255) NOT NULL,
            `slug` VARCHAR(255) UNIQUE NOT NULL,
            `content` TEXT NOT NULL,
            `excerpt` TEXT NULL,
            `featured_image` VARCHAR(255) NULL,
            `category` VARCHAR(100) NULL,
            `tags` VARCHAR(255) NULL,
            `status` VARCHAR(20) DEFAULT 'draft',
            `views` INT DEFAULT 0,
            `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            INDEX `idx_status` (`status`),
            INDEX `idx_author` (`author_id`),
            INDEX `idx_slug` (`slug`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
        
        if (!$conn->query($createTableSql)) {
            error_log("Failed to create blog_posts table: " . $conn->error);
            $_SESSION['blog_error'] = 'Database setup error. Please run database_migration.sql or contact administrator.';
            header('Location: blog.php');
            exit();
        }
    }
    
    // Insert blog post
    $result = $db->execute(
        "INSERT INTO blog_posts (author_id, title, slug, content, excerpt, category, tags, status, featured_image) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)",
        'issssssss',
        [$user_id, $title, $slug, $content, $excerpt, $category, $tags, $status, $featured_image]
    );
    
    if ($result !== false) {
        // Track analytics (ignore if table doesn't exist)
        try {
            $db->execute(
                "INSERT INTO user_analytics (user_id, event_type, event_data) VALUES (?, 'blog_post_created', ?)",
                'is',
                [$user_id, json_encode(['post_type' => $post_type, 'title' => $title])]
            );
        } catch (Exception $e) {
            // Ignore analytics errors
            error_log("Analytics insert failed: " . $e->getMessage());
        }
        
        if ($status === 'pending') {
            $_SESSION['blog_success'] = 'Your post has been submitted and is pending admin approval. Thank you!';
        } else {
            $_SESSION['blog_success'] = 'Your post has been published successfully!';
        }
        header('Location: blog.php');
        exit();
    } else {
        // Get the actual error for logging
        $conn = $db->getConnection();
        $error = $conn->error ?? 'Unknown database error';
        error_log("Blog post insert failed: " . $error);
        error_log("Attempted to insert: title=$title, user_id=$user_id, slug=$slug");
        
        // Provide user-friendly error message
        if (strpos($error, "doesn't exist") !== false) {
            $_SESSION['blog_error'] = 'Database table not found. Please run database_migration.sql to create the blog_posts table.';
        } else {
            $_SESSION['blog_error'] = 'Error creating post. Please try again or contact support.';
        }
        header('Location: blog.php');
        exit();
    }
}

// Display the form for creating a blog post
$csrfToken = Security::generateCSRFToken();
$error = $_SESSION['blog_error'] ?? '';
$success = $_SESSION['blog_success'] ?? '';
unset($_SESSION['blog_error']);
unset($_SESSION['blog_success']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Create Blog Post - The Farmer's Best Friend</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <link href="img/favicon.ico" rel="icon">
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600&family=Roboto:wght@500;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #34AD54 0%, #2d8f47 100%);
        }
        body {
            background: linear-gradient(to bottom, #f8f9fa 0%, #ffffff 100%);
            font-family: 'Open Sans', sans-serif;
        }
        .blog-form-container {
            max-width: 900px;
            margin: 2rem auto;
            background: white;
            border-radius: 15px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.12);
            padding: 2.5rem;
        }
        .form-header {
            text-align: center;
            margin-bottom: 2rem;
            padding-bottom: 1.5rem;
            border-bottom: 2px solid #f0f0f0;
        }
        .form-header h1 {
            color: #263A4F;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }
        .form-header p {
            color: #6c757d;
        }
        .form-label {
            font-weight: 600;
            color: #263A4F;
            margin-bottom: 0.5rem;
        }
        .form-control, .form-select {
            border-radius: 8px;
            border: 2px solid #e9ecef;
            padding: 0.75rem 1rem;
            transition: all 0.3s ease;
        }
        .form-control:focus, .form-select:focus {
            border-color: #34AD54;
            box-shadow: 0 0 0 0.2rem rgba(52, 173, 84, 0.15);
        }
        .btn-submit {
            background: var(--primary-gradient);
            color: white;
            padding: 0.75rem 2.5rem;
            border-radius: 25px;
            font-weight: 600;
            border: none;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(52, 173, 84, 0.3);
        }
        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(52, 173, 84, 0.4);
            color: white;
        }
        .btn-cancel {
            background: #6c757d;
            color: white;
            padding: 0.75rem 2rem;
            border-radius: 25px;
            font-weight: 600;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s ease;
        }
        .btn-cancel:hover {
            background: #5a6268;
            color: white;
        }
        .help-text {
            font-size: 0.85rem;
            color: #6c757d;
            margin-top: 0.25rem;
        }
        #content {
            min-height: 300px;
        }
    </style>
</head>
<body>
    <?php require 'header_enhanced.php'; ?>

    <div class="container mb-5">
        <div class="blog-form-container">
            <div class="form-header">
                <h1><i class="bi bi-pencil-square me-2"></i>Create New Blog Post</h1>
                <p>Share your gardening knowledge and experiences with the community</p>
            </div>

            <?php if ($error): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle me-2"></i><?php echo Security::escape($error); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle me-2"></i><?php echo Security::escape($success); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <form method="POST" action="user_blog_handler.php" enctype="multipart/form-data">
                <input type="hidden" name="csrf_token" value="<?php echo $csrfToken; ?>">

                <div class="row mb-3">
                    <div class="col-md-8">
                        <label for="title" class="form-label">Post Title <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="title" name="title" required 
                               placeholder="Enter a catchy title for your post">
                        <div class="help-text">Make it descriptive and engaging</div>
                    </div>
                    <div class="col-md-4">
                        <label for="post_type" class="form-label">Post Type</label>
                        <select class="form-select" id="post_type" name="post_type">
                            <option value="article">Article</option>
                            <option value="video">Video</option>
                            <option value="tip">Tip</option>
                            <option value="guide">Guide</option>
                        </select>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="category" class="form-label">Category</label>
                        <input type="text" class="form-control" id="category" name="category" 
                               placeholder="e.g., Plant Care, Gardening Tips, Flowers">
                        <div class="help-text">Optional: Helps organize your post</div>
                    </div>
                    <div class="col-md-6">
                        <label for="tags" class="form-label">Tags</label>
                        <input type="text" class="form-control" id="tags" name="tags" 
                               placeholder="e.g., roses, fertilizer, watering">
                        <div class="help-text">Separate tags with commas</div>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="excerpt" class="form-label">Short Excerpt</label>
                    <textarea class="form-control" id="excerpt" name="excerpt" rows="3" 
                              placeholder="A brief summary of your post (optional)"></textarea>
                    <div class="help-text">This will appear in the blog listing</div>
                </div>

                <div class="mb-3">
                    <label for="content" class="form-label">Content <span class="text-danger">*</span></label>
                    <textarea class="form-control" id="content" name="content" rows="15" required 
                              placeholder="Write your blog post content here..."></textarea>
                    <div class="help-text">Write your content in plain text. HTML tags are supported.</div>
                </div>

                <div class="mb-3">
                    <label for="featured_image" class="form-label">Featured Image</label>
                    <input type="file" class="form-control" id="featured_image" name="featured_image" 
                           accept="image/*">
                    <div class="help-text">Recommended size: 1200x630px. Max size: 5MB</div>
                </div>

                <div class="mb-4">
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle me-2"></i>
                        <strong>Note:</strong> Your post will be submitted for admin approval before being published.
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center">
                    <a href="blog.php" class="btn-cancel">
                        <i class="bi bi-arrow-left me-2"></i>Cancel
                    </a>
                    <button type="submit" name="submit_post" class="btn btn-submit">
                        <i class="bi bi-check-circle me-2"></i>Submit for Review
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php

