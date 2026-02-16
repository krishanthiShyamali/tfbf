<?php
session_start();

if (!isset($_SESSION['userID'])) {
    header("Location: Adminlogin.php");
    exit();
}

require 'connection.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Edit / Delete Plants - OFGMS</title>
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
        :root {
            --primary-gradient: linear-gradient(135deg, #34AD54 0%, #2d8f47 100%);
            --card-shadow: 0 8px 30px rgba(0, 0, 0, 0.12);
            --card-hover-shadow: 0 12px 40px rgba(0, 0, 0, 0.18);
        }

        body {
            background: linear-gradient(to bottom, #f8f9fa 0%, #ffffff 100%);
            font-family: 'Open Sans', sans-serif;
            min-height: 100vh;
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

        .page-header {
            background: var(--primary-gradient);
            padding: 2rem 0;
            margin-bottom: 3rem;
            box-shadow: 0 4px 15px rgba(52, 173, 84, 0.3);
            border: none !important;
            outline: none !important;
        }

        .page-header h2 {
            color: white;
            font-weight: 700;
            margin: 0;
        }

        .elegant-card {
            background: white;
            border-radius: 20px;
            box-shadow: var(--card-shadow);
            padding: 2rem;
            margin-bottom: 2rem;
        }

        .elegant-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
        }

        .elegant-table thead {
            background: linear-gradient(135deg, #263A4F 0%, #1e2d3f 100%);
            color: white;
        }

        .elegant-table thead th {
            padding: 1rem;
            font-weight: 600;
            text-align: left;
            border: none;
        }

        .elegant-table thead th:first-child {
            border-top-left-radius: 15px;
        }

        .elegant-table thead th:last-child {
            border-top-right-radius: 15px;
        }

        .elegant-table tbody tr {
            transition: all 0.3s ease;
            border-bottom: 1px solid #f0f0f0;
        }

        .elegant-table tbody tr:hover {
            background: linear-gradient(90deg, #f8f9fa 0%, #ffffff 100%);
            transform: scale(1.01);
        }

        .elegant-table tbody tr:last-child td:first-child {
            border-bottom-left-radius: 15px;
        }

        .elegant-table tbody tr:last-child td:last-child {
            border-bottom-right-radius: 15px;
        }

        .elegant-table tbody td {
            padding: 1rem;
            vertical-align: middle;
        }

        .elegant-table tbody td img {
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        .btn-elegant {
            border-radius: 8px;
            padding: 0.5rem 1.25rem;
            font-weight: 600;
            transition: all 0.3s ease;
            border: none;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-edit {
            background: linear-gradient(135deg, #17a2b8 0%, #138496 100%);
            color: white;
        }

        .btn-edit:hover {
            background: linear-gradient(135deg, #138496 0%, #17a2b8 100%);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(23, 162, 184, 0.3);
        }

        .btn-delete {
            background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
            color: white;
        }

        .btn-delete:hover {
            background: linear-gradient(135deg, #c82333 0%, #dc3545 100%);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(220, 53, 69, 0.3);
        }

        .form-elegant {
            background: white;
            border-radius: 20px;
            box-shadow: var(--card-shadow);
            padding: 2.5rem;
            margin-top: 2rem;
        }

        .form-group-elegant {
            margin-bottom: 1.5rem;
        }

        .form-group-elegant label {
            font-weight: 600;
            color: #263A4F;
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .form-group-elegant label i {
            color: #34AD54;
        }

        .form-control-elegant {
            border: 2px solid #e9ecef;
            border-radius: 10px;
            padding: 0.75rem 1rem;
            transition: all 0.3s ease;
        }

        .form-control-elegant:focus {
            border-color: #34AD54;
            box-shadow: 0 0 0 0.2rem rgba(52, 173, 84, 0.15);
            outline: none;
        }

        .btn-submit {
            background: var(--primary-gradient);
            border: none;
            border-radius: 10px;
            padding: 0.875rem 2rem;
            font-weight: 600;
            color: white;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(52, 173, 84, 0.3);
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(52, 173, 84, 0.4);
            color: white;
        }

        .btn-back {
            background: linear-gradient(135deg, #6c757d 0%, #5a6268 100%);
            color: white;
            border: none;
            border-radius: 10px;
            padding: 0.5rem 1.5rem;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-back:hover {
            transform: translateY(-2px);
            color: white;
        }

        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
            background: white;
            border-radius: 20px;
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
        }

        .empty-state p {
            color: #adb5bd;
        }

        .description-cell {
            max-width: 300px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .page-header,
        .page-header * {
            border: none !important;
            outline: none !important;
            box-shadow: none !important;
        }

        .btn-light {
            border: none !important;
            outline: none !important;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1) !important;
        }

        .btn-light:focus,
        .btn-light:active,
        .btn-light:hover {
            border: none !important;
            outline: none !important;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15) !important;
        }

        .btn-back:focus,
        .btn-back:active {
            outline: none !important;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1) !important;
        }
    </style>
</head>
<body>
    <div class="container-fluid px-5 d-none d-lg-block top-header">
        <div class="row gx-5 py-3 align-items-center">
            <div class="col-lg-3"></div>
            <div class="col-lg-6">
                <div class="d-flex align-items-center justify-content-center">
                    <a href="index.html" class="navbar-brand ms-lg-5">
                        <h1 class="m-0 display-4 text-primary"><span class="text-secondary">The Farmer's </span>Best Friend</h1>
                    </a>
                </div>
            </div>
            <div class="col-lg-3"></div>
        </div>
    </div>
   
    <nav class="navbar navbar-expand-lg bg-primary navbar-dark shadow-sm px-3 px-lg-5">
        <a href="index.html" class="navbar-brand d-flex d-lg-none">
            <h1 class="m-0 display-4 text-secondary"><span class="text-white">The Farmer's </span>Best Friend</h1>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarCollapse">
            <a href="Admindashboard.php" class="btn btn-back me-3">
                <i class="bi bi-arrow-left me-2"></i>Back
            </a>
            <div class="navbar-nav mx-auto py-0">
                <h3 class="m-0 display-6 text-secondary"><span class="text-white">Edit / Delete Plant Page</span></h3>
            </div>
        </div>
    </nav>

    <div class="container mb-5 mt-4">
    <?php
        // Handle delete
    if (isset($_GET['delete'])) {
        $id = $_GET['delete'];
            // Try both column name variations
            $deleteSql = "DELETE FROM plant WHERE PlantID = '$id' OR plantid = '$id'";
        if ($conn->query($deleteSql) === TRUE) {
                echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="bi bi-check-circle me-2"></i>Plant deleted successfully!
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                      </div>';
                echo '<script>setTimeout(function(){ window.location.href = "editdelete.php"; }, 1500);</script>';
        } else {
                echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="bi bi-exclamation-circle me-2"></i>Error deleting plant: ' . $conn->error . '
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                      </div>';
            }
        }

        // Handle update
    if (isset($_POST['update'])) {
      $id = $_POST['id'];
      $name = $_POST['name'];
      $description = $_POST['description'];
      $temperature = $_POST['temperature'];
      $fertilizer = $_POST['fertilizer'];
      $water = $_POST['water'];
            $APOP = $_POST['APOP'] ?? '';

            // Try both column name variations for update
            $updateSql = "UPDATE plant SET Name = '$name', Description = '$description', Temprature = '$temperature', Amountoffertilize = '$fertilizer', Amountofwater = '$water', APOP = '$APOP' WHERE PlantID = '$id' OR plantid = '$id'";

            if ($conn->query($updateSql) === TRUE) {
                echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="bi bi-check-circle me-2"></i>Plant updated successfully!
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                      </div>';
                echo '<script>setTimeout(function(){ window.location.href = "editdelete.php"; }, 1500);</script>';
      } else {
                echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="bi bi-exclamation-circle me-2"></i>Error updating plant: ' . $conn->error . '
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                      </div>';
            }
        }

        // Show edit form
        if (isset($_GET['edit'])) {
            $id = $_GET['edit'];
            // Try both column name variations
            $editSql = "SELECT * FROM plant WHERE PlantID = '$id' OR plantid = '$id'";
            $editResult = $conn->query($editSql);

            if ($editResult->num_rows == 1) {
                $row = $editResult->fetch_assoc();
                // Normalize column names
                $plantId = isset($row['PlantID']) ? $row['PlantID'] : (isset($row['plantid']) ? $row['plantid'] : $id);
                $name = isset($row['Name']) ? $row['Name'] : (isset($row['name']) ? $row['name'] : '');
                $description = isset($row['Description']) ? $row['Description'] : (isset($row['description']) ? $row['description'] : '');
                $temperature = isset($row['Temprature']) ? $row['Temprature'] : (isset($row['temprature']) ? $row['temprature'] : '');
                $fertilizer = isset($row['Amountoffertilize']) ? $row['Amountoffertilize'] : (isset($row['amountoffertilize']) ? $row['amountoffertilize'] : '');
                $water = isset($row['Amountofwater']) ? $row['Amountofwater'] : (isset($row['amountofwater']) ? $row['amountofwater'] : '');
                $apop = isset($row['APOP']) ? $row['APOP'] : (isset($row['apop']) ? $row['apop'] : '');
                $image = isset($row['image']) ? $row['image'] : '';
                ?>
                <div class="form-elegant">
                    <h3 class="mb-4" style="color: #263A4F; font-weight: 700;">
                        <i class="bi bi-pencil-square me-2 text-primary"></i>Edit Plant
                    </h3>
                    <form action="" method="post">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group-elegant">
                                    <label for="plantid"><i class="bi bi-hash"></i>Plant ID:</label>
                                    <input type="text" class="form-control form-control-elegant" id="plantid" name="plantid" value="<?php echo htmlspecialchars($plantId); ?>" disabled>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group-elegant">
                                    <label for="name"><i class="bi bi-tag"></i>Name:</label>
                                    <input type="text" class="form-control form-control-elegant" id="name" name="name" value="<?php echo htmlspecialchars($name); ?>" required>
                                </div>
                            </div>
                        </div>
                        <div class="form-group-elegant">
                            <label for="description"><i class="bi bi-file-text"></i>Description:</label>
                            <textarea class="form-control form-control-elegant" id="description" name="description" rows="4" required><?php echo htmlspecialchars($description); ?></textarea>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group-elegant">
                                    <label for="temperature"><i class="bi bi-thermometer-half"></i>Temperature:</label>
                                    <input type="text" class="form-control form-control-elegant" id="temperature" name="temperature" value="<?php echo htmlspecialchars($temperature); ?>" required>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group-elegant">
                                    <label for="fertilizer"><i class="bi bi-flower1"></i>Amount of Fertilizer:</label>
                                    <input type="text" class="form-control form-control-elegant" id="fertilizer" name="fertilizer" value="<?php echo htmlspecialchars($fertilizer); ?>" required>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group-elegant">
                                    <label for="water"><i class="bi bi-droplet"></i>Amount of Water:</label>
                                    <input type="text" class="form-control form-control-elegant" id="water" name="water" value="<?php echo htmlspecialchars($water); ?>" required>
                                </div>
                            </div>
                        </div>
                        <div class="form-group-elegant">
                            <label for="APOP"><i class="bi bi-rulers"></i>Area Per One Plant:</label>
                            <input type="text" class="form-control form-control-elegant" id="APOP" name="APOP" value="<?php echo htmlspecialchars($apop); ?>">
                        </div>
                        <div class="form-group-elegant">
                            <label><i class="bi bi-image"></i>Current Image:</label>
                            <div>
                                <?php if ($image): ?>
                                    <img src="<?php echo htmlspecialchars($image); ?>" alt="Plant Image" style="max-width: 200px; border-radius: 10px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);" onerror="this.src='img/default-plant.jpg'; this.onerror=null;">
                                <?php else: ?>
                                    <div style="width: 200px; height: 150px; background: #f0f0f0; border-radius: 10px; display: flex; align-items: center; justify-content: center;">
                                        <i class="bi bi-image text-muted" style="font-size: 3rem;"></i>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                        <input type="hidden" name="id" value="<?php echo $plantId; ?>">
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-submit" name="update">
                                <i class="bi bi-check-circle me-2"></i>Update Plant
                            </button>
                            <a href="editdelete.php" class="btn btn-secondary">
                                <i class="bi bi-x-circle me-2"></i>Cancel
                            </a>
                        </div>
                    </form>
                </div>
                <?php
            } else {
                echo '<div class="alert alert-danger">Plant not found.</div>';
            }
      } else {
            // Show plant list - try to order by PlantID or plantid
            $sql = "SELECT * FROM plant ORDER BY COALESCE(PlantID, plantid, 0) DESC";
            $result = $conn->query($sql);
            
            // If the above fails, try simpler query
            if (!$result) {
                $sql = "SELECT * FROM plant ORDER BY plantid DESC";
                $result = $conn->query($sql);
            }
            
            // If still fails, try with PlantID
            if (!$result) {
                $sql = "SELECT * FROM plant ORDER BY PlantID DESC";
                $result = $conn->query($sql);
            }

            if ($result->num_rows > 0) {
                echo '<div class="elegant-card">';
                echo '<div class="d-flex justify-content-between align-items-center mb-4">';
                echo '<h3 style="color: #263A4F; font-weight: 700;"><i class="bi bi-list-ul me-2 text-primary"></i>Plant Data</h3>';
                echo '<span class="badge bg-primary" style="font-size: 1rem; padding: 0.5rem 1rem;">' . $result->num_rows . ' Plants</span>';
                echo '</div>';
                echo '<div class="table-responsive">';
                echo '<table class="elegant-table">';
                echo '<thead>';
                echo '<tr>';
                echo '<th style="width: 60px;"><i class="bi bi-hash me-2"></i>#</th>';
                echo '<th><i class="bi bi-tag me-2"></i>Plant ID</th>';
                echo '<th><i class="bi bi-flower2 me-2"></i>Name</th>';
                echo '<th><i class="bi bi-file-text me-2"></i>Description</th>';
                echo '<th><i class="bi bi-thermometer-half me-2"></i>Temperature</th>';
                echo '<th><i class="bi bi-flower1 me-2"></i>Fertilizer</th>';
                echo '<th><i class="bi bi-droplet me-2"></i>Water</th>';
                echo '<th><i class="bi bi-image me-2"></i>Image</th>';
                echo '<th style="width: 180px;"><i class="bi bi-gear me-2"></i>Action</th>';
                echo '</tr>';
                echo '</thead>';
                echo '<tbody>';

                $rowNumber = 1;
                while ($row = $result->fetch_assoc()) {
                    // Handle both PlantID and plantid column names
                    $plantId = isset($row['PlantID']) ? $row['PlantID'] : (isset($row['plantid']) ? $row['plantid'] : 'N/A');
                    $name = isset($row['Name']) ? $row['Name'] : (isset($row['name']) ? $row['name'] : '');
                    $description = isset($row['Description']) ? $row['Description'] : (isset($row['description']) ? $row['description'] : '');
                    $temperature = isset($row['Temprature']) ? $row['Temprature'] : (isset($row['temprature']) ? $row['temprature'] : '');
                    $fertilizer = isset($row['Amountoffertilize']) ? $row['Amountoffertilize'] : (isset($row['amountoffertilize']) ? $row['amountoffertilize'] : '');
                    $water = isset($row['Amountofwater']) ? $row['Amountofwater'] : (isset($row['amountofwater']) ? $row['amountofwater'] : '');
                    $image = isset($row['image']) ? $row['image'] : '';
                    
                    echo '<tr>';
                    echo '<td><strong>' . $rowNumber . '</strong></td>';
                    echo '<td><strong style="color: #34AD54;">' . htmlspecialchars($plantId) . '</strong></td>';
                    echo '<td><strong>' . htmlspecialchars($name) . '</strong></td>';
                    echo '<td class="description-cell" title="' . htmlspecialchars($description) . '">' . htmlspecialchars(substr($description, 0, 50)) . (strlen($description) > 50 ? '...' : '') . '</td>';
                    echo '<td>' . htmlspecialchars($temperature) . '</td>';
                    echo '<td>' . htmlspecialchars(substr($fertilizer, 0, 20)) . (strlen($fertilizer) > 20 ? '...' : '') . '</td>';
                    echo '<td>' . htmlspecialchars(substr($water, 0, 20)) . (strlen($water) > 20 ? '...' : '') . '</td>';
                    if ($image) {
                        echo '<td><img src="' . htmlspecialchars($image) . '" alt="Plant" width="60" height="60" style="object-fit: cover; border-radius: 8px;" onerror="this.src=\'img/default-plant.jpg\'; this.onerror=null;"></td>';
                    } else {
                        echo '<td><div style="width: 60px; height: 60px; background: #f0f0f0; border-radius: 8px; display: flex; align-items: center; justify-content: center;"><i class="bi bi-image text-muted"></i></div></td>';
                    }
                    echo '<td>';
                    echo '<div class="d-flex gap-2">';
                    echo '<a href="?edit=' . $plantId . '" class="btn btn-elegant btn-edit btn-sm">';
                    echo '<i class="bi bi-pencil"></i>Edit';
                    echo '</a>';
                    echo '<a href="?delete=' . $plantId . '" class="btn btn-elegant btn-delete btn-sm" onclick="return confirm(\'Are you sure you want to delete this plant?\')">';
                    echo '<i class="bi bi-trash"></i>Delete';
                    echo '</a>';
                    echo '</div>';
                    echo '</td>';
                    echo '</tr>';
                    $rowNumber++;
                }

                echo '</tbody>';
                echo '</table>';
                echo '</div>';
                echo '</div>';
            } else {
                echo '<div class="empty-state">';
                echo '<i class="bi bi-inbox"></i>';
                echo '<h3>No Plants Available</h3>';
                echo '<p>Start by adding your first plant!</p>';
                echo '<a href="Addplant.php" class="btn btn-primary mt-3">';
                echo '<i class="bi bi-plus-circle me-2"></i>Add New Plant';
                echo '</a>';
                echo '</div>';
            }
        }
    ?>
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
