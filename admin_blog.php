<?php
require_once 'config.php';
require_once 'includes/Database.php';
require_once 'includes/Security.php';
require_once 'includes/Helper.php';

session_start();
Security::requireAdmin('Adminlogin.php');

$db = Database::getInstance();
$admin_id = (int)$_SESSION['userID'];

// Create/Update post
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_post'])) {
    $csrfToken = $_POST['csrf_token'] ?? '';
    if (!Security::verifyCSRFToken($csrfToken)) {
        Helper::redirect('admin_blog.php', 'Invalid security token.');
    }
    
    $post_id = isset($_POST['post_id']) ? (int)$_POST['post_id'] : 0;
    $title = Security::sanitize($_POST['title'] ?? '');
    $content = $_POST['content'] ?? ''; // Don't sanitize HTML content
    $excerpt = Security::sanitize($_POST['excerpt'] ?? '');
    $category = Security::sanitize($_POST['category'] ?? '');
    $tags = Security::sanitize($_POST['tags'] ?? '');
    $status = Security::sanitize($_POST['status'] ?? 'draft');
    
    // Generate slug
    $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $title)));
    
    // Handle image upload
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
    
    if ($post_id > 0) {
        // Update existing
        if (!empty($featured_image)) {
            $db->execute(
                "UPDATE blog_posts SET title = ?, slug = ?, content = ?, excerpt = ?, category = ?, tags = ?, status = ?, featured_image = ? WHERE post_id = ?",
                'ssssssssi',
                [$title, $slug, $content, $excerpt, $category, $tags, $status, $featured_image, $post_id]
            );
        } else {
            $db->execute(
                "UPDATE blog_posts SET title = ?, slug = ?, content = ?, excerpt = ?, category = ?, tags = ?, status = ? WHERE post_id = ?",
                'sssssssi',
                [$title, $slug, $content, $excerpt, $category, $tags, $status, $post_id]
            );
        }
        Helper::redirect('admin_blog.php', 'Post updated successfully!');
    } else {
        // Create new
        $db->execute(
            "INSERT INTO blog_posts (author_id, title, slug, content, excerpt, category, tags, status, featured_image) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)",
            'issssssss',
            [$admin_id, $title, $slug, $content, $excerpt, $category, $tags, $status, $featured_image]
        );
        Helper::redirect('admin_blog.php', 'Post created successfully!');
    }
}

// Delete post
if (isset($_GET['delete']) && isset($_GET['id'])) {
    $post_id = (int)$_GET['id'];
    $db->execute("DELETE FROM blog_posts WHERE post_id = ?", 'i', [$post_id]);
    Helper::redirect('admin_blog.php', 'Post deleted.');
}

// Handle approve/reject actions (moved to blog_approve.php for better organization)

// Get filter
$filter = isset($_GET['filter']) ? Security::sanitize($_GET['filter']) : 'all';

// Build query based on filter
$whereClause = "";
$params = [];
$types = '';

if ($filter === 'pending') {
    $whereClause = "WHERE bp.status = 'pending'";
} elseif ($filter === 'published') {
    $whereClause = "WHERE bp.status = 'published'";
} elseif ($filter === 'rejected') {
    $whereClause = "WHERE bp.status = 'rejected'";
} elseif ($filter === 'draft') {
    $whereClause = "WHERE bp.status = 'draft'";
}

// Check if blog_posts table exists
$conn = $db->getConnection();
$tableCheck = $conn->query("SHOW TABLES LIKE 'blog_posts'");
$posts = [];

if ($tableCheck && $tableCheck->num_rows > 0) {
    // Get posts
    $posts = $db->getRows(
        "SELECT bp.*, u.name as author_name 
         FROM blog_posts bp
         INNER JOIN user u ON u.id = bp.author_id
         $whereClause
         ORDER BY bp.created_at DESC"
    );
}

// Get counts for filter badges
$pendingCount = 0;
$publishedCount = 0;
$rejectedCount = 0;
$draftCount = 0;

