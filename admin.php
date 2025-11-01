<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['admin_name'])) {
    echo json_encode(['loggedIn' => false]);
    exit;
}

echo json_encode([
    'loggedIn' => true,
    'name' => $_SESSION['admin_name'],
    'email' => $_SESSION['admin_email']
]);
?>
