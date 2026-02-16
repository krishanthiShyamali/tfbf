<?php
require_once 'config.php';
require_once 'includes/Database.php';
require_once 'includes/Security.php';
require_once 'includes/Helper.php';

session_start();
$db = Database::getInstance();

$slug = isset($_GET['slug']) ? Security::sanitize($_GET['slug']) : '';

if (empty($slug)) {
    Helper::redirect('blog.php', 'Post not found.');
}

// Get post
$post = $db->getRow(
    "SELECT bp.*, u.name as author_name, u.email as author_email 
     FROM blog_posts bp
     INNER JOIN user u ON u.id = bp.author_id
     WHERE bp.slug = ? AND bp.status = 'published'",
    's',
    [$slug]
);

if (!$post) {
    Helper::redirect('blog.php', 'Post not found.');
}

// Increment view count
$db->execute(
    "UPDATE blog_posts SET views = views + 1 WHERE post_id = ?",
    'i',
    [$post['post_id']]
);

// Get related posts
$relatedPosts = $db->getRows(
    "SELECT bp.*, u.name as author_name 
     FROM blog_posts bp
     INNER JOIN user u ON u.id = bp.author_id
     WHERE bp.category = ? AND bp.post_id != ? AND bp.status = 'published'
     ORDER BY bp.created_at DESC
     LIMIT 3",
    'si',
    [$post['category'], $post['post_id']]
);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title><?php echo Security::escape($post['title']); ?> - Blog</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta name="description" content="<?php echo Security::escape($post['excerpt'] ?? Helper::truncate(strip_tags($post['content']), 160)); ?>">
    <link href="img/favicon.ico" rel="icon">
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <link href="css/mobile-enhancements.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body>
    <?php include 'header_enhanced.php'; ?>
    
    <div class="container mb-5 mt-4">
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.html">Home</a></li>
                <li class="breadcrumb-item"><a href="blog.php">Blog</a></li>
                <li class="breadcrumb-item active"><?php echo Security::escape($post['title']); ?></li>
            </ol>
        </nav>
        
        <div class="row">
            <div class="col-lg-8">
                <article class="card">
                    <?php if (!empty($post['featured_image'])): ?>
                        <img src="<?php echo Security::escape($post['featured_image']); ?>" 
                             class="card-img-top" 
                             alt="<?php echo Security::escape($post['title']); ?>"
                             style="max-height: 400px; object-fit: cover;">
                    <?php endif; ?>
                    
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="badge bg-primary"><?php echo Security::escape($post['category'] ?? 'Uncategorized'); ?></span>
                            <small class="text-muted">
                                <i class="bi bi-eye"></i> <?php echo $post['views']; ?> views
                            </small>
                        </div>
                        
                        <h1 class="card-title"><?php echo Security::escape($post['title']); ?></h1>
                        
                        <div class="d-flex align-items-center mb-4 text-muted">
                            <i class="bi bi-person me-2"></i>
                            <span class="me-3"><?php echo Security::escape($post['author_name']); ?></span>
                            <i class="bi bi-calendar me-2"></i>
                            <span><?php echo Helper::formatDate($post['created_at'], 'F j, Y'); ?></span>
                        </div>
                        
                        <div class="blog-content">
                            <?php echo nl2br(Security::escape($post['content'])); ?>
                        </div>
                        
                        <?php if (!empty($post['tags'])): ?>
                            <div class="mt-4">
                                <strong>Tags:</strong>
                                <?php 
                                $tags = explode(',', $post['tags']);
                                foreach ($tags as $tag): 
                                    $tag = trim($tag);
                                    if (!empty($tag)):
                                ?>
                                    <span class="badge bg-secondary me-1"><?php echo Security::escape($tag); ?></span>
                                <?php 
                                    endif;
                                endforeach; 
                                ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </article>
                
                <!-- Related Posts -->
                <?php if (!empty($relatedPosts)): ?>
                    <div class="card mt-4">
                        <div class="card-header">
                            <h5>Related Posts</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <?php foreach ($relatedPosts as $related): ?>
                                    <div class="col-md-4 mb-3">
                                        <a href="blog_post.php?slug=<?php echo urlencode($related['slug']); ?>" 
                                           class="text-decoration-none">
                                            <?php if (!empty($related['featured_image'])): ?>
                                                <img src="<?php echo Security::escape($related['featured_image']); ?>" 
                                                     class="img-fluid rounded mb-2" 
                                                     alt="<?php echo Security::escape($related['title']); ?>"
                                                     style="height: 150px; object-fit: cover; width: 100%;">
                                            <?php endif; ?>
                                            <h6><?php echo Security::escape($related['title']); ?></h6>
                                        </a>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
            
            <!-- Sidebar -->
            <div class="col-lg-4">
                <div class="card">
                    <div class="card-header">
                        <h5>Share This Post</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-flex gap-2">
                            <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo urlencode('http://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']); ?>" 
                               target="_blank" class="btn btn-primary btn-sm">
                                <i class="bi bi-facebook"></i> Facebook
                            </a>
                            <a href="https://twitter.com/intent/tweet?url=<?php echo urlencode('http://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']); ?>&text=<?php echo urlencode($post['title']); ?>" 
                               target="_blank" class="btn btn-info btn-sm">
                                <i class="bi bi-twitter"></i> Twitter
                            </a>
                        </div>
                    </div>
                </div>
                
                <div class="card mt-3">
                    <div class="card-header">
                        <h5>About the Author</h5>
                    </div>
                    <div class="card-body">
                        <p><strong><?php echo Security::escape($post['author_name']); ?></strong></p>
                        <p class="text-muted small">Expert in ornamental flower cultivation and care.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>



