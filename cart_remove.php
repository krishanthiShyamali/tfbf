<?php
require_once 'config.php';
require_once 'includes/Database.php';
require_once 'includes/Security.php';
require_once 'includes/Helper.php';

session_start();
Security::requireLogin('Login1.php');

if (!isset($_GET['id'])) {
    Helper::redirect('cart.php', 'Invalid request.');
}

$item_id = (int)$_GET['id'];
$user_id = (int)$_SESSION['id'];
$db = Database::getInstance();

// Get the quantity of the item from the cart
$cartItem = $db->getRow(
    "SELECT quantity FROM users_items WHERE item_id = ? AND user_id = ? AND status = 'Added to cart'",
    'ii',
    [$item_id, $user_id]
);

if ($cartItem) {
    $quantity = (int)$cartItem['quantity'];
    
    // Update the quantity in the market table (restore stock)
    $db->execute(
        "UPDATE market SET quantity = quantity + ? WHERE item_code = ?",
        'ii',
        [$quantity, $item_id]
    );
    
    // Remove item from cart
    $result = $db->execute(
        "DELETE FROM users_items WHERE user_id = ? AND item_id = ? AND status = 'Added to cart'",
        'ii',
        [$user_id, $item_id]
    );
    
    if ($result) {
        Helper::redirect('cart.php', 'Item removed from cart.');
    } else {
        Helper::redirect('cart.php', 'Error removing item from cart.');
    }
} else {
    Helper::redirect('cart.php', 'Item not found in cart.');
}
?>
