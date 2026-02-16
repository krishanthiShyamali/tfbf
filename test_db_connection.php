<?php
/**
 * Database Connection Test Script
 * Use this to diagnose database connection issues
 */

require_once 'config.php';

echo "<h2>Database Connection Test</h2>";
echo "<hr>";

// Test 1: Check if MySQL extension is loaded
echo "<h3>1. PHP MySQL Extension Check</h3>";
if (extension_loaded('mysqli')) {
    echo "✅ <strong>mysqli extension is loaded</strong><br>";
} else {
    echo "❌ <strong>mysqli extension is NOT loaded</strong><br>";
    echo "Please enable mysqli extension in php.ini<br>";
}

// Test 2: Check configuration constants
echo "<h3>2. Configuration Constants</h3>";
echo "DB_HOST: " . (defined('DB_HOST') ? DB_HOST : 'NOT DEFINED') . "<br>";
echo "DB_USER: " . (defined('DB_USER') ? DB_USER : 'NOT DEFINED') . "<br>";
echo "DB_PASS: " . (defined('DB_PASS') ? (DB_PASS === '' ? '(empty)' : '***') : 'NOT DEFINED') . "<br>";
echo "DB_NAME: " . (defined('DB_NAME') ? DB_NAME : 'NOT DEFINED') . "<br>";

// Test 3: Try to connect to MySQL server (without database)
echo "<h3>3. MySQL Server Connection Test</h3>";
$testConnection = @new mysqli(DB_HOST, DB_USER, DB_PASS);
if ($testConnection->connect_error) {
    echo "❌ <strong>Cannot connect to MySQL server</strong><br>";
    echo "Error: " . $testConnection->connect_error . "<br>";
    echo "<br><strong>Possible solutions:</strong><br>";
    echo "1. Make sure XAMPP MySQL service is running<br>";
    echo "   - Open XAMPP Control Panel<br>";
    echo "   - Click 'Start' next to MySQL<br>";
    echo "2. Check if MySQL is running on port 3306<br>";
    echo "3. Verify DB_HOST, DB_USER, and DB_PASS in config.php<br>";
} else {
    echo "✅ <strong>Successfully connected to MySQL server</strong><br>";
    
    // Test 4: Check if database exists
    echo "<h3>4. Database Existence Check</h3>";
    $result = $testConnection->query("SHOW DATABASES LIKE '" . DB_NAME . "'");
    if ($result && $result->num_rows > 0) {
        echo "✅ <strong>Database '" . DB_NAME . "' exists</strong><br>";
        
        // Test 5: Try to connect to the database
        echo "<h3>5. Database Connection Test</h3>";
        $dbConnection = @new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        if ($dbConnection->connect_error) {
            echo "❌ <strong>Cannot connect to database '" . DB_NAME . "'</strong><br>";
            echo "Error: " . $dbConnection->connect_error . "<br>";
        } else {
            echo "✅ <strong>Successfully connected to database '" . DB_NAME . "'</strong><br>";
            
            // Test 6: Check for required tables
            echo "<h3>6. Required Tables Check</h3>";
            $requiredTables = ['user', 'market', 'users_items', 'admin'];
            $dbConnection->select_db(DB_NAME);
            $result = $dbConnection->query("SHOW TABLES");
            $existingTables = [];
            if ($result) {
                while ($row = $result->fetch_array()) {
                    $existingTables[] = $row[0];
                }
            }
            
            foreach ($requiredTables as $table) {
                if (in_array($table, $existingTables)) {
                    echo "✅ Table '<strong>$table</strong>' exists<br>";
                } else {
                    echo "⚠️ Table '<strong>$table</strong>' does NOT exist<br>";
                }
            }
            
            $dbConnection->close();
        }
    } else {
        echo "❌ <strong>Database '" . DB_NAME . "' does NOT exist</strong><br>";
        echo "<br><strong>Solution:</strong><br>";
        echo "1. Open phpMyAdmin (http://localhost/phpmyadmin)<br>";
        echo "2. Click 'New' to create a new database<br>";
        echo "3. Name it '<strong>" . DB_NAME . "</strong>'<br>";
        echo "4. Select 'utf8mb4_general_ci' as collation<br>";
        echo "5. Click 'Create'<br>";
        echo "<br>Or run this SQL in phpMyAdmin:<br>";
        echo "<code>CREATE DATABASE IF NOT EXISTS `" . DB_NAME . "` CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;</code><br>";
    }
    $testConnection->close();
}

echo "<hr>";
echo "<h3>Next Steps</h3>";
echo "If all tests pass, your database connection should work.<br>";
echo "If not, follow the solutions provided above.<br>";
?>