if ($tableCheck && $tableCheck->num_rows > 0) {
    $pendingCount = $db->getRow("SELECT COUNT(*) as count FROM blog_posts WHERE status = 'pending'")['count'] ?? 0;
    $publishedCount = $db->getRow("SELECT COUNT(*) as count FROM blog_posts WHERE status = 'published'")['count'] ?? 0;
    $rejectedCount = $db->getRow("SELECT COUNT(*) as count FROM blog_posts WHERE status = 'rejected'")['count'] ?? 0;
    $draftCount = $db->getRow("SELECT COUNT(*) as count FROM blog_posts WHERE status = 'draft'")['count'] ?? 0;
}

// Get post for viewing
$viewPost = null;
if (isset($_GET['view']) && isset($_GET['id'])) {
    $post_id = (int)$_GET['id'];
    $viewPost = $db->getRow(
        "SELECT bp.*, u.name as author_name, u.email as author_email 
         FROM blog_posts bp 
         INNER JOIN user u ON u.id = bp.author_id 
         WHERE bp.post_id = ?",
        'i',
        [$post_id]
    );
}

// Get post for editing
$editPost = null;
if (isset($_GET['edit']) && isset($_GET['id'])) {
    $post_id = (int)$_GET['id'];
    $editPost = $db->getRow("SELECT * FROM blog_posts WHERE post_id = ?", 'i', [$post_id]);
}

