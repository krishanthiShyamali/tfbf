<?php
require_once 'config.php';
require_once 'includes/Database.php';
require_once 'includes/Security.php';
require_once 'includes/Helper.php';

session_start();
Security::requireAdmin('Adminlogin.php');

$db = Database::getInstance();
$admin_id = (int)$_SESSION['userID'];

// Handle approve action
if (isset($_GET['approve']) && isset($_GET['id'])) {
    $post_id = (int)$_GET['id'];
    
    // Get post details
    $post = $db->getRow(
        "SELECT bp.*, u.name as author_name, u.email as author_email 
         FROM blog_posts bp 
         INNER JOIN user u ON u.id = bp.author_id 
         WHERE bp.post_id = ?",
        'i',
        [$post_id]
    );
    
    if ($post) {
        // Update status to published
        $result = $db->execute(
            "UPDATE blog_posts SET status = 'published' WHERE post_id = ?",
            'i',
            [$post_id]
        );
        
        if ($result !== false) {
            // Create notification for user
            try {
                $db->execute(
                    "INSERT INTO notifications (user_id, type, title, message) VALUES (?, 'blog_approved', ?, ?)",
                    'iss',
                    [
                        $post['author_id'],
                        'Blog Post Approved',
                        'Your blog post "' . Security::escape($post['title']) . '" has been approved and published!'
                    ]
                );
            } catch (Exception $e) {
                // Ignore notification errors if table doesn't exist
                error_log("Notification creation failed: " . $e->getMessage());
            }
            
            Helper::redirect('admin_blog.php?filter=pending', 'Post approved and published successfully!');
        } else {
            Helper::redirect('admin_blog.php?filter=pending', 'Error approving post. Please try again.');
        }
    } else {
        Helper::redirect('admin_blog.php', 'Post not found.');
    }
}

// Handle reject action
if (isset($_GET['reject']) && isset($_GET['id'])) {
    $post_id = (int)$_GET['id'];
    $rejection_reason = isset($_POST['rejection_reason']) ? Security::sanitize($_POST['rejection_reason']) : 
                       (isset($_GET['reason']) ? Security::sanitize($_GET['reason']) : '');
    
    // Get post details
    $post = $db->getRow(
        "SELECT bp.*, u.name as author_name, u.email as author_email 
         FROM blog_posts bp 
         INNER JOIN user u ON u.id = bp.author_id 
         WHERE bp.post_id = ?",
        'i',
        [$post_id]
    );
    
    if ($post) {
        // Update status to rejected
        $result = $db->execute(
            "UPDATE blog_posts SET status = 'rejected' WHERE post_id = ?",
            'i',
            [$post_id]
        );
        
        if ($result !== false) {
            // Create notification for user
            try {
                $message = 'Your blog post "' . Security::escape($post['title']) . '" has been rejected.';
                if (!empty($rejection_reason)) {
                    $message .= ' Reason: ' . Security::escape($rejection_reason);
                }
                
                $db->execute(
                    "INSERT INTO notifications (user_id, type, title, message) VALUES (?, 'blog_rejected', ?, ?)",
                    'iss',
                    [
                        $post['author_id'],
                        'Blog Post Rejected',
                        $message
                    ]
                );
            } catch (Exception $e) {
                // Ignore notification errors if table doesn't exist
                error_log("Notification creation failed: " . $e->getMessage());
            }
            
            Helper::redirect('admin_blog.php?filter=pending', 'Post rejected successfully.');
        } else {
            Helper::redirect('admin_blog.php?filter=pending', 'Error rejecting post. Please try again.');
        }
    } else {
        Helper::redirect('admin_blog.php', 'Post not found.');
    }
}

// If no action specified, redirect
Helper::redirect('admin_blog.php');
?>
