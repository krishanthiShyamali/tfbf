<?php
require_once 'config.php';
require_once 'includes/Database.php';
require_once 'includes/Security.php';
require_once 'includes/Helper.php';

session_start();
$db = Database::getInstance();

$item_code = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($item_code <= 0) {
    Helper::redirect('products.php', 'Invalid product.');
}

// Get product
$product = $db->getRow(
    "SELECT item_code, item_name, price, image, rating, review_count FROM market WHERE item_code = ?",
    'i',
    [$item_code]
);

if (!$product) {
    Helper::redirect('products.php', 'Product not found.');
}

// Submit review
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_review'])) {
    if (!isset($_SESSION['id'])) {
        Helper::redirect('Login1.php', 'Please login to submit a review.');
    }
    
    $csrfToken = $_POST['csrf_token'] ?? '';
    if (!Security::verifyCSRFToken($csrfToken)) {
        Helper::redirect("product_reviews.php?id={$item_code}", 'Invalid security token.');
    }
    
    $user_id = (int)$_SESSION['id'];
    $rating = (int)($_POST['rating'] ?? 0);
    $review_text = Security::sanitize($_POST['review_text'] ?? '');
    
    if ($rating < 1 || $rating > 5) {
        Helper::redirect("product_reviews.php?id={$item_code}", 'Please select a valid rating.');
    }
    
    // Check if user already reviewed
    $existing = $db->getRow(
        "SELECT review_id FROM product_reviews WHERE item_code = ? AND user_id = ?",
        'ii',
        [$item_code, $user_id]
    );
    
    if ($existing) {
        // Update existing review
        $db->execute(
            "UPDATE product_reviews SET rating = ?, review_text = ? WHERE review_id = ?",
            'isi',
            [$rating, $review_text, $existing['review_id']]
        );
    } else {
        // Insert new review
        $db->execute(
            "INSERT INTO product_reviews (item_code, user_id, rating, review_text) VALUES (?, ?, ?, ?)",
            'iiis',
            [$item_code, $user_id, $rating, $review_text]
        );
    }
    
    // Update product rating
    $avgRating = $db->getRow(
        "SELECT AVG(rating) as avg_rating, COUNT(*) as count FROM product_reviews WHERE item_code = ?",
        'i',
        [$item_code]
    );
    
    if ($avgRating) {
        $db->execute(
            "UPDATE market SET rating = ?, review_count = ? WHERE item_code = ?",
            'dii',
            [round($avgRating['avg_rating'], 2), $avgRating['count'], $item_code]
        );
    }
    
    Helper::redirect("product_reviews.php?id={$item_code}", 'Thank you for your review!');
}

// Get reviews
$reviews = $db->getRows(
    "SELECT pr.*, u.name as user_name 
     FROM product_reviews pr
     INNER JOIN user u ON u.id = pr.user_id
     WHERE pr.item_code = ?
     ORDER BY pr.created_at DESC",
    'i',
    [$item_code]
);

// Check if user has reviewed
$userReview = null;
if (isset($_SESSION['id'])) {
    $user_id = (int)$_SESSION['id'];
    $userReview = $db->getRow(
        "SELECT * FROM product_reviews WHERE item_code = ? AND user_id = ?",
        'ii',
        [$item_code, $user_id]
    );
}

