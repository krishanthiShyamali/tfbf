<?php
/**
 * Auto Database Setup Script
 * This script will create the database and tables automatically
 * Run this once: http://localhost/TFBF/TFBF/setup_database.php
 */

require_once 'config.php';

// Set error display for setup
ini_set('display_errors', 1);
error_reporting(E_ALL);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Database Setup - TFBF</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
            margin: 50px auto;
            padding: 20px;
            background: #f5f5f5;
        }
        .container {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        h1 {
            color: #34AD54;
            border-bottom: 3px solid #34AD54;
            padding-bottom: 10px;
        }
        .success {
            background: #d4edda;
            color: #155724;
            padding: 15px;
            border-radius: 5px;
            margin: 10px 0;
            border-left: 4px solid #28a745;
        }
        .error {
            background: #f8d7da;
            color: #721c24;
            padding: 15px;
            border-radius: 5px;
            margin: 10px 0;
            border-left: 4px solid #dc3545;
        }
        .info {
            background: #d1ecf1;
            color: #0c5460;
            padding: 15px;
            border-radius: 5px;
            margin: 10px 0;
            border-left: 4px solid #17a2b8;
        }
        .step {
            margin: 20px 0;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 5px;
        }
        .step-number {
            display: inline-block;
            background: #34AD54;
            color: white;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            text-align: center;
            line-height: 30px;
            margin-right: 10px;
            font-weight: bold;
        }
        code {
            background: #f4f4f4;
            padding: 2px 6px;
            border-radius: 3px;
            font-family: 'Courier New', monospace;
        }
        .btn {
            display: inline-block;
            padding: 10px 20px;
            background: #34AD54;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin-top: 20px;
        }
        .btn:hover {
            background: #2d8f47;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔧 Database Auto-Setup</h1>
        
        <?php
        $errors = [];
        $success = [];
        
        // Step 1: Check MySQL connection
        echo '<div class="step">';
        echo '<span class="step-number">1</span>';
        echo '<strong>Checking MySQL Server Connection...</strong><br>';
        
        $serverConnection = @new mysqli(DB_HOST, DB_USER, DB_PASS);
        
        if ($serverConnection->connect_error) {
            $errors[] = "Cannot connect to MySQL server: " . $serverConnection->connect_error;
            echo '<div class="error">❌ MySQL server connection failed!</div>';
            echo '<p><strong>Solution:</strong> Open XAMPP Control Panel and start MySQL service.</p>';
        } else {
            $success[] = "MySQL server connection successful";
            echo '<div class="success">✅ MySQL server is running</div>';
        }
        echo '</div>';
        
        // Step 2: Create database if it doesn't exist
        if (empty($errors)) {
            echo '<div class="step">';
            echo '<span class="step-number">2</span>';
            echo '<strong>Checking/Creating Database...</strong><br>';
            
            $result = $serverConnection->query("SHOW DATABASES LIKE '" . DB_NAME . "'");
            if ($result && $result->num_rows > 0) {
                $success[] = "Database '" . DB_NAME . "' already exists";
                echo '<div class="info">ℹ️ Database <code>' . DB_NAME . '</code> already exists</div>';
            } else {
                if ($serverConnection->query("CREATE DATABASE IF NOT EXISTS `" . DB_NAME . "` CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci")) {
                    $success[] = "Database '" . DB_NAME . "' created successfully";
                    echo '<div class="success">✅ Database <code>' . DB_NAME . '</code> created successfully</div>';
                } else {
                    $errors[] = "Failed to create database: " . $serverConnection->error;
                    echo '<div class="error">❌ Failed to create database: ' . $serverConnection->error . '</div>';
                }
            }
            echo '</div>';
        }
        
        // Step 3: Create tables
        if (empty($errors)) {
            echo '<div class="step">';
            echo '<span class="step-number">3</span>';
            echo '<strong>Creating Tables...</strong><br>';
            
            $dbConnection = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
            if ($dbConnection->connect_error) {
                $errors[] = "Cannot connect to database: " . $dbConnection->connect_error;
                echo '<div class="error">❌ Cannot connect to database</div>';
            } else {
                $dbConnection->set_charset("utf8mb4");
                
                // Read and execute SQL file
                $sqlFile = __DIR__ . '/database_setup.sql';
                if (file_exists($sqlFile)) {
                    $sql = file_get_contents($sqlFile);
                    // Remove CREATE DATABASE and USE statements (already done)
                    $sql = preg_replace('/CREATE DATABASE.*?;/is', '', $sql);
                    $sql = preg_replace('/USE.*?;/is', '', $sql);
                    
                    // Execute SQL statements
                    $statements = array_filter(array_map('trim', explode(';', $sql)));
                    $tablesCreated = 0;
                    
                    foreach ($statements as $statement) {
                        if (!empty($statement) && stripos($statement, 'CREATE') !== false) {
                            if ($dbConnection->query($statement)) {
                                $tablesCreated++;
                            } else {
                                // Ignore "table already exists" errors
                                if (stripos($dbConnection->error, 'already exists') === false) {
                                    echo '<div class="info">⚠️ ' . $dbConnection->error . '</div>';
                                }
                            }
                        }
                    }
                    
                    if ($tablesCreated > 0) {
                        $success[] = "Created/verified $tablesCreated tables";
                        echo '<div class="success">✅ Tables created/verified successfully</div>';
                    } else {
                        echo '<div class="info">ℹ️ All tables already exist</div>';
                    }
                } else {
                    // Create tables manually if SQL file doesn't exist
                    $tables = [
                        "CREATE TABLE IF NOT EXISTS `user` (
                          `id` INT AUTO_INCREMENT PRIMARY KEY,
                          `name` VARCHAR(100) NOT NULL,
                          `email` VARCHAR(100) UNIQUE NOT NULL,
                          `password` VARCHAR(255) NOT NULL,
                          `contact` VARCHAR(20) NOT NULL,
                          `city` VARCHAR(100) NOT NULL,
                          `address` TEXT NOT NULL,
                          `profile_image` VARCHAR(255) NULL,
                          `bio` TEXT NULL,
                          `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                          `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                          INDEX `idx_email` (`email`)
                        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",
                        
                        "CREATE TABLE IF NOT EXISTS `admin` (
                          `AdminID` INT AUTO_INCREMENT PRIMARY KEY,
                          `Name` VARCHAR(100) NOT NULL,
                          `Email` VARCHAR(100) UNIQUE NOT NULL,
                          `password` VARCHAR(255) NOT NULL,
                          `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                          INDEX `idx_email` (`Email`)
                        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",
                        
                        "CREATE TABLE IF NOT EXISTS `market` (
                          `item_code` INT AUTO_INCREMENT PRIMARY KEY,
                          `item_name` VARCHAR(255) NOT NULL,
                          `quantity` INT NOT NULL DEFAULT 0,
                          `price` DECIMAL(10,2) NOT NULL,
                          `image` VARCHAR(255) NULL,
                          `user_id` INT NOT NULL,
                          `category` VARCHAR(100) NULL,
                          `rating` DECIMAL(3,2) DEFAULT 0.00,
                          `review_count` INT DEFAULT 0,
                          `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                          FOREIGN KEY (`user_id`) REFERENCES `user`(`id`) ON DELETE CASCADE,
                          INDEX `idx_user` (`user_id`),
                          INDEX `idx_category` (`category`)
                        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",
                        
                        "CREATE TABLE IF NOT EXISTS `users_items` (
                          `id` INT AUTO_INCREMENT PRIMARY KEY,
                          `user_id` INT NOT NULL,
                          `item_id` INT NOT NULL,
                          `status` VARCHAR(50) DEFAULT 'Added to cart',
                          `quantity` INT NOT NULL DEFAULT 1,
                          `order_id` VARCHAR(50) NULL,
                          `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                          FOREIGN KEY (`user_id`) REFERENCES `user`(`id`) ON DELETE CASCADE,
                          FOREIGN KEY (`item_id`) REFERENCES `market`(`item_code`) ON DELETE CASCADE,
                          INDEX `idx_user` (`user_id`),
                          INDEX `idx_item` (`item_id`),
                          INDEX `idx_status` (`status`)
                        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4"
                    ];
                    
                    $tablesCreated = 0;
                    foreach ($tables as $tableSql) {
                        if ($dbConnection->query($tableSql)) {
                            $tablesCreated++;
                        }
                    }
                    
                    if ($tablesCreated > 0) {
                        $success[] = "Created $tablesCreated core tables";
                        echo '<div class="success">✅ Core tables created successfully</div>';
                    } else {
                        echo '<div class="info">ℹ️ All tables already exist</div>';
                    }
                }
                
                $dbConnection->close();
            }
            echo '</div>';
        }
        
        // Summary
        echo '<div class="step">';
        echo '<h2>📊 Setup Summary</h2>';
        
        if (empty($errors)) {
            echo '<div class="success">';
            echo '<strong>✅ Setup Completed Successfully!</strong><br>';
            echo '<ul>';
            foreach ($success as $msg) {
                echo '<li>' . htmlspecialchars($msg) . '</li>';
            }
            echo '</ul>';
            echo '</div>';
            echo '<p><a href="products.php" class="btn">Go to Products Page</a></p>';
            echo '<p><a href="test_db_connection.php" class="btn">Test Database Connection</a></p>';
        } else {
            echo '<div class="error">';
            echo '<strong>❌ Setup Failed</strong><br>';
            echo '<ul>';
            foreach ($errors as $error) {
                echo '<li>' . htmlspecialchars($error) . '</li>';
            }
            echo '</ul>';
            echo '</div>';
            echo '<p><a href="test_db_connection.php" class="btn">Run Diagnostic Tool</a></p>';
        }
        echo '</div>';
        
        if (!empty($serverConnection) && !$serverConnection->connect_error) {
            $serverConnection->close();
        }
        ?>
    </div>
</body>
</html>

