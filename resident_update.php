<?php
require_once 'db_connect.php';

$id = $_POST['id'];
$fullname = $_POST['fullname'];
$address = $_POST['address'];
$birthday = $_POST['birthday'];

$stmt = $conn->prepare("UPDATE residents SET fullname=?, address=?, birthday=? WHERE id=?");
$stmt->bind_param("sssi", $fullname, $address, $birthday, $id);
echo json_encode(['success' => $stmt->execute()]);
?>