$csrfToken = Security::generateCSRFToken();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Reviews - <?php echo Security::escape($product['item_name']); ?></title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <link href="img/favicon.ico" rel="icon">
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body>
    <?php include 'header_enhanced.php'; ?>
    
    <div class="container mb-5 mt-4">
        <div class="row mb-4">
            <div class="col-md-3">
                <img src="<?php echo Security::escape($product['image']); ?>" 
                     class="img-fluid rounded" 
                     alt="<?php echo Security::escape($product['item_name']); ?>">
            </div>
            <div class="col-md-9">
                <h2><?php echo Security::escape($product['item_name']); ?></h2>
                <p class="text-primary h4"><?php echo Helper::formatCurrency($product['price']); ?></p>
                <?php if ($product['rating'] > 0): ?>
                    <div class="mb-2">
                        <?php for ($i = 1; $i <= 5; $i++): ?>
                            <i class="bi bi-star<?php echo $i <= round($product['rating']) ? '-fill text-warning' : ''; ?> fs-4"></i>
                        <?php endfor; ?>
                        <span class="ms-2"><?php echo number_format($product['rating'], 1); ?> (<?php echo $product['review_count']; ?> reviews)</span>
                    </div>
                <?php endif; ?>
                <a href="products.php" class="btn btn-outline-secondary">Back to Products</a>
            </div>
        </div>
        
        <?php Helper::displayFlashMessage(); ?>
        
        <!-- Write Review Form -->
        <?php if (isset($_SESSION['id'])): ?>
            <div class="card mb-4">
                <div class="card-header">
                    <h5><?php echo $userReview ? 'Update Your Review' : 'Write a Review'; ?></h5>
                </div>
                <div class="card-body">
                    <form method="POST">
                        <input type="hidden" name="csrf_token" value="<?php echo $csrfToken; ?>">
                        <div class="mb-3">
                            <label class="form-label">Rating *</label>
                            <div class="rating-input">
                                <?php for ($i = 5; $i >= 1; $i--): ?>
                                    <input type="radio" name="rating" value="<?php echo $i; ?>" 
                                           id="rating<?php echo $i; ?>" 
                                           <?php echo ($userReview && $userReview['rating'] == $i) ? 'checked' : ''; ?>
                                           required>
                                    <label for="rating<?php echo $i; ?>" class="star-label">
                                        <i class="bi bi-star-fill"></i>
                                    </label>
                                <?php endfor; ?>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Review</label>
                            <textarea class="form-control" name="review_text" rows="4" 
                                      placeholder="Share your experience..."><?php echo $userReview ? Security::escape($userReview['review_text']) : ''; ?></textarea>
                        </div>
                        <button type="submit" name="submit_review" class="btn btn-primary">
                            <?php echo $userReview ? 'Update Review' : 'Submit Review'; ?>
                        </button>
                    </form>
                </div>
            </div>
        <?php else: ?>
            <div class="alert alert-info">
                <a href="Login1.php">Login</a> to write a review.
            </div>
        <?php endif; ?>
        
        <!-- Reviews List -->
        <h4 class="mb-3">Customer Reviews (<?php echo count($reviews); ?>)</h4>
        <?php if (empty($reviews)): ?>
            <div class="alert alert-info">No reviews yet. Be the first to review!</div>
        <?php else: ?>
            <?php foreach ($reviews as $review): ?>
                <div class="card mb-3">
                    <div class="card-body">
                        <div class="d-flex justify-content-between mb-2">
                            <strong><?php echo Security::escape($review['user_name']); ?></strong>
                            <div>
                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                    <i class="bi bi-star<?php echo $i <= $review['rating'] ? '-fill text-warning' : ''; ?>"></i>
                                <?php endfor; ?>
                            </div>
                        </div>
                        <p class="text-muted small"><?php echo Helper::formatDate($review['created_at'], 'F j, Y'); ?></p>
                        <?php if (!empty($review['review_text'])): ?>
                            <p><?php echo nl2br(Security::escape($review['review_text'])); ?></p>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
    
    <style>
        .rating-input {
            display: flex;
            flex-direction: row-reverse;
            justify-content: flex-end;
        }
        .rating-input input[type="radio"] {
            display: none;
        }
        .rating-input label {
            cursor: pointer;
            color: #ddd;
            font-size: 1.5rem;
            margin-right: 5px;
        }
        .rating-input input[type="radio"]:checked ~ label,
        .rating-input label:hover,
        .rating-input label:hover ~ label {
            color: #ffc107;
        }
    </style>
