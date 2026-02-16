<?php
require_once 'config.php';
require_once 'includes/Database.php';
require_once 'includes/Security.php';
require_once 'includes/Helper.php';

session_start();

if (!isset($_SESSION['id'])) {
    Helper::redirect('Login1.php', 'Please login to change your password.');
}

// Verify CSRF token if available
if (isset($_POST['csrf_token']) && !Security::verifyCSRFToken($_POST['csrf_token'])) {
    Helper::redirect('settings1.php', 'Invalid security token. Please try again.');
}

if (!isset($_POST['oldPassword']) || !isset($_POST['newPassword'])) {
    Helper::redirect('settings1.php', 'Please fill in all password fields.');
}

$old_password = $_POST['oldPassword'];
$new_password = $_POST['newPassword'];
$user_id = (int)$_SESSION['id'];

// Validate new password
if (strlen($new_password) < PASSWORD_MIN_LENGTH) {
    Helper::redirect('settings1.php', 'New password must be at least ' . PASSWORD_MIN_LENGTH . ' characters.');
}

$db = Database::getInstance();

// Get current password from database
$user = $db->getRow(
    "SELECT password FROM user WHERE id = ?",
    'i',
    [$user_id]
);

if (!$user) {
    Helper::redirect('settings1.php', 'User not found.');
}

$hashed_password = $user['password'];

// Verify old password
$passwordValid = false;

// Check if password is hashed (new system) or MD5 (old system for migration)
if (password_verify($old_password, $hashed_password)) {
    // New bcrypt hash
    $passwordValid = true;
} elseif (strlen($hashed_password) == 32 && md5(md5($old_password)) === $hashed_password) {
    // Old MD5 hash - migrate to bcrypt
    $passwordValid = true;
}

if ($passwordValid) {
    // Hash the new password
    $new_password_hashed = Security::hashPassword($new_password);
    
    // Update password in the database
    $result = $db->execute(
        "UPDATE user SET password = ? WHERE id = ?",
        'si',
        [$new_password_hashed, $user_id]
    );
    
    if ($result) {
        Helper::redirect('settings1.php', 'Your password has been updated successfully.');
    } else {
        Helper::redirect('settings1.php', 'Error updating password. Please try again.');
    }
} else {
    Helper::redirect('settings1.php', 'Wrong password! Please enter your current password correctly.');
}
?>
