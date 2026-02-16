<?php
    session_start();
    session_unset();
    session_destroy();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>TFBF - The Farmers't Best Friend</title>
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
                    
                    
                    <a class="btn btn-primary btn-square rounded-circle me-2" href="Login1.php" title="Login"><i class="bi bi-door-open"></i></a>
                    <a class="btn btn-primary btn-square rounded-circle me-2" href="signup.php" title="SignUp"><i class="bi bi-person-square"></i></a>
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
            <div class="navbar-nav mx-auto py-0">
                <a href="index.html" class="nav-item nav-link">Home</a>
                <a href="about.html" class="nav-item nav-link">About</a>
                <a href= "logout.php"class="nav-item nav-link active">Log Out</a>
                <a href= "products.php" class="nav-item nav-link">Product</a>
               
                <a href="contact.html" class="nav-item nav-link">Contact</a>
            </div>
        </div>
    </nav>
 
    
        <div>
            <?php
                require 'header_enhanced.php';
            ?>
            <br>
            <div class="container">
                <div class="row">
                    <div class="col-xs-6">
                        <div class="panel panel-primary">
                            <div class="panel-heading"></div>
                            <div class="panel-body">
                            <center>
                                <p>You have been logged out. <a href="Login1.php">Login again.</a></p>
                            </center>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
        </div>
    </body>
</html>
