<?php
require_once 'config.php';
require_once 'includes/Database.php';
require_once 'includes/Security.php';
require_once 'includes/Helper.php';

session_start();
Security::requireLogin('Login1.php');

$user_id = (int)$_SESSION['id'];
$db = Database::getInstance();

// Mark as read
if (isset($_GET['read']) && isset($_GET['id'])) {
    $notif_id = (int)$_GET['id'];
    $db->execute(
        "UPDATE notifications SET `read` = 1 WHERE notification_id = ? AND user_id = ?",
        'ii',
        [$notif_id, $user_id]
    );
    Helper::redirect('notifications.php', 'Notification marked as read.');
}

// Mark all as read
if (isset($_GET['read_all'])) {
    $db->execute(
        "UPDATE notifications SET `read` = 1 WHERE user_id = ?",
        'i',
        [$user_id]
    );
    Helper::redirect('notifications.php', 'All notifications marked as read.');
}

// Delete notification
if (isset($_GET['delete']) && isset($_GET['id'])) {
    $notif_id = (int)$_GET['id'];
    $db->execute(
        "DELETE FROM notifications WHERE notification_id = ? AND user_id = ?",
        'ii',
        [$notif_id, $user_id]
    );
    Helper::redirect('notifications.php', 'Notification deleted.');
}

// Get all notifications
$notifications = $db->getRows(
    "SELECT * FROM notifications WHERE user_id = ? ORDER BY created_at DESC",
    'i',
    [$user_id]
);

$unreadCount = $db->getRow(
    "SELECT COUNT(*) as count FROM notifications WHERE user_id = ? AND `read` = 0",
    'i',
    [$user_id]
)['count'] ?? 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Notifications - <?php echo SITE_NAME; ?></title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <link href="img/favicon.ico" rel="icon">
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body>
    <?php include 'header_enhanced.php'; ?>
    
    <div class="container mb-5 mt-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="bi bi-bell"></i> Notifications</h2>
            <?php if ($unreadCount > 0): ?>
                <a href="notifications.php?read_all=1" class="btn btn-primary">
                    Mark All as Read
                </a>
            <?php endif; ?>
        </div>
        
        <?php Helper::displayFlashMessage(); ?>
        
        <?php if (empty($notifications)): ?>
            <div class="text-center py-5">
                <i class="bi bi-bell-slash display-1 text-muted"></i>
                <h3 class="mt-3">No notifications</h3>
                <p class="text-muted">You're all caught up!</p>
            </div>
        <?php else: ?>
            <div class="list-group">
                <?php foreach ($notifications as $notif): ?>
                    <div class="list-group-item <?php echo $notif['read'] ? '' : 'list-group-item-primary'; ?>">
                        <div class="d-flex w-100 justify-content-between align-items-start">
                            <div class="flex-grow-1">
                                <h6 class="mb-1">
                                    <?php if (!$notif['read']): ?>
                                        <span class="badge bg-danger">New</span>
                                    <?php endif; ?>
                                    <?php echo Security::escape($notif['title']); ?>
                                </h6>
                                <p class="mb-1"><?php echo Security::escape($notif['message']); ?></p>
                                <small class="text-muted"><?php echo Helper::formatDate($notif['created_at'], 'F j, Y g:i A'); ?></small>
                            </div>
                            <div class="ms-3">
                                <?php if (!$notif['read']): ?>
                                    <a href="notifications.php?read=1&id=<?php echo $notif['notification_id']; ?>" 
                                       class="btn btn-sm btn-outline-primary">Mark Read</a>
                                <?php endif; ?>
                                <a href="notifications.php?delete=1&id=<?php echo $notif['notification_id']; ?>" 
                                   class="btn btn-sm btn-outline-danger"
                                   onclick="return confirm('Delete this notification?')">Delete</a>
                            </div>
                        </div>
                        <?php if (!empty($notif['link'])): ?>
                            <div class="mt-2">
                                <a href="<?php echo Security::escape($notif['link']); ?>" class="btn btn-sm btn-primary">View Details</a>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>