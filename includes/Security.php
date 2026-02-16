<?php
/**
 * Security Class
 * Provides security utilities for the application
 */
class Security {
    
    /**
     * Generate CSRF token
     * @return string CSRF token
     */
    public static function generateCSRFToken() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        if (!isset($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        
        return $_SESSION['csrf_token'];
    }
    
    /**
     * Verify CSRF token
     * @param string $token Token to verify
     * @return bool True if valid, false otherwise
     */
    public static function verifyCSRFToken($token) {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        if (!isset($_SESSION['csrf_token'])) {
            return false;
        }
        
        return hash_equals($_SESSION['csrf_token'], $token);
    }
    
    /**
     * Sanitize input string
     * @param string $input Input to sanitize
     * @return string Sanitized string
     */
    public static function sanitize($input) {
        if (is_null($input)) {
            return '';
        }
        
        $input = trim($input);
        $input = stripslashes($input);
        $input = htmlspecialchars($input, ENT_QUOTES, 'UTF-8');
        return $input;
    }
    
    /**
     * Escape output for HTML
     * @param string $string String to escape
     * @return string Escaped string
     */
    public static function escape($string) {
        return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
    }
    
    /**
     * Validate email address
     * @param string $email Email to validate
     * @return bool True if valid, false otherwise
     */
    public static function validateEmail($email) {
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }
    
    /**
     * Hash password using bcrypt
     * @param string $password Password to hash
     * @return string Hashed password
     */
    public static function hashPassword($password) {
        return password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
    }
    
    /**
     * Regenerate session ID for security
     */
    public static function regenerateSession() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        session_regenerate_id(true);
    }
    
    /**
     * Require user to be logged in
     * @param string $redirectUrl URL to redirect to if not logged in
     */
    public static function requireLogin($redirectUrl = 'Login1.php') {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        if (!isset($_SESSION['id']) || !isset($_SESSION['email'])) {
            header('Location: ' . $redirectUrl);
            exit;
        }
    }
    
    /**
     * Require user to be admin
     * @param string $redirectUrl URL to redirect to if not admin
     */
    public static function requireAdmin($redirectUrl = 'Adminlogin.php') {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        if (!isset($_SESSION['userID']) || !isset($_SESSION['admin_email'])) {
            header('Location: ' . $redirectUrl);
            exit;
        }
    }
    
    /**
     * Validate file upload
     * @param array $file $_FILES array element
     * @return array ['success' => bool, 'message' => string]
     */
    public static function validateFileUpload($file) {
        // Check if file was uploaded
        if (!isset($file) || $file['error'] !== UPLOAD_ERR_OK) {
            return ['success' => false, 'message' => 'File upload error.'];
        }
        
        // Check file size (5MB max)
        $maxSize = 5 * 1024 * 1024; // 5MB
        if ($file['size'] > $maxSize) {
            return ['success' => false, 'message' => 'File size exceeds 5MB limit.'];
        }
        
        // Check MIME type
        $allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mimeType = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);
        
        if (!in_array($mimeType, $allowedTypes)) {
            return ['success' => false, 'message' => 'Invalid file type. Only images are allowed.'];
        }
        
        return ['success' => true, 'message' => 'File is valid.'];
    }
    
    /**
     * Generate secure filename
     * @param string $originalName Original filename
     * @return string Secure filename
     */
    public static function generateSecureFilename($originalName) {
        $extension = pathinfo($originalName, PATHINFO_EXTENSION);
        $extension = strtolower($extension);
        
        // Generate unique filename
        $filename = uniqid() . '_' . time() . '.' . $extension;
        
        return $filename;
    }
}
?>

