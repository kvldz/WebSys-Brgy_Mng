<?php
require_once 'db_connect.php';
$id = $_GET['id'] ?? 0;
$stmt = $conn->prepare("DELETE FROM residents WHERE id=?");
$stmt->bind_param("i", $id);
echo json_encode(['success' => $stmt->execute()]);
?>
