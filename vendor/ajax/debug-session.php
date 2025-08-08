<?php
/**
 * Debug Session Information
 */

require_once '../../config/config.php';

header('Content-Type: application/json');

// Debug session information
$debug_info = [
    'session_started' => session_status() === PHP_SESSION_ACTIVE,
    'session_id' => session_id(),
    'user_logged_in' => isset($_SESSION['user_id']),
    'user_type' => $_SESSION['user_type'] ?? 'not_set',
    'user_id' => $_SESSION['user_id'] ?? 'not_set',
    'username' => $_SESSION['username'] ?? 'not_set',
    'session_data' => $_SESSION ?? []
];

echo json_encode($debug_info, JSON_PRETTY_PRINT);
?>
