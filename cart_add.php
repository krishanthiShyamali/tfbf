<?php
require_once 'config.php';
require_once 'includes/Database.php';
require_once 'includes/Security.php';
require_once 'includes/Helper.php';

session_start();
Security::requireLogin('Login1.php');

// Verify CSRF token
if (isset($_POST['csrf_token']) && !Security::verifyCSRFToken($_POST['csrf_token'])) {
    Helper::redirect('products.php', 'Invalid security token.');
}

if (isset($_POST['submit']) && isset($_POST['id']) && isset($_POST['quantity'])) {
    $item_id = (int)$_POST['id'];
    $quantity = (int)$_POST['quantity'];
    $user_id = (int)$_SESSION['id'];
    
    // Validate quantity
    if ($quantity < 1) {
        Helper::redirect('products.php', 'Invalid quantity.');
    }
    
    $db = Database::getInstance();
    
    // Check if item exists and has enough quantity
    $item = $db->getRow(
        "SELECT item_code, item_name, quantity, price FROM market WHERE item_code = ?",
        'i',
        [$item_id]
    );
    
    if (!$item) {
        Helper::redirect('products.php', 'Product not found.');
    }
    
    if ($item['quantity'] < $quantity) {
        Helper::redirect('products.php', 'Insufficient stock. Only ' . $item['quantity'] . ' available.');
    }
    
    // Check if item already in cart
    $existing = $db->getRow(
        "SELECT id, quantity FROM users_items WHERE user_id = ? AND item_id = ? AND status = 'Added to cart'",
        'ii',
        [$user_id, $item_id]
    );
    
    if ($existing) {
        // Update quantity
        $newQuantity = $existing['quantity'] + $quantity;
        if ($newQuantity > $item['quantity']) {
            Helper::redirect('products.php', 'Cannot add more. Only ' . $item['quantity'] . ' available.');
        }
        
        $db->execute(
            "UPDATE users_items SET quantity = ? WHERE id = ?",
            'ii',
            [$newQuantity, $existing['id']]
        );
    } else {
        // Add new item to cart
        $db->execute(
            "INSERT INTO users_items (user_id, item_id, status, quantity) VALUES (?, ?, 'Added to cart', ?)",
            'iii',
            [$user_id, $item_id, $quantity]
        );
    }
    
    // Track analytics
    $db->execute(
        "INSERT INTO user_analytics (user_id, event_type, event_data) VALUES (?, 'add_to_cart', ?)",
        'is',
        [$user_id, json_encode(['item_id' => $item_id, 'quantity' => $quantity])]
    );
    
    Helper::redirect('products.php', 'Item added to cart successfully!');
} else {
    Helper::redirect('products.php', 'Invalid request.');
}
?>
