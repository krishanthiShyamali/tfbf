<?php
require_once 'config.php';
require_once 'includes/Database.php';
require_once 'includes/Security.php';
require_once 'includes/Helper.php';

session_start();

// Verify CSRF token if available
if (isset($_POST['csrf_token']) && !Security::verifyCSRFToken($_POST['csrf_token'])) {
    Helper::redirect('Login1.php', 'Invalid security token. Please try again.');
}

// Validate input
if (!isset($_POST['email']) || !isset($_POST['password'])) {
    Helper::redirect('Login1.php', 'Please fill in all fields.');
}

$email = Security::sanitize($_POST['email']);
$password = $_POST['password'];

// Validate email
if (!Security::validateEmail($email)) {
    Helper::redirect('Login1.php', 'Invalid email format.');
}

// Validate password length
if (strlen($password) < PASSWORD_MIN_LENGTH) {
    Helper::redirect('Login1.php', 'Password must be at least ' . PASSWORD_MIN_LENGTH . ' characters.');
}

// Authenticate user
$db = Database::getInstance();
$user = $db->getRow(
    "SELECT id, email, password, name FROM user WHERE email = ?",
    's',
    [$email]
);

if ($user) {
    // Check if password is hashed (new system) or MD5 (old system for migration)
    $passwordValid = false;
    
    if (password_verify($password, $user['password'])) {
        // New bcrypt hash
        $passwordValid = true;
    } elseif (strlen($user['password']) == 32 && md5(md5($password)) === $user['password']) {
        // Old MD5 hash - migrate to bcrypt
        $passwordValid = true;
        $newHash = Security::hashPassword($password);
        $db->execute(
            "UPDATE user SET password = ? WHERE id = ?",
            'si',
            [$newHash, $user['id']]
        );
    }
    
    if ($passwordValid) {
        // Regenerate session ID for security
        Security::regenerateSession();
        
        // Set session variables
        $_SESSION['email'] = $email;
        $_SESSION['id'] = $user['id'];
        $_SESSION['userName'] = $user['name'];
        
        // Track login analytics
        $db->execute(
            "INSERT INTO user_analytics (user_id, event_type, event_data) VALUES (?, 'login', ?)",
            'is',
            [$user['id'], json_encode(['ip' => $_SERVER['REMOTE_ADDR'] ?? ''])]
        );
        
        Helper::redirect('userdashboard.php', 'Welcome back, ' . Security::escape($user['name']) . '!');
    } else {
        Helper::redirect('Login1.php', 'Invalid email or password.');
    }
} else {
    Helper::redirect('Login1.php', 'Invalid email or password.');
}