</body>
</html>


require_once 'includes/Database.php';
require_once 'includes/Security.php';
require_once 'includes/Helper.php';

session_start();
$db = Database::getInstance();

$item_code = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($item_code <= 0) {
    Helper::redirect('products.php', 'Invalid product.');
}

// Get product
$product = $db->getRow(
    "SELECT item_code, item_name, price, image, rating, review_count FROM market WHERE item_code = ?",
    'i',
    [$item_code]
);

if (!$product) {
    Helper::redirect('products.php', 'Product not found.');
}

// Submit review
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_review'])) {
    if (!isset($_SESSION['id'])) {
        Helper::redirect('Login1.php', 'Please login to submit a review.');
    }
    
    $csrfToken = $_POST['csrf_token'] ?? '';
    if (!Security::verifyCSRFToken($csrfToken)) {
        Helper::redirect("product_reviews.php?id={$item_code}", 'Invalid security token.');
    }
    
    $user_id = (int)$_SESSION['id'];
    $rating = (int)($_POST['rating'] ?? 0);
    $review_text = Security::sanitize($_POST['review_text'] ?? '');
    
    if ($rating < 1 || $rating > 5) {
        Helper::redirect("product_reviews.php?id={$item_code}", 'Please select a valid rating.');
    }
    
    // Check if user already reviewed
    $existing = $db->getRow(
        "SELECT review_id FROM product_reviews WHERE item_code = ? AND user_id = ?",
        'ii',
        [$item_code, $user_id]
    );
    
    if ($existing) {
        // Update existing review
        $db->execute(
            "UPDATE product_reviews SET rating = ?, review_text = ? WHERE review_id = ?",
            'isi',
            [$rating, $review_text, $existing['review_id']]
        );
    } else {
        // Insert new review
        $db->execute(
            "INSERT INTO product_reviews (item_code, user_id, rating, review_text) VALUES (?, ?, ?, ?)",
            'iiis',
            [$item_code, $user_id, $rating, $review_text]
        );
    }
    
    // Update product rating
    $avgRating = $db->getRow(
        "SELECT AVG(rating) as avg_rating, COUNT(*) as count FROM product_reviews WHERE item_code = ?",
        'i',
        [$item_code]
    );
    
    if ($avgRating) {
        $db->execute(
            "UPDATE market SET rating = ?, review_count = ? WHERE item_code = ?",
            'dii',
            [round($avgRating['avg_rating'], 2), $avgRating['count'], $item_code]
        );
    }
    
    Helper::redirect("product_reviews.php?id={$item_code}", 'Thank you for your review!');
}

// Get reviews
$reviews = $db->getRows(
    "SELECT pr.*, u.name as user_name 
     FROM product_reviews pr
     INNER JOIN user u ON u.id = pr.user_id
     WHERE pr.item_code = ?
     ORDER BY pr.created_at DESC",
    'i',
    [$item_code]
);

// Check if user has reviewed
$userReview = null;
if (isset($_SESSION['id'])) {
    $user_id = (int)$_SESSION['id'];
    $userReview = $db->getRow(
        "SELECT * FROM product_reviews WHERE item_code = ? AND user_id = ?",
        'ii',
        [$item_code, $user_id]
    );
}

