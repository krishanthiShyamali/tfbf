<?php
/**
 * Helper Class
 * Utility functions for the application
 */
class Helper {
    
    /**
     * Redirect with flash message
     * @param string $url URL to redirect to
     * @param string $message Flash message
     */
    public static function redirect($url, $message = '') {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        if (!empty($message)) {
            $_SESSION['flash_message'] = $message;
            
            // Determine message type based on message content
            if (stripos($message, 'error') !== false || 
                stripos($message, 'failed') !== false || 
                stripos($message, 'invalid') !== false ||
                stripos($message, 'wrong') !== false) {
                $_SESSION['flash_message_type'] = 'danger';
            } elseif (stripos($message, 'success') !== false || 
                      stripos($message, 'welcome') !== false ||
                      stripos($message, 'updated') !== false ||
                      stripos($message, 'deleted') !== false) {
                $_SESSION['flash_message_type'] = 'success';
            } else {
                $_SESSION['flash_message_type'] = 'info';
            }
        }
        
        header('Location: ' . $url);
        exit;
    }
    
    /**
     * Get cart count for user
     * @param int $userId User ID
     * @return int Cart item count
     */
    public static function getCartCount($userId) {
        $db = Database::getInstance();
        $result = $db->getRow(
            "SELECT COUNT(*) as count FROM users_items WHERE user_id = ? AND status = 'Added to cart'",
            'i',
            [$userId]
        );
        
        return $result['count'] ?? 0;
    }
    
    /**
     * Format currency
     * @param float $amount Amount to format
     * @param string $currency Currency symbol
     * @return string Formatted currency string
     */
    public static function formatCurrency($amount, $currency = 'Rs. ') {
        return $currency . number_format($amount, 2);
    }
    
    /**
     * Display flash message if exists
     * @return void
     */
    public static function displayFlashMessage() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        if (isset($_SESSION['flash_message'])) {
            $message = $_SESSION['flash_message'];
            $messageType = $_SESSION['flash_message_type'] ?? 'info';
            
            unset($_SESSION['flash_message']);
            unset($_SESSION['flash_message_type']);
            
            echo '<div class="alert alert-' . htmlspecialchars($messageType) . ' alert-dismissible fade show" role="alert">';
            echo htmlspecialchars($message);
            echo '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>';
            echo '</div>';
        }
    }
    
    /**
     * Format date
     * @param string $date Date string
     * @param string $format Date format (default: 'F j, Y')
     * @return string Formatted date
     */
    public static function formatDate($date, $format = 'F j, Y') {
        if (empty($date)) {
            return '';
        }
        return date($format, strtotime($date));
    }
}
?>

