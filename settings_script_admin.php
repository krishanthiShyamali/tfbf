<?php
session_start();
require 'connection.php';

if(!isset($_SESSION['userID'])){
    header('location:logoutadmin.php');
    exit(); // Add an exit to stop script execution after redirection
}

$old_password = $_POST['oldPassword'];
$new_password = $_POST['newPassword'];

$email = $_SESSION['Email'];

// Fetch the password from the database
$password_from_database_query = "SELECT Password FROM admin WHERE Email='$email'";
$password_from_database_result = mysqli_query($conn, $password_from_database_query) or die(mysqli_error($conn));
$row = mysqli_fetch_array($password_from_database_result);
$hashed_password = $row['Password'];

// Verify old password
if(password_verify($old_password, $hashed_password)){
    // Hash the new password
    $new_password_hashed = password_hash($new_password, PASSWORD_DEFAULT);

    // Update password in the database
    $update_password_query = "UPDATE admin SET Password='$new_password_hashed' WHERE Email='$email'";
    mysqli_query($conn, $update_password_query) or die(mysqli_error($conn));

    header("Location: settingsadmin.php?success=1");
    exit();
} else {
    header("Location: settingsadmin.php?error=1");
    exit();
}
?>
