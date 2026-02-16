<?php
/**
 * Create Default Admin Account
 * Run this file once to create the default admin account
 * Delete this file after use for security
 */

require_once 'config.php';
require_once 'includes/Database.php';
require_once 'includes/Security.php';

// Admin credentials
$adminName = 'System Administrator';
$adminEmail = 'admin@tfbf.com';
$adminPassword = 'admin123';

try {
    $db = Database::getInstance();
    
    // Check if admin already exists
    $existing = $db->getRow(
        "SELECT AdminID FROM admin WHERE Email = ?",
        's',
        [$adminEmail]
    );
    
    if ($existing) {
        echo "<h2>Admin account already exists!</h2>";
        echo "<p>Email: <strong>$adminEmail</strong></p>";
        echo "<p>If you want to reset the password, please update it manually in the database.</p>";
        echo "<p><a href='Adminlogin.php'>Go to Admin Login</a></p>";
    } else {
        // Hash password
        $hashedPassword = Security::hashPassword($adminPassword);
        
        // Insert admin
        $result = $db->execute(
            "INSERT INTO admin (Name, Email, password) VALUES (?, ?, ?)",
            'sss',
            [$adminName, $adminEmail, $hashedPassword]
        );
        
        if ($result) {
            echo "<h2 style='color: green;'>Admin account created successfully!</h2>";
            echo "<div style='background: #f0f0f0; padding: 20px; border-radius: 8px; margin: 20px 0;'>";
            echo "<h3>Login Credentials:</h3>";
            echo "<p><strong>Email:</strong> $adminEmail</p>";
            echo "<p><strong>Password:</strong> $adminPassword</p>";
            echo "<p style='color: red;'><strong>⚠️ IMPORTANT:</strong> Please change this password after first login!</p>";
            echo "</div>";
            echo "<p><a href='Adminlogin.php' style='display: inline-block; padding: 10px 20px; background: #34AD54; color: white; text-decoration: none; border-radius: 5px;'>Go to Admin Login</a></p>";
            echo "<p style='color: red; margin-top: 20px;'><strong>⚠️ SECURITY:</strong> Delete this file (create_admin.php) after use!</p>";
        } else {
            echo "<h2 style='color: red;'>Error creating admin account!</h2>";
            echo "<p>Please check your database connection and try again.</p>";
        }
    }
} catch (Exception $e) {
    echo "<h2 style='color: red;'>Error: " . htmlspecialchars($e->getMessage()) . "</h2>";
    echo "<p>Please check your database connection and configuration.</p>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Admin Account</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 600px;
            margin: 50px auto;
            padding: 20px;
            background: #f5f5f5;
        }
        h2 {
            color: #333;
        }
    </style>
</head>
<body>
</body>
</html>

