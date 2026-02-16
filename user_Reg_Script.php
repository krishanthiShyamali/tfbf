<?php
require_once 'config.php';
require_once 'includes/Database.php';
require_once 'includes/Security.php';
require_once 'includes/Helper.php';

    session_start();

// Verify CSRF token if available
if (isset($_POST['csrf_token']) && !Security::verifyCSRFToken($_POST['csrf_token'])) {
    Helper::redirect('signup.php', 'Invalid security token. Please try again.');
}

// Validate input
$required = ['name', 'email', 'password', 'contact', 'city', 'address'];
foreach ($required as $field) {
    if (!isset($_POST[$field]) || empty(trim($_POST[$field]))) {
        Helper::redirect('signup.php', 'Please fill in all required fields.');
    }
}

$name = Security::sanitize($_POST['name']);
$email = Security::sanitize($_POST['email']);
$password = $_POST['password'];
$contact = Security::sanitize($_POST['contact']);
$city = Security::sanitize($_POST['city']);
$address = Security::sanitize($_POST['address']);

// Validate email
if (!Security::validateEmail($email)) {
    Helper::redirect('signup.php', 'Invalid email format.');
}

// Validate password
if (strlen($password) < PASSWORD_MIN_LENGTH) {
    Helper::redirect('signup.php', 'Password must be at least ' . PASSWORD_MIN_LENGTH . ' characters.');
}

// Check if email already exists
$db = Database::getInstance();
$existing = $db->getRow(
    "SELECT id FROM user WHERE email = ?",
    's',
    [$email]
);

if ($existing) {
    Helper::redirect('signup.php', 'Email already exists. Please use a different email or login.');
}

// Hash password
$hashedPassword = Security::hashPassword($password);
       
// Insert user
$result = $db->execute(
    "INSERT INTO user (name, email, password, contact, city, address) VALUES (?, ?, ?, ?, ?, ?)",
    'ssssss',
    [$name, $email, $hashedPassword, $contact, $city, $address]
);

if ($result) {
    $userId = $db->lastInsertId();
    
    // Set session
    Security::regenerateSession();
    $_SESSION['email'] = $email;
    $_SESSION['id'] = $userId;
    $_SESSION['userName'] = $name;
    
    // Track registration analytics
    $db->execute(
        "INSERT INTO user_analytics (user_id, event_type, event_data) VALUES (?, 'registration', ?)",
        'is',
        [$userId, json_encode(['ip' => $_SERVER['REMOTE_ADDR'] ?? ''])]
    );
    
    Helper::redirect('userdashboard.php', 'Registration successful! Welcome to OFGMS!');
} else {
    Helper::redirect('signup.php', 'Registration failed. Please try again.');
}