<?php
// Database Configuration (XAMPP defaults)
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'tfbf');

// Application Settings
define('SITE_NAME', 'The Farmer\'s Best Friend');
define('PASSWORD_MIN_LENGTH', 6);

// File Upload Settings
define('UPLOAD_DIR', __DIR__ . '/uploads/');
define('UPLOAD_URL', 'uploads/');

// Error Reporting (hide from users, log to file)
error_reporting(E_ALL);
ini_set('display_errors', 0); // Hide errors from users
ini_set('log_errors', 1); // Log errors to file
ini_set('error_log', __DIR__ . '/logs/error.log'); // Error log location

// Session Configuration (only set if session hasn't started)
if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.cookie_httponly', 1);
    ini_set('session.use_only_cookies', 1);
    ini_set('session.cookie_secure', 0); // Set to 1 in production with HTTPS
}

// Timezone
date_default_timezone_set('Asia/Colombo');
?>
