<html>
<head>
    <meta charset="utf-8">
    <title>TFBF - Ornamental Flower Growers Management System</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
   

 
    <link href="img/favicon.ico" rel="icon">

 
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600&family=Roboto:wght@500;700&display=swap" rel="stylesheet">

  
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">


    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">


    <link href="css/bootstrap.min.css" rel="stylesheet">
   
  
    <link href="css/style.css" rel="stylesheet">
</head>

<body>

    <div class="container-fluid px-5 d-none d-lg-block">
        <div class="row gx-5 py-3 align-items-center">
            <div class="col-lg-3">
               
             </div>
            <div class="col-lg-6">
                <div class="d-flex align-items-center justify-content-center">
                    <a href="index.html" class="navbar-brand ms-lg-5">
                        <h1 class="m-0 display-4 text-primary"><span class="text-secondary">The Farmer's </span>Best Friend</h1>
                    </a>
                </div>
            </div>
            
            <div class="col-lg-3">
                <div class="d-flex align-items-center justify-content-end">
                    
                    
                    <a class="btn btn-primary btn-square rounded-circle" href="settings1.php"><i class="bi bi-gear"></i></a>
                    <a class="btn btn-primary btn-square rounded-circle" href="logout.php"><i class="bi bi-box-arrow-right"></i></a>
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
        <a href="userdashboard.php" class="btn btn-primary">Back</a>
          
            <div class="navbar-nav mx-auto py-0">
                <a href="index.html" class="nav-item nav-link">Home</a>
                <a href="about.html" class="nav-item nav-link">About</a>
                <a href= "plantdetails.php"class="nav-item nav-link active">Instruction</a>
                <a href= "products.php" class="nav-item nav-link">Product</a>
               
                <a href="contact.html" class="nav-item nav-link">Contact</a>
            </div>
        </div>
    </nav>
    
</head>
<br>
<body>
    <div class="container">
        <?php
        session_start();

        if (!isset($_SESSION['id'])) {
            header("Location: login1.php");
            exit();
        }


        // Database connection
        require 'connection.php';
    
        if (isset($_GET['id'])) {
            $plantID = $_GET['id'];
    
            $sql = "SELECT * FROM plant WHERE PlantID = $plantID";
            $result = $conn->query($sql);
    
            if ($result->num_rows > 0) {
                $row = $result->fetch_assoc();
                   $image = $row['image'];
                echo '<div class="row">';
                echo '<div class="col-md-6">';
                echo '<div class="card border-primary">';
                echo '<div class="card-body">';
               
                echo '<h2>' . $row['Name'] . ' Details:</h2>';
           
                //echo '<img src="' . $image . '" alt="' . $row['Name'] . '" style="max-width: 100px;">';
                
                echo '<img src="' . $row['image'] . '" alt="' . $row['Name'] . '" style="max-width: 100px;">';
                echo '<p><strong>Description:</strong> <span style="color: orange;">' . $row['Description'] . '</span></p>';
                echo '<p><strong>Temperature:</strong> <span style="color: orange;">' . $row['Temprature'] . ' C</span></p>';
                echo '<p><strong>Amount of Fertilize per plant:</strong> <span style="color: orange;">' . $row['Amountoffertilize'] . ' g</span></p>';
                echo '<p><strong>Amount of Water per plant:</strong> <span style="color: orange;">' . $row['Amountofwater'] . ' ml</span></p>';
 
                echo '</div>';
                echo '</div>';
                echo '</div>';
    
                echo '<div class="col-md-6">';
                echo '<div class="card border-primary">';
                echo '<div class="card-body">';
                echo '<h3>Calculate Plant Growth:</h3>';
                echo '<form action="" method="GET">';
                echo '<div class="form-group">';
                echo '<label for="length">Length:</label>';
                echo '<input type="number" class="form-control" id="length" name="length"  value="1" min="1" required style="color: orange;">';
                echo '</div>';
                echo '<div class="form-group">';
                echo '<label for="width">Width:</label>';
                echo '<input type="number" class="form-control" id="width" name="width"  value="1" min="1" required style="color: orange;">';
                echo '</div>';
                echo '<input type="hidden" name="id" value="' . $plantID . '">';
               
                echo '<button type="submit" class="btn btn-primary">Calculate</button>';
                
                echo '</form>';
                echo '</div>';
                echo '</div>';
                echo '</div>';
                echo '</div>'; // Close row
           echo '<br>';
                if (isset($_GET['length']) && isset($_GET['width'])) {
                    $area = $_GET['length'] * $_GET['width'];
                    $APOP = intval($row['APOP']); 
                    echo '<div class="row">';
                    echo '<div class="col-md-6">';
                    echo '<div class="card border-primary">';
                    echo '<div class="card-body">';
                    echo '<h3>Area Information:</h3>';
                    echo '<p><strong>Length:</strong> <span style="color: orange;">' . $_GET['length'] . '</span></p>';
                    echo '<p><strong>Width:</strong> <span style="color: orange;">' . $_GET['width'] . '</span></p>';
                    echo '<p><strong>Area:</strong> <span style="color: orange;">' . $area . ' square units</span></p>';

                    echo '</div>'; 
                    echo '</div>'; 
                    echo '</div>'; 
                    if ($APOP != 0) {
                        $number_of_Plant = $area / $APOP;
                        $water_per_plants = $row['Amountofwater'] * $number_of_Plant;
                        $fertilizer_per_plants = $row['Amountoffertilize'] * $number_of_Plant;
                        
                        echo '<div class="col-md-6">';
                        echo '<div class="card border-primary">';
                        echo '<div class="card-body">';
                        echo '<h3>Plant Growth Information:</h3>';
                        echo '<p><strong>Number of Plants that can grow in the area:</strong> <span style="color: orange;">' . round($number_of_Plant) . ' plants</span></p>';
                        echo '<p><strong>Water requirement for plants per one Time:</strong> <span style="color: orange;">' . $water_per_plants . ' ml  /' . $water_per_plants / 1000 . ' liter </span></p>';
                        echo '<p><strong>Water requirement for plants per Month Time(Per Day Two Times):</strong> <span style="color: orange;">' . $water_per_plants*2*30 . ' ml  /' . $water_per_plants*2*30 / 1000 . ' liter </span></p>';
                        echo '<p><strong>Fertilizer requirement for plants one time:</strong> <span style="color: orange;">' . $fertilizer_per_plants . ' g  /' . $fertilizer_per_plants / 1000 . ' Kg</span></p>';
                        echo '</div>'; 
                        echo '</div>'; 
                        echo '</div>'; 
                    }
                    echo '</div>'; // Close row
                    '" style="max-width: 100px;">';
                } 
            } else {
                echo "<p>Plant details not found.</p>";
            }
        } else {
            echo "<p>Invalid request.</p>";
        }
        
        // Close database connection
        $conn->close();
        ?>
    </div>
    

        <!-- <p><a href="userdashboard.php">Back to Dashboard</a></p> -->
    </div>
</body>
</html>