$csrfToken = Security::generateCSRFToken();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Blog Management - Admin</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body>
    <div class="container mb-5 mt-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="mb-0">Blog Management</h2>
            <a href="admindashboard.php" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Back to Dashboard
            </a>
        </div>
        <?php Helper::displayFlashMessage(); ?>
        
        <!-- Filter Buttons -->
        <div class="card mb-4">
            <div class="card-body">
                <div class="btn-group" role="group">
                    <a href="admin_blog.php?filter=all" 
                       class="btn <?php echo $filter === 'all' ? 'btn-primary' : 'btn-outline-primary'; ?>">
                        All Posts
                    </a>
                    <a href="admin_blog.php?filter=pending" 
                       class="btn <?php echo $filter === 'pending' ? 'btn-warning' : 'btn-outline-warning'; ?>">
                        Pending
                        <?php if ($pendingCount > 0): ?>
                            <span class="badge bg-danger ms-1"><?php echo $pendingCount; ?></span>
                        <?php endif; ?>
                    </a>
                    <a href="admin_blog.php?filter=published" 
                       class="btn <?php echo $filter === 'published' ? 'btn-success' : 'btn-outline-success'; ?>">
                        Published
                        <span class="badge bg-light text-dark ms-1"><?php echo $publishedCount; ?></span>
                    </a>
                    <a href="admin_blog.php?filter=rejected" 
                       class="btn <?php echo $filter === 'rejected' ? 'btn-danger' : 'btn-outline-danger'; ?>">
                        Rejected
                        <?php if ($rejectedCount > 0): ?>
                            <span class="badge bg-dark ms-1"><?php echo $rejectedCount; ?></span>
                        <?php endif; ?>
                    </a>
                    <a href="admin_blog.php?filter=draft" 
                       class="btn <?php echo $filter === 'draft' ? 'btn-secondary' : 'btn-outline-secondary'; ?>">
                        Draft
                        <?php if ($draftCount > 0): ?>
                            <span class="badge bg-dark ms-1"><?php echo $draftCount; ?></span>
                        <?php endif; ?>
                    </a>
                </div>
            </div>
        </div>
        
        <div class="row">
            <div class="col-lg-8">
                <?php if ($viewPost): ?>
                    <!-- View Post for Approval -->
                    <div class="card mb-4">
                        <div class="card-header bg-warning text-dark">
                            <h5 class="mb-0">
                                <i class="bi bi-eye"></i> Review Post for Approval
                                <a href="admin_blog.php?filter=pending" class="btn btn-sm btn-outline-dark float-end">
                                    <i class="bi bi-arrow-left"></i> Back
                                </a>
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <h3><?php echo Security::escape($viewPost['title']); ?></h3>
                                <div class="d-flex gap-3 mb-3">
                                    <span class="badge bg-secondary"><?php echo Security::escape($viewPost['category'] ?? 'Uncategorized'); ?></span>
                                    <span class="badge bg-warning"><?php echo ucfirst($viewPost['status']); ?></span>
                                    <small class="text-muted">
                                        <i class="bi bi-person"></i> <?php echo Security::escape($viewPost['author_name']); ?>
                                    </small>
                                    <small class="text-muted">
                                        <i class="bi bi-calendar"></i> <?php echo Helper::formatDate($viewPost['created_at'], 'F j, Y'); ?>
                                    </small>
                                </div>
                            </div>
                            
                            <?php if (!empty($viewPost['featured_image'])): ?>
                                <img src="<?php echo Security::escape($viewPost['featured_image']); ?>" 
                                     class="img-fluid rounded mb-3" 
                                     alt="<?php echo Security::escape($viewPost['title']); ?>"
                                     style="max-height: 400px; object-fit: cover; width: 100%;">
                            <?php endif; ?>
                            
                            <?php if (!empty($viewPost['excerpt'])): ?>
                                <div class="alert alert-light">
                                    <strong>Excerpt:</strong> <?php echo Security::escape($viewPost['excerpt']); ?>
                                </div>
                            <?php endif; ?>
                            
                            <div class="content-preview" style="border: 1px solid #dee2e6; border-radius: 8px; padding: 1.5rem; background: #f8f9fa;">
                                <?php echo $viewPost['content']; ?>
                            </div>
                            
                            <?php if (!empty($viewPost['tags'])): ?>
                                <div class="mt-3">
                                    <strong>Tags:</strong>
                                    <?php 
                                    $tags = explode(',', $viewPost['tags']);
                                    foreach ($tags as $tag): 
                                    ?>
                                        <span class="badge bg-info"><?php echo trim(htmlspecialchars($tag)); ?></span>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                            
                            <div class="mt-4 d-flex gap-2">
                                <a href="blog_approve.php?approve=1&id=<?php echo $viewPost['post_id']; ?>" 
                                   class="btn btn-success btn-lg"
                                   onclick="return confirm('Approve and publish this post?')">
                                    <i class="bi bi-check-circle"></i> Approve & Publish
                                </a>
                                <a href="blog_approve.php?reject=1&id=<?php echo $viewPost['post_id']; ?>" 
                                   class="btn btn-danger btn-lg"
                                   onclick="return confirm('Reject this post?')">
                                    <i class="bi bi-x-circle"></i> Reject
                                </a>
                                <a href="admin_blog.php?edit=1&id=<?php echo $viewPost['post_id']; ?>" 
                                   class="btn btn-primary btn-lg">
                                    <i class="bi bi-pencil"></i> Edit
                                </a>
                            </div>
                        </div>
                    </div>
                <?php else: ?>
                    <!-- Create/Edit Post Form -->
                    <div class="card">
                        <div class="card-header">
                            <h5><?php echo $editPost ? 'Edit Post' : 'Create New Post'; ?></h5>
                        </div>
                    <div class="card-body">
                        <form method="POST" enctype="multipart/form-data">
                            <input type="hidden" name="csrf_token" value="<?php echo $csrfToken; ?>">
                            <?php if ($editPost): ?>
                                <input type="hidden" name="post_id" value="<?php echo $editPost['post_id']; ?>">
                            <?php endif; ?>
                            
                            <div class="mb-3">
                                <label class="form-label">Title *</label>
                                <input type="text" class="form-control" name="title" 
                                       value="<?php echo $editPost ? Security::escape($editPost['title']) : ''; ?>" required>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Content *</label>
                                <textarea class="form-control" name="content" rows="15" required><?php echo $editPost ? Security::escape($editPost['content']) : ''; ?></textarea>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Excerpt</label>
                                <textarea class="form-control" name="excerpt" rows="3"><?php echo $editPost ? Security::escape($editPost['excerpt'] ?? '') : ''; ?></textarea>
                            </div>
                            
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label">Category</label>
                                    <input type="text" class="form-control" name="category" 
                                           value="<?php echo $editPost ? Security::escape($editPost['category'] ?? '') : ''; ?>">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Status</label>
                                    <select class="form-select" name="status">
                                        <option value="draft" <?php echo ($editPost && $editPost['status'] === 'draft') ? 'selected' : ''; ?>>Draft</option>
                                        <option value="published" <?php echo ($editPost && $editPost['status'] === 'published') ? 'selected' : ''; ?>>Published</option>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Tags (comma-separated)</label>
                                <input type="text" class="form-control" name="tags" 
                                       value="<?php echo $editPost ? Security::escape($editPost['tags'] ?? '') : ''; ?>">
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Featured Image</label>
                                <input type="file" class="form-control" name="featured_image" accept="image/*">
                                <?php if ($editPost && !empty($editPost['featured_image'])): ?>
                                    <small class="text-muted">Current: <?php echo Security::escape($editPost['featured_image']); ?></small>
                                <?php endif; ?>
                            </div>
                            
                            <button type="submit" name="save_post" class="btn btn-primary">
                                <?php echo $editPost ? 'Update Post' : 'Create Post'; ?>
                            </button>
                            <a href="admin_blog.php" class="btn btn-secondary">Cancel</a>
                        </form>
                    </div>
                </div>
                <?php endif; ?>
            </div>
            
            <div class="col-lg-4">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">
                            <?php 
                            if ($filter === 'pending') echo 'Pending Posts';
                            elseif ($filter === 'published') echo 'Published Posts';
                            elseif ($filter === 'rejected') echo 'Rejected Posts';
                            elseif ($filter === 'draft') echo 'Draft Posts';
                            else echo 'All Posts';
                            ?>
                        </h5>
                    </div>
                    <div class="card-body">
                        <?php if (empty($posts)): ?>
                            <p class="text-muted text-center py-3">No posts found.</p>
                        <?php else: ?>
                            <div class="list-group">
                                <?php foreach ($posts as $post): ?>
                                    <div class="list-group-item">
                                        <div class="d-flex justify-content-between align-items-start mb-2">
                                            <div class="flex-grow-1">
                                                <h6 class="mb-1"><?php echo Security::escape($post['title']); ?></h6>
                                                <small class="text-muted d-block">
                                                    <i class="bi bi-person"></i> <?php echo Security::escape($post['author_name']); ?>
                                                </small>
                                                <small class="text-muted d-block">
                                                    <i class="bi bi-calendar"></i> <?php echo Helper::formatDate($post['created_at'], 'M j, Y'); ?>
                                                </small>
                                                <span class="badge bg-<?php 
                                                    echo $post['status'] === 'published' ? 'success' : 
                                                        ($post['status'] === 'pending' ? 'warning' : 
                                                        ($post['status'] === 'rejected' ? 'danger' : 'secondary')); 
                                                ?> mt-1">
                                                    <?php echo ucfirst($post['status']); ?>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="btn-group btn-group-sm w-100" role="group">
                                            <?php if ($post['status'] === 'pending'): ?>
                                                <a href="admin_blog.php?view=1&id=<?php echo $post['post_id']; ?>" 
                                                   class="btn btn-info" title="View">
                                                    <i class="bi bi-eye"></i>
                                                </a>
                                                <a href="blog_approve.php?approve=1&id=<?php echo $post['post_id']; ?>" 
                                                   class="btn btn-success" 
                                                   onclick="return confirm('Approve and publish this post?')" 
                                                   title="Approve">
                                                    <i class="bi bi-check-circle"></i>
                                                </a>
                                                <a href="blog_approve.php?reject=1&id=<?php echo $post['post_id']; ?>" 
                                                   class="btn btn-danger" 
                                                   onclick="return confirm('Reject this post?')" 
                                                   title="Reject">
                                                    <i class="bi bi-x-circle"></i>
                                                </a>
                                            <?php else: ?>
                                                <a href="admin_blog.php?edit=1&id=<?php echo $post['post_id']; ?>" 
                                                   class="btn btn-primary" title="Edit">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                                <?php if ($post['status'] === 'rejected'): ?>
                                                    <a href="blog_approve.php?approve=1&id=<?php echo $post['post_id']; ?>" 
                                                       class="btn btn-success" 
                                                       onclick="return confirm('Approve this post?')" 
                                                       title="Approve">
                                                        <i class="bi bi-check-circle"></i>
                                                    </a>
                                                <?php endif; ?>
                                            <?php endif; ?>
                                            <a href="admin_blog.php?delete=1&id=<?php echo $post['post_id']; ?>" 
                                               class="btn btn-danger"
                                               onclick="return confirm('Delete this post?')" 
                                               title="Delete">
                                                <i class="bi bi-trash"></i>
                                            </a>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>


