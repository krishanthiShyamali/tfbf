<?php
/**
 * Database Connection File
 * Maintains backward compatibility while using new Database class
 */
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/Database.php';

// Get database instance for backward compatibility
$db = Database::getInstance();
$conn = $db->getConnection();