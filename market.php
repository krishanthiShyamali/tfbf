<?php
require_once 'config.php';
require_once 'includes/Database.php';
require_once 'includes/Security.php';
require_once 'includes/Helper.php';

session_start();
Security::requireLogin('Login1.php');

$user_id = (int)$_SESSION['id'];
$db = Database::getInstance();

$message = '';
$messageType = '';

// Handle delete request
if (isset($_GET['delete']) && isset($_GET['id'])) {
    $item_code = (int)$_GET['id'];
    
    // Verify the item belongs to the current user
    $item = $db->getRow(
        "SELECT item_code, image, user_id FROM market WHERE item_code = ? AND user_id = ?",
        'ii',
        [$item_code, $user_id]
    );
    
    if ($item) {
        // Delete the image file if it exists
        if (!empty($item['image'])) {
            $imagePath = str_replace(UPLOAD_URL, UPLOAD_DIR, $item['image']);
            if (file_exists($imagePath)) {
                @unlink($imagePath);
            }
        }
        
        // Delete from database
        $result = $db->execute(
            "DELETE FROM market WHERE item_code = ? AND user_id = ?",
            'ii',
            [$item_code, $user_id]
        );
        
        if ($result !== false) {
            Helper::redirect('market.php', 'Item deleted successfully!');
        } else {
            $message = 'Error deleting item. Please try again.';
            $messageType = 'danger';
        }
    } else {
        $message = 'Item not found or you do not have permission to delete it.';
        $messageType = 'danger';
    }
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_item'])) {
    $csrfToken = $_POST['csrf_token'] ?? '';
    if (!Security::verifyCSRFToken($csrfToken)) {
        $message = 'Invalid security token.';
        $messageType = 'danger';
    } else {
        $item_name = Security::sanitize($_POST['item_name'] ?? '');
        $quantity = (int)($_POST['quantity'] ?? 0);
        $price = (float)($_POST['price'] ?? 0);
        $category = Security::sanitize($_POST['category'] ?? 'Plants');
        
        // Validation
        if (empty($item_name) || $quantity <= 0 || $price <= 0) {
            $message = 'Please fill in all required fields with valid values.';
            $messageType = 'danger';
        } elseif (!isset($_FILES['image']) || $_FILES['image']['error'] !== UPLOAD_ERR_OK) {
            $message = 'Please select a valid image file.';
            $messageType = 'danger';
        } else {
            // Ensure uploads directory exists
            if (!file_exists(UPLOAD_DIR)) {
                @mkdir(UPLOAD_DIR, 0777, true);
            }
            
            // Validate and upload image
            $validation = Security::validateFileUpload($_FILES['image']);
            if ($validation['success']) {
                $filename = Security::generateSecureFilename($_FILES['image']['name']);
                $target = UPLOAD_DIR . $filename;
                
                if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
                    $image_path = UPLOAD_URL . $filename;
                    
                    // Check if category column exists
                    $conn = $db->getConnection();
                    $checkCategory = $conn->query("SHOW COLUMNS FROM market LIKE 'category'");
                    $hasCategory = $checkCategory && $checkCategory->num_rows > 0;
                    
                    // Insert into database using prepared statement
                    if ($hasCategory) {
                        $result = $db->execute(
                            "INSERT INTO market (item_name, quantity, price, image, user_id, category) VALUES (?, ?, ?, ?, ?, ?)",
                            'sidsis',
                            [$item_name, $quantity, $price, $image_path, $user_id, $category]
                        );
                    } else {
                        // Insert without category if column doesn't exist
                        $result = $db->execute(
                            "INSERT INTO market (item_name, quantity, price, image, user_id) VALUES (?, ?, ?, ?, ?)",
                            'sidsi',
                            [$item_name, $quantity, $price, $image_path, $user_id]
                        );
                    }
                    
                    if ($result !== false) {
                        Helper::redirect('market.php', 'Item added successfully!');
                    } else {
                        $error = $conn->error;
                        error_log("Market insert error: " . $error);
                        $message = 'Error adding item: ' . htmlspecialchars($error);
                        $messageType = 'danger';
                        // Delete uploaded file if database insert failed
                        @unlink($target);
                    }
                } else {
                    $message = 'Error uploading image. Please try again.';
                    $messageType = 'danger';
                }
            } else {
                $message = 'Image upload failed: ' . $validation['error'];
                $messageType = 'danger';
            }
        }
    }
}

// Get user's items (check if category column exists)
$conn = $db->getConnection();
$checkCategory = $conn->query("SHOW COLUMNS FROM market LIKE 'category'");
$hasCategory = $checkCategory && $checkCategory->num_rows > 0;

