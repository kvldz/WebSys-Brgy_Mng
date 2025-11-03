<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['resident_id'])) {
    header('Location: residentlogin.html');
    exit();
}

$resident_id = $_SESSION['resident_id'];

$upload_dir = "uploads/";
if (!is_dir($upload_dir)) {
    mkdir($upload_dir, 0777, true); 
}

$file_path = NULL;
if (isset($_FILES['supporting_file']) && $_FILES['supporting_file']['error'] == UPLOAD_ERR_OK) {
    $file_name = time() . "_" . basename($_FILES['supporting_file']['name']);
    $target_path = $upload_dir . $file_name;

    if (move_uploaded_file($_FILES['supporting_file']['tmp_name'], $target_path)) {
        $file_path = $target_path;
    }
}

if (isset($_POST['certificate_type'])) {
    $certificate_type = trim($_POST['certificate_type']);
    $purpose = trim($_POST['purpose']);

    $stmt = $conn->prepare("INSERT INTO certificate_requests (resident_id, certificate_type, purpose, file_path)
                            VALUES (?, ?, ?, ?)");
    $stmt->bind_param("isss", $resident_id, $certificate_type, $purpose, $file_path);

    $type = "Certificate";

} elseif (isset($_POST['permit_type'])) {
    $permit_type = trim($_POST['permit_type']);
    $details = trim($_POST['details']);

    $stmt = $conn->prepare("INSERT INTO permit_requests (resident_id, permit_type, details, file_path)
                            VALUES (?, ?, ?, ?)");
    $stmt->bind_param("isss", $resident_id, $permit_type, $details, $file_path);

    $type = "Permit";

} elseif (isset($_POST['assistance_type'])) {
    $assistance_type = trim($_POST['assistance_type']);
    $details = trim($_POST['details']);

    $stmt = $conn->prepare("INSERT INTO assistance_requests (resident_id, assistance_type, details, file_path)
                            VALUES (?, ?, ?, ?)");
    $stmt->bind_param("isss", $resident_id, $assistance_type, $details, $file_path);

    $type = "Assistance";

} else {
    die("❌ Invalid request form submitted.");
}

if ($stmt->execute()) {
    echo "<script>
            alert('$type request submitted successfully!');
            window.location.href = 'resident_requests.php';
          </script>";
} else {
    echo "<script>
            alert('Error submitting $type request: " . addslashes($stmt->error) . "');
            window.location.href = 'resident_requests.php';
          </script>";
}

$stmt->close();
$conn->close();
?>
