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

$email = trim($_POST['email'] ?? '');
$password = trim($_POST['password'] ?? '');

if ($email === '' || $password === '') {
    echo "<script>alert('Please fill in all fields.'); window.location.href='adminLogin.html';</script>";
    exit;
}

$stmt = $pdo->prepare("SELECT id, name, password, status FROM admins WHERE email = ?");
$stmt->execute([$email]);
$user = $stmt->fetch();

if (!$user) {
    echo "<script>alert('No account found with that email.'); window.location.href='adminLogin.html';</script>";
    exit;
}

if ($user['status'] !== 'approved') {
    echo "<script>alert('Your account is pending approval by the main admin.'); window.location.href='adminLogin.html';</script>";
    exit;
}

if (password_verify($password, $user['password'])) {
    session_start();
    $_SESSION['admin_id'] = $user['id'];
    $_SESSION['admin_email'] = $email;
    $_SESSION['admin_name'] = $user['name'];

    echo "<script>alert('Login successful!'); window.location.href='admin_dashboard.php';</script>";
    exit;
} else {
    echo "<script>alert('Incorrect password.'); window.location.href='adminLogin.html';</script>";
    exit;
}
?>
