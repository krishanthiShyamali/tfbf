<?php
/**
 * Database Class
 * Secure database operations using prepared statements
 */
class Database {
    private static $instance = null;
    private $connection;
    
    private function __construct() {
        // First, try to connect to MySQL server (without database)
        $serverConnection = @new mysqli(DB_HOST, DB_USER, DB_PASS);
        
        if ($serverConnection->connect_error) {
            error_log("MySQL server connection failed: " . $serverConnection->connect_error);
            die("❌ <strong>MySQL Server Connection Failed</strong><br><br>" .
                "Error: " . $serverConnection->connect_error . "<br><br>" .
                "<strong>Solutions:</strong><br>" .
                "1. Open XAMPP Control Panel<br>" .
                "2. Make sure MySQL service is <strong>Running</strong> (click 'Start' if not)<br>" .
                "3. Check if MySQL is running on port 3306<br>" .
                "4. Verify database credentials in config.php<br><br>" .
                "<a href='test_db_connection.php'>Run Database Diagnostic Tool</a>");
        }
        
        // Check if database exists, if not try to create it
        $result = $serverConnection->query("SHOW DATABASES LIKE '" . DB_NAME . "'");
        if (!$result || $result->num_rows == 0) {
            // Database doesn't exist, try to create it
            if ($serverConnection->query("CREATE DATABASE IF NOT EXISTS `" . DB_NAME . "` CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci")) {
                error_log("Database '" . DB_NAME . "' created successfully");
            } else {
                $serverConnection->close();
                error_log("Failed to create database: " . $serverConnection->error);
                die("❌ <strong>Database '" . DB_NAME . "' does not exist</strong><br><br>" .
                    "Error: " . $serverConnection->error . "<br><br>" .
                    "<strong>Solutions:</strong><br>" .
                    "1. Open phpMyAdmin: <a href='http://localhost/phpmyadmin' target='_blank'>http://localhost/phpmyadmin</a><br>" .
                    "2. Create database manually or run the setup script<br>" .
                    "3. Import database_setup.sql file<br><br>" .
                    "<a href='test_db_connection.php'>Run Database Diagnostic Tool</a> | " .
                    "<a href='setup_database.php'>Auto Setup Database</a>");
            }
        }
        $serverConnection->close();
        
        // Now connect to the database
        $this->connection = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        
        if ($this->connection->connect_error) {
            error_log("Database connection failed: " . $this->connection->connect_error);
            die("❌ <strong>Database Connection Failed</strong><br><br>" .
                "Error: " . $this->connection->connect_error . "<br><br>" .
                "<strong>Solutions:</strong><br>" .
                "1. Check if database '" . DB_NAME . "' exists<br>" .
                "2. Verify user permissions<br>" .
                "3. Check config.php settings<br><br>" .
                "<a href='test_db_connection.php'>Run Database Diagnostic Tool</a>");
        }
        
        $this->connection->set_charset("utf8mb4");
    }
    
    /**
     * Get singleton instance
     * @return Database
     */
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    /**
     * Get database connection
     * @return mysqli
     */
    public function getConnection() {
        return $this->connection;
    }
    
    /**
     * Get single row
     * @param string $query SQL query with placeholders
     * @param string $types Parameter types (i, s, d, b)
     * @param array $params Parameters
     * @return array|null Row or null
     */
    public function getRow($query, $types = '', $params = []) {
        $stmt = $this->connection->prepare($query);
        
        if (!$stmt) {
            error_log("Prepare failed: " . $this->connection->error);
            return null;
        }
        
        if (!empty($params)) {
            $stmt->bind_param($types, ...$params);
        }
        
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        
        $stmt->close();
        return $row;
    }
    
    /**
     * Get multiple rows
     * @param string $query SQL query with placeholders
     * @param string $types Parameter types (i, s, d, b)
     * @param array $params Parameters
     * @return array Array of rows
     */
    public function getRows($query, $types = '', $params = []) {
        $stmt = $this->connection->prepare($query);
        
        if (!$stmt) {
            error_log("Prepare failed: " . $this->connection->error);
            return [];
        }
        
        if (!empty($params)) {
            $stmt->bind_param($types, ...$params);
        }
        
        $stmt->execute();
        $result = $stmt->get_result();
        $rows = [];
        
        while ($row = $result->fetch_assoc()) {
            $rows[] = $row;
        }
        
        $stmt->close();
        return $rows;
    }
    
    /**
     * Execute query (INSERT, UPDATE, DELETE)
     * @param string $query SQL query with placeholders
     * @param string $types Parameter types (i, s, d, b)
     * @param array $params Parameters
     * @return bool|int True on success, false on failure, or last insert ID for INSERT
     */
    public function execute($query, $types = '', $params = []) {
        $stmt = $this->connection->prepare($query);
        
        if (!$stmt) {
            error_log("Prepare failed: " . $this->connection->error);
            return false;
        }
        
        if (!empty($params)) {
            $stmt->bind_param($types, ...$params);
        }
        
        $result = $stmt->execute();
        
        if (!$result) {
            $stmt->close();
            return false;
        }
        
        // Check if it's an INSERT query
        if (stripos($query, 'INSERT') === 0) {
            $insertId = $this->connection->insert_id;
            $stmt->close();
            return $insertId;
        }
        
        $stmt->close();
        return true;
    }
    
    /**
     * Get last insert ID
     * @return int Last insert ID
     */
    public function lastInsertId() {
        return $this->connection->insert_id;
    }
    
    /**
     * Begin transaction
     * @return bool
     */
    public function beginTransaction() {
        return $this->connection->begin_transaction();
    }
    
    /**
     * Commit transaction
     * @return bool
     */
    public function commit() {
        return $this->connection->commit();
    }
    
    /**
     * Rollback transaction
     * @return bool
     */
    public function rollback() {
        return $this->connection->rollback();
    }
    
    /**
     * Prevent cloning
     */
    private function __clone() {}
    
    /**
     * Prevent unserialization
     */
    public function __wakeup() {
        throw new Exception("Cannot unserialize singleton");
    }
}
?>