require_once 'config.php';
require_once 'includes/Database.php';
require_once 'includes/Security.php';
require_once 'includes/Helper.php';

session_start();
$db = Database::getInstance();

$slug = isset($_GET['slug']) ? Security::sanitize($_GET['slug']) : '';

if (empty($slug)) {
    Helper::redirect('blog.php', 'Post not found.');
}

// Get post
$post = $db->getRow(
    "SELECT bp.*, u.name as author_name, u.email as author_email 
     FROM blog_posts bp
     INNER JOIN user u ON u.id = bp.author_id
     WHERE bp.slug = ? AND bp.status = 'published'",
    's',
    [$slug]
);

if (!$post) {
    Helper::redirect('blog.php', 'Post not found.');
}

// Increment view count
$db->execute(
    "UPDATE blog_posts SET views = views + 1 WHERE post_id = ?",
    'i',
    [$post['post_id']]
);

// Get related posts
$relatedPosts = $db->getRows(
    "SELECT bp.*, u.name as author_name 
     FROM blog_posts bp
     INNER JOIN user u ON u.id = bp.author_id
     WHERE bp.category = ? AND bp.post_id != ? AND bp.status = 'published'
     ORDER BY bp.created_at DESC
     LIMIT 3",
    'si',
    [$post['category'], $post['post_id']]
);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title><?php echo Security::escape($post['title']); ?> - Blog</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta name="description" content="<?php echo Security::escape($post['excerpt'] ?? Helper::truncate(strip_tags($post['content']), 160)); ?>">
    <link href="img/favicon.ico" rel="icon">
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <link href="css/mobile-enhancements.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body>
    <?php include 'header_enhanced.php'; ?>
    
    <div class="container mb-5 mt-4">
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.html">Home</a></li>
                <li class="breadcrumb-item"><a href="blog.php">Blog</a></li>
                <li class="breadcrumb-item active"><?php echo Security::escape($post['title']); ?></li>
            </ol>
        </nav>
        
        <div class="row">
            <div class="col-lg-8">
                <article class="card">
                    <?php if (!empty($post['featured_image'])): ?>
                        <img src="<?php echo Security::escape($post['featured_image']); ?>" 
                             class="card-img-top" 
                             alt="<?php echo Security::escape($post['title']); ?>"
                             style="max-height: 400px; object-fit: cover;">
                    <?php endif; ?>
                    
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="badge bg-primary"><?php echo Security::escape($post['category'] ?? 'Uncategorized'); ?></span>
                            <small class="text-muted">
                                <i class="bi bi-eye"></i> <?php echo $post['views']; ?> views
                            </small>
                        </div>
                        
                        <h1 class="card-title"><?php echo Security::escape($post['title']); ?></h1>
                        
                        <div class="d-flex align-items-center mb-4 text-muted">
                            <i class="bi bi-person me-2"></i>
                            <span class="me-3"><?php echo Security::escape($post['author_name']); ?></span>
                            <i class="bi bi-calendar me-2"></i>
                            <span><?php echo Helper::formatDate($post['created_at'], 'F j, Y'); ?></span>
                        </div>
                        
                        <div class="blog-content">
                            <?php echo nl2br(Security::escape($post['content'])); ?>
                        </div>
                        
                        <?php if (!empty($post['tags'])): ?>
                            <div class="mt-4">
                                <strong>Tags:</strong>
                                <?php 
                                $tags = explode(',', $post['tags']);
                                foreach ($tags as $tag): 
                                    $tag = trim($tag);
                                    if (!empty($tag)):
                                ?>
                                    <span class="badge bg-secondary me-1"><?php echo Security::escape($tag); ?></span>
                                <?php 
                                    endif;
                                endforeach; 
                                ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </article>
                
                <!-- Related Posts -->
                <?php if (!empty($relatedPosts)): ?>
                    <div class="card mt-4">
                        <div class="card-header">
                            <h5>Related Posts</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <?php foreach ($relatedPosts as $related): ?>
                                    <div class="col-md-4 mb-3">
                                        <a href="blog_post.php?slug=<?php echo urlencode($related['slug']); ?>" 
                                           class="text-decoration-none">
                                            <?php if (!empty($related['featured_image'])): ?>
                                                <img src="<?php echo Security::escape($related['featured_image']); ?>" 
                                                     class="img-fluid rounded mb-2" 
                                                     alt="<?php echo Security::escape($related['title']); ?>"
                                                     style="height: 150px; object-fit: cover; width: 100%;">
                                            <?php endif; ?>
                                            <h6><?php echo Security::escape($related['title']); ?></h6>
                                        </a>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
            
            <!-- Sidebar -->
            <div class="col-lg-4">
                <div class="card">
                    <div class="card-header">
                        <h5>Share This Post</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-flex gap-2">
                            <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo urlencode('http://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']); ?>" 
                               target="_blank" class="btn btn-primary btn-sm">
                                <i class="bi bi-facebook"></i> Facebook
                            </a>
                            <a href="https://twitter.com/intent/tweet?url=<?php echo urlencode('http://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']); ?>&text=<?php echo urlencode($post['title']); ?>" 
                               target="_blank" class="btn btn-info btn-sm">
                                <i class="bi bi-twitter"></i> Twitter
                            </a>
                        </div>
                    </div>
                </div>
                
                <div class="card mt-3">
                    <div class="card-header">
                        <h5>About the Author</h5>
                    </div>
                    <div class="card-body">
                        <p><strong><?php echo Security::escape($post['author_name']); ?></strong></p>
                        <p class="text-muted small">Expert in ornamental flower cultivation and care.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>



