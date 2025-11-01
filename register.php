<?php
$host = 'localhost:3306';
$db   = 'ibsd_db';
$user = 'root';
$pass = 'Imnotready!@';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($name === '' || $email === '' || $password === '') {
        echo "<script>alert('Please fill in all fields.'); window.history.back();</script>";
        exit;
    }

    $stmt = $pdo->prepare("SELECT id FROM admins WHERE email = ?");
    $stmt->execute([$email]);
    if ($stmt->rowCount() > 0) {
        echo "<script>alert('Email already registered!'); window.location.href='adminRegister.html';</script>";
        exit;
    }

    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $pdo->prepare("INSERT INTO admins (name, email, password, status) VALUES (?, ?, ?, 'pending')");
    if ($stmt->execute([$name, $email, $hashedPassword])) {
        echo "<script>alert('Registration submitted! Please wait for admin approval.'); window.location.href='adminlogin.html';</script>";
    } else {
        echo "<script>alert('Error saving user data.'); window.history.back();</script>";
    }

} else {
    echo "Invalid request method.";
}
?>