$csrfToken = Security::generateCSRFToken();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Reviews - <?php echo Security::escape($product['item_name']); ?></title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <link href="img/favicon.ico" rel="icon">
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body>
    <?php include 'header_enhanced.php'; ?>
    
    <div class="container mb-5 mt-4">
        <div class="row mb-4">
            <div class="col-md-3">
                <img src="<?php echo Security::escape($product['image']); ?>" 
                     class="img-fluid rounded" 
                     alt="<?php echo Security::escape($product['item_name']); ?>">
            </div>
            <div class="col-md-9">
                <h2><?php echo Security::escape($product['item_name']); ?></h2>
                <p class="text-primary h4"><?php echo Helper::formatCurrency($product['price']); ?></p>
                <?php if ($product['rating'] > 0): ?>
                    <div class="mb-2">
                        <?php for ($i = 1; $i <= 5; $i++): ?>
                            <i class="bi bi-star<?php echo $i <= round($product['rating']) ? '-fill text-warning' : ''; ?> fs-4"></i>
                        <?php endfor; ?>
                        <span class="ms-2"><?php echo number_format($product['rating'], 1); ?> (<?php echo $product['review_count']; ?> reviews)</span>
                    </div>
                <?php endif; ?>
                <a href="products.php" class="btn btn-outline-secondary">Back to Products</a>
            </div>
        </div>
        
        <?php Helper::displayFlashMessage(); ?>
        
        <!-- Write Review Form -->
        <?php if (isset($_SESSION['id'])): ?>
            <div class="card mb-4">
                <div class="card-header">
                    <h5><?php echo $userReview ? 'Update Your Review' : 'Write a Review'; ?></h5>
                </div>
                <div class="card-body">
                    <form method="POST">
                        <input type="hidden" name="csrf_token" value="<?php echo $csrfToken; ?>">
                        <div class="mb-3">
                            <label class="form-label">Rating *</label>
                            <div class="rating-input">
                                <?php for ($i = 5; $i >= 1; $i--): ?>
                                    <input type="radio" name="rating" value="<?php echo $i; ?>" 
                                           id="rating<?php echo $i; ?>" 
                                           <?php echo ($userReview && $userReview['rating'] == $i) ? 'checked' : ''; ?>
                                           required>
                                    <label for="rating<?php echo $i; ?>" class="star-label">
                                        <i class="bi bi-star-fill"></i>
                                    </label>
                                <?php endfor; ?>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Review</label>
                            <textarea class="form-control" name="review_text" rows="4" 
                                      placeholder="Share your experience..."><?php echo $userReview ? Security::escape($userReview['review_text']) : ''; ?></textarea>
                        </div>
                        <button type="submit" name="submit_review" class="btn btn-primary">
                            <?php echo $userReview ? 'Update Review' : 'Submit Review'; ?>
                        </button>
                    </form>
                </div>
            </div>
        <?php else: ?>
            <div class="alert alert-info">
                <a href="Login1.php">Login</a> to write a review.
            </div>
        <?php endif; ?>
        
        <!-- Reviews List -->
        <h4 class="mb-3">Customer Reviews (<?php echo count($reviews); ?>)</h4>
        <?php if (empty($reviews)): ?>
            <div class="alert alert-info">No reviews yet. Be the first to review!</div>
        <?php else: ?>
            <?php foreach ($reviews as $review): ?>
                <div class="card mb-3">
                    <div class="card-body">
                        <div class="d-flex justify-content-between mb-2">
                            <strong><?php echo Security::escape($review['user_name']); ?></strong>
                            <div>
                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                    <i class="bi bi-star<?php echo $i <= $review['rating'] ? '-fill text-warning' : ''; ?>"></i>
                                <?php endfor; ?>
                            </div>
                        </div>
                        <p class="text-muted small"><?php echo Helper::formatDate($review['created_at'], 'F j, Y'); ?></p>
                        <?php if (!empty($review['review_text'])): ?>
                            <p><?php echo nl2br(Security::escape($review['review_text'])); ?></p>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
    
    <style>
        .rating-input {
            display: flex;
            flex-direction: row-reverse;
            justify-content: flex-end;
        }
        .rating-input input[type="radio"] {
            display: none;
        }
        .rating-input label {
            cursor: pointer;
            color: #ddd;
            font-size: 1.5rem;
            margin-right: 5px;
        }
        .rating-input input[type="radio"]:checked ~ label,
        .rating-input label:hover,
        .rating-input label:hover ~ label {
            color: #ffc107;
        }
    </style>
</body>
</html>