if ($hasCategory) {
    $userItems = $db->getRows(
        "SELECT item_code, item_name, quantity, price, image, category FROM market WHERE user_id = ? ORDER BY item_code DESC",
        'i',
        [$user_id]
    );
} else {
    $userItems = $db->getRows(
        "SELECT item_code, item_name, quantity, price, image FROM market WHERE user_id = ? ORDER BY item_code DESC",
        'i',
        [$user_id]
    );
    // Add null category to each item for display
    foreach ($userItems as &$item) {
        $item['category'] = 'N/A';
    }
}

$csrfToken = Security::generateCSRFToken();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Market - Add Items - <?php echo SITE_NAME; ?></title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <link href="img/favicon.ico" rel="icon">
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600&family=Roboto:wght@500;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.10.25/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.2.9/css/responsive.dataTables.min.css">
    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #34AD54 0%, #2d8f47 100%);
            --card-shadow: 0 8px 30px rgba(0, 0, 0, 0.12);
        }

        body {
            background: linear-gradient(to bottom, #f8f9fa 0%, #ffffff 100%);
            min-height: 100vh;
        }

        .market-header {
            background: var(--primary-gradient);
            padding: 2rem 0;
            margin-bottom: 2rem;
            box-shadow: 0 4px 15px rgba(52, 173, 84, 0.2);
        }

        .elegant-card {
            background: white;
            border-radius: 20px;
            box-shadow: var(--card-shadow);
            border: none;
            overflow: hidden;
            margin-bottom: 2rem;
        }

        .card-header-elegant {
            background: linear-gradient(135deg, #263A4F 0%, #1e2d3f 100%);
            color: white;
            padding: 1.5rem;
            font-weight: 600;
            font-size: 1.25rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .card-header-elegant i {
            font-size: 1.5rem;
        }

        .form-group-elegant {
            margin-bottom: 1.5rem;
        }

        .form-group-elegant label {
            font-weight: 600;
            color: #263A4F;
            margin-bottom: 0.75rem;
            display: block;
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

        .btn-add-item {
            background: var(--primary-gradient);
            border: none;
            border-radius: 10px;
            padding: 0.875rem 2rem;
            font-weight: 600;
            color: white;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(52, 173, 84, 0.3);
        }

        .btn-add-item:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(52, 173, 84, 0.4);
            color: white;
        }

        .file-upload-wrapper {
            position: relative;
            display: inline-block;
            width: 100%;
        }

        .file-upload-wrapper input[type=file] {
            position: absolute;
            left: -9999px;
        }

        .file-upload-label {
            display: block;
            padding: 0.875rem 1.25rem;
            background: #f8f9fa;
            border: 2px dashed #dee2e6;
            border-radius: 10px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
            color: #6c757d;
        }

        .file-upload-label:hover {
            border-color: #34AD54;
            background: rgba(52, 173, 84, 0.05);
            color: #34AD54;
        }

        .file-upload-label i {
            font-size: 1.5rem;
            display: block;
            margin-bottom: 0.5rem;
        }

        table.dataTable {
            border-radius: 10px;
            overflow: hidden;
        }

        table.dataTable thead {
            background: linear-gradient(135deg, #263A4F 0%, #1e2d3f 100%);
            color: white;
        }

        table.dataTable thead th {
            border: none;
            padding: 1rem;
            font-weight: 600;
        }

        table.dataTable tbody td {
            padding: 1rem;
            vertical-align: middle;
        }

        table.dataTable tbody tr:hover {
            background: #f8f9fa;
        }

        .table-image {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        .btn-danger {
            background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
            border: none;
            border-radius: 8px;
            padding: 0.5rem 1rem;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 2px 8px rgba(220, 53, 69, 0.3);
        }

        .btn-danger:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(220, 53, 69, 0.4);
            background: linear-gradient(135deg, #c82333 0%, #bd2130 100%);
        }

        .btn-danger i {
            margin-right: 0.25rem;
        }

        @media (max-width: 768px) {
            .market-header {
                padding: 1.5rem 0;
            }
        }
    </style>
</head>
<body>
    <?php include 'header_enhanced.php'; ?>

    <div class="market-header">
        <div class="container text-center">
            <h1 class="text-white mb-2"><i class="bi bi-shop me-2"></i>Market</h1>
            <p class="text-white mb-0">Add and manage your items for sale</p>
        </div>
    </div>

    <div class="container mb-5">
        <?php if ($message): ?>
            <div class="alert alert-<?php echo $messageType; ?> alert-dismissible fade show" role="alert">
                <?php echo Security::escape($message); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <?php Helper::displayFlashMessage(); ?>
        
        <div class="row">
            <div class="col-lg-5 mb-4">
                <div class="elegant-card">
                    <div class="card-header-elegant">
                        <i class="bi bi-plus-circle"></i>
                        <span>Add New Item</span>
                    </div>
                    <div class="card-body p-4">
                        <form action="market.php" method="post" enctype="multipart/form-data">
                            <input type="hidden" name="csrf_token" value="<?php echo $csrfToken; ?>">
                            <div class="form-group-elegant">
                                <label for="item_name"><i class="bi bi-tag me-2"></i>Item Name</label>
                                <input type="text" class="form-control form-control-elegant" name="item_name" id="item_name" placeholder="Enter item name" required>
                            </div>
                            <div class="form-group-elegant">
                                <label for="category"><i class="bi bi-grid me-2"></i>Category</label>
                                <select class="form-control form-control-elegant" name="category" id="category" required>
                                    <option value="Plants">Plants</option>
                                    <option value="Flowers">Flowers</option>
                                    <option value="Seeds">Seeds</option>
                                    <option value="Tools">Tools</option>
                                    <option value="Fertilizers">Fertilizers</option>
                                    <option value="Other">Other</option>
                                </select>
                            </div>
                            <div class="form-group-elegant">
                                <label for="quantity"><i class="bi bi-123 me-2"></i>Quantity</label>
                                <input type="number" class="form-control form-control-elegant" name="quantity" id="quantity" placeholder="Enter quantity" min="1" required>
                            </div>
                            <div class="form-group-elegant">
                                <label for="price"><i class="bi bi-currency-dollar me-2"></i>Price (Rs.)</label>
                                <input type="number" class="form-control form-control-elegant" name="price" id="price" placeholder="Enter price" step="0.01" min="0" required>
                            </div>
                            <div class="form-group-elegant">
                                <label for="image"><i class="bi bi-image me-2"></i>Image</label>
                                <div class="file-upload-wrapper">
                                    <input type="file" name="image" id="image" accept="image/*" required>
                                    <label for="image" class="file-upload-label">
                                        <i class="bi bi-cloud-upload"></i>
                                        <span id="file-name">Choose an image file</span>
                                    </label>
                                </div>
                            </div>
                            <button type="submit" name="add_item" class="btn btn-add-item w-100">
                                <i class="bi bi-plus-circle me-2"></i>Add Item
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="elegant-card">
                    <div class="card-header-elegant">
                        <i class="bi bi-list-ul"></i>
                        <span>My Items</span>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table id="item_table" class="display responsive nowrap" style="width:100%">
                                <thead>
                                    <tr>
                                        <th>Item Code</th>
                                        <th>Item Name</th>
                                        <th>Category</th>
                                        <th>Quantity</th>
                                        <th>Price</th>
                                        <th>Image</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (empty($userItems)): ?>
                                        <tr>
                                            <td colspan="7" class="text-center py-4">
                                                <i class="bi bi-inbox display-4 text-muted d-block mb-2"></i>
                                                <p class="text-muted mb-0">No items added yet. Add your first item using the form on the left.</p>
                                            </td>
                                        </tr>
                                    <?php else: ?>
                                        <?php foreach ($userItems as $item): ?>
                                            <tr>
                                                <td><?php echo Security::escape($item['item_code']); ?></td>
                                                <td><strong><?php echo Security::escape($item['item_name']); ?></strong></td>
                                                <td><?php echo Security::escape($item['category'] ?? 'N/A'); ?></td>
                                                <td><?php echo $item['quantity']; ?></td>
                                                <td>Rs. <?php echo number_format($item['price'], 2); ?></td>
                                                <td>
                                                    <img src="<?php echo Security::escape($item['image']); ?>" 
                                                         class="table-image" 
                                                         alt="<?php echo Security::escape($item['item_name']); ?>"
                                                         onerror="this.src='img/default-product.jpg'">
                                                </td>
                                                <td>
                                                    <a href="market.php?delete=1&id=<?php echo $item['item_code']; ?>" 
                                                       class="btn btn-danger btn-sm"
                                                       onclick="return confirm('Are you sure you want to delete this item? This action cannot be undone.');"
                                                       title="Delete Item">
                                                        <i class="bi bi-trash"></i> Delete
                                                    </a>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.10.25/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.2.9/js/dataTables.responsive.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#item_table').DataTable({
                responsive: true,
                pageLength: 10,
                order: [[0, 'desc']],
                language: {
                    emptyTable: "No items available"
                }
            });
        });

        // File upload label update
        document.getElementById('image').addEventListener('change', function(e) {
            const fileName = e.target.files[0]?.name || 'Choose an image file';
            document.getElementById('file-name').textContent = fileName;
        });
    </script>
</body>
</html>
