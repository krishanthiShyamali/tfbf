<?php
require_once 'config.php';
require_once 'includes/Database.php';
require_once 'includes/Security.php';
require_once 'includes/Helper.php';

session_start();
Security::requireLogin('Login1.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $user_id = (int)$_SESSION['id'];
    $db = Database::getInstance();
    
    if ($_POST['action'] === 'update' && isset($_POST['item_id']) && isset($_POST['quantity'])) {
        $item_id = (int)$_POST['item_id'];
        $quantity = (int)$_POST['quantity'];
        
        if ($quantity < 1) {
            echo json_encode(['success' => false, 'message' => 'Quantity must be at least 1']);
            exit;
        }
        
        // Check available stock
        $item = $db->getRow(
            "SELECT quantity FROM market WHERE item_code = ?",
            'i',
            [$item_id]
        );
        
        if (!$item || $item['quantity'] < $quantity) {
            echo json_encode(['success' => false, 'message' => 'Insufficient stock']);
            exit;
        }
        
        // Update cart item
        $result = $db->execute(
            "UPDATE users_items SET quantity = ? WHERE user_id = ? AND item_id = ? AND status = 'Added to cart'",
            'iii',
            [$quantity, $user_id, $item_id]
        );
        
        if ($result) {
            // Get updated cart total
            $cartItems = $db->getRows(
                "SELECT it.item_code, it.item_name, it.price, ut.quantity 
                 FROM users_items ut 
                 INNER JOIN market it ON it.item_code = ut.item_id 
                 WHERE ut.user_id = ? AND ut.status = 'Added to cart'",
                'i',
                [$user_id]
            );
            
            $total = 0;
            foreach ($cartItems as $cartItem) {
                $total += $cartItem['price'] * $cartItem['quantity'];
            }
            
            echo json_encode([
                'success' => true,
                'message' => 'Cart updated',
                'total' => Helper::formatCurrency($total)
            ]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Update failed']);
        }
    } elseif ($_POST['action'] === 'remove' && isset($_POST['item_id'])) {
        $item_id = (int)$_POST['item_id'];
        
        $result = $db->execute(
            "DELETE FROM users_items WHERE user_id = ? AND item_id = ? AND status = 'Added to cart'",
            'ii',
            [$user_id, $item_id]
        );
        
        if ($result) {
            echo json_encode(['success' => true, 'message' => 'Item removed from cart']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Remove failed']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
}
?>



require_once 'config.php';
require_once 'includes/Database.php';
require_once 'includes/Security.php';
require_once 'includes/Helper.php';

session_start();
Security::requireLogin('Login1.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $user_id = (int)$_SESSION['id'];
    $db = Database::getInstance();
    
    if ($_POST['action'] === 'update' && isset($_POST['item_id']) && isset($_POST['quantity'])) {
        $item_id = (int)$_POST['item_id'];
        $quantity = (int)$_POST['quantity'];
        
        if ($quantity < 1) {
            echo json_encode(['success' => false, 'message' => 'Quantity must be at least 1']);
            exit;
        }
        
        // Check available stock
        $item = $db->getRow(
            "SELECT quantity FROM market WHERE item_code = ?",
            'i',
            [$item_id]
        );
        
        if (!$item || $item['quantity'] < $quantity) {
            echo json_encode(['success' => false, 'message' => 'Insufficient stock']);
            exit;
        }
        
        // Update cart item
        $result = $db->execute(
            "UPDATE users_items SET quantity = ? WHERE user_id = ? AND item_id = ? AND status = 'Added to cart'",
            'iii',
            [$quantity, $user_id, $item_id]
        );
        
        if ($result) {
            // Get updated cart total
            $cartItems = $db->getRows(
                "SELECT it.item_code, it.item_name, it.price, ut.quantity 
                 FROM users_items ut 
                 INNER JOIN market it ON it.item_code = ut.item_id 
                 WHERE ut.user_id = ? AND ut.status = 'Added to cart'",
                'i',
                [$user_id]
            );
            
            $total = 0;
            foreach ($cartItems as $cartItem) {
                $total += $cartItem['price'] * $cartItem['quantity'];
            }
            
            echo json_encode([
                'success' => true,
                'message' => 'Cart updated',
                'total' => Helper::formatCurrency($total)
            ]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Update failed']);
        }
    } elseif ($_POST['action'] === 'remove' && isset($_POST['item_id'])) {
        $item_id = (int)$_POST['item_id'];
        
        $result = $db->execute(
            "DELETE FROM users_items WHERE user_id = ? AND item_id = ? AND status = 'Added to cart'",
            'ii',
            [$user_id, $item_id]
        );
        
        if ($result) {
            echo json_encode(['success' => true, 'message' => 'Item removed from cart']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Remove failed']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
}
?>



