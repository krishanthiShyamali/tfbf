<?php
session_start();

if (!isset($_SESSION['userID'])) {
    header("Location: Adminlogin.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Add Plant - OFGMS</title>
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

        .form-elegant {
            background: white;
            border-radius: 20px;
            box-shadow: var(--card-shadow);
            padding: 3rem;
            max-width: 800px;
            margin: 0 auto;
        }

        .form-header {
            text-align: center;
            margin-bottom: 2.5rem;
        }

        .form-header h3 {
            color: #263A4F;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .form-header p {
            color: #6c757d;
            margin: 0;
        }

        .form-group-elegant {
            margin-bottom: 1.5rem;
        }

        .form-group-elegant label {
            font-weight: 600;
            color: #263A4F;
            margin-bottom: 0.75rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 1rem;
        }

        .form-group-elegant label i {
            color: #34AD54;
            font-size: 1.1rem;
        }

        .form-control-elegant {
            border: 2px solid #e9ecef;
            border-radius: 12px;
            padding: 0.875rem 1.25rem;
            transition: all 0.3s ease;
            font-size: 1rem;
        }

        .form-control-elegant:focus {
            border-color: #34AD54;
            box-shadow: 0 0 0 0.2rem rgba(52, 173, 84, 0.15);
            outline: none;
            background: #f8f9fa;
        }

        .form-control-elegant::placeholder {
            color: #adb5bd;
        }

        textarea.form-control-elegant {
            min-height: 120px;
            resize: vertical;
        }

        .file-upload-wrapper {
            position: relative;
            overflow: hidden;
            display: inline-block;
            width: 100%;
        }

        .file-upload-wrapper input[type=file] {
            position: absolute;
            left: -9999px;
        }

        .file-upload-label {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.75rem;
            padding: 1.25rem;
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            border: 2px dashed #34AD54;
            border-radius: 12px;
            cursor: pointer;
            transition: all 0.3s ease;
            color: #263A4F;
            font-weight: 600;
        }

        .file-upload-label:hover {
            background: linear-gradient(135deg, #e9ecef 0%, #dee2e6 100%);
            border-color: #2d8f47;
            transform: translateY(-2px);
        }

        .file-upload-label i {
            font-size: 1.5rem;
            color: #34AD54;
        }

        .file-name {
            margin-top: 0.5rem;
            color: #34AD54;
            font-weight: 600;
            font-size: 0.9rem;
        }

        .btn-submit {
            background: var(--primary-gradient);
            border: none;
            border-radius: 12px;
            padding: 1rem 2.5rem;
            font-weight: 600;
            font-size: 1.1rem;
            color: white;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(52, 173, 84, 0.3);
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(52, 173, 84, 0.4);
            color: white;
        }

        .btn-submit:active {
            transform: translateY(0);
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

        .info-box {
            background: linear-gradient(135deg, rgba(52, 173, 84, 0.1) 0%, rgba(45, 143, 71, 0.1) 100%);
            border-left: 4px solid #34AD54;
            border-radius: 10px;
            padding: 1rem 1.5rem;
            margin-bottom: 2rem;
        }

        .info-box p {
            margin: 0;
            color: #263A4F;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .info-box i {
            color: #34AD54;
        }

        .page-header,
        .page-header *,
        .btn-back {
            border: none !important;
            outline: none !important;
        }

        .btn-back:focus,
        .btn-back:active {
            border: none !important;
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
                <h3 class="m-0 display-6 text-secondary"><span class="text-white">Add Plant Page</span></h3>
            </div>
        </div>
    </nav>

    <div class="container mb-5 mt-4">
        <div class="form-elegant">
            <div class="form-header">
                <h3><i class="bi bi-upload me-2 text-primary"></i>Plant Data Upload</h3>
                <p>Fill in all the details below to add a new plant to the system</p>
            </div>

            <div class="info-box">
                <p>
                    <i class="bi bi-info-circle"></i>
                    <span>All fields are required. Make sure to provide accurate information for better plant management.</span>
                </p>
            </div>

            <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post" enctype="multipart/form-data" id="plantForm">
                <input type="hidden" class="form-control" id="plantid" name="plantid">

                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group-elegant">
                            <label for="name"><i class="bi bi-tag"></i>Plant Name:</label>
                            <input type="text" class="form-control form-control-elegant" id="name" name="name" placeholder="Enter plant name (e.g., Rose, Orchid)" required>
                        </div>
                    </div>
                </div>

                <div class="form-group-elegant">
                    <label for="description"><i class="bi bi-file-text"></i>Description:</label>
                    <textarea class="form-control form-control-elegant" id="description" name="description" rows="4" placeholder="Enter detailed description about the plant, its characteristics, and growing requirements..." required></textarea>
                </div>

                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group-elegant">
                            <label for="temperature"><i class="bi bi-thermometer-half"></i>Temperature:</label>
                            <input type="text" class="form-control form-control-elegant" id="temperature" name="temperature" placeholder="e.g., 20-25°C" required>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group-elegant">
                            <label for="fertilizer"><i class="bi bi-flower1"></i>Amount of Fertilizer:</label>
                            <input type="text" class="form-control form-control-elegant" id="fertilizer" name="fertilizer" placeholder="e.g., Every 2-3 weeks" required>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group-elegant">
                            <label for="water"><i class="bi bi-droplet"></i>Amount of Water:</label>
                            <input type="text" class="form-control form-control-elegant" id="water" name="water" placeholder="e.g., Regular watering" required>
                        </div>
                    </div>
                </div>

                <div class="form-group-elegant">
                    <label for="APOP"><i class="bi bi-rulers"></i>Area Per One Plant:</label>
                    <input type="text" class="form-control form-control-elegant" id="APOP" name="APOP" placeholder="e.g., Full sun, 6-8 hours daily" required>
                </div>

                <div class="form-group-elegant">
                    <label><i class="bi bi-image"></i>Plant Image:</label>
                    <div class="file-upload-wrapper">
                        <input type="file" class="form-control-file" id="image" name="image" accept="image/*" required onchange="showFileName(this)">
                        <label for="image" class="file-upload-label">
                            <i class="bi bi-cloud-upload"></i>
                            <span>Choose Image File</span>
                        </label>
                        <div id="fileName" class="file-name" style="display: none;"></div>
                    </div>
                    <small class="text-muted mt-2 d-block">
                        <i class="bi bi-info-circle me-1"></i>Supported formats: JPG, JPEG, PNG, GIF (Max 5MB)
                    </small>
                </div>

                <button type="submit" class="btn btn-submit" name="submit">
                    <i class="bi bi-upload me-2"></i>Upload Plant Data
                </button>
            </form>
        </div>
    </div>

    <?php
    if (isset($_POST['submit'])) {
        require 'connection.php';

        // Auto-increment for plant ID
        $query = "SELECT MAX(CAST(plantid AS UNSIGNED)) AS maxid FROM plant";
        $result = $conn->query($query);
        $row = $result->fetch_assoc();
        $plantId = ($row['maxid'] ?? 0) + 1;
        $name = $_POST['name'];
        $description = $_POST['description'];
        $temperature = $_POST['temperature'];
        $fertilizer = $_POST['fertilizer'];
        $water = $_POST['water'];
        $APOP = $_POST['APOP'];

        // Get image file name
        $imageName = $_FILES["image"]["name"];
        // Set target file with image name
        $targetFile = "uploads/" . basename($imageName);

        // Upload image
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $targetFile)) {
            $stmt = $conn->prepare("INSERT INTO plant (plantid, name, description, temprature, amountoffertilize, amountofwater, image, APOP) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("ssssssss", $plantId, $name, $description, $temperature, $fertilizer, $water, $imageName, $APOP);
            $stmt->execute();

            echo '<div class="container mt-4">
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="bi bi-check-circle me-2"></i><strong>Success!</strong> Plant data uploaded successfully!
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                  </div>';

            // Clear form fields
            echo '<script>
                    document.getElementById("plantForm").reset();
                    document.getElementById("fileName").style.display = "none";
                    setTimeout(function(){ 
                        window.location.href = "editdelete.php"; 
                    }, 2000);
                  </script>';
        } else {
            echo '<div class="container mt-4">
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="bi bi-exclamation-circle me-2"></i><strong>Error!</strong> Failed to upload file!
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                  </div>';
        }

        $stmt->close();
        $conn->close();
    }
    ?>

    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="lib/easing/easing.min.js"></script>
    <script src="lib/waypoints/waypoints.min.js"></script>
    <script src="lib/counterup/counterup.min.js"></script>
    <script src="lib/owlcarousel/owl.carousel.min.js"></script>
    <script src="js/main.js"></script>
    <script>
        function showFileName(input) {
            const fileName = document.getElementById('fileName');
            if (input.files && input.files[0]) {
                fileName.textContent = 'Selected: ' + input.files[0].name;
                fileName.style.display = 'block';
            } else {
                fileName.style.display = 'none';
            }
        }
    </script>
</body>
</html>