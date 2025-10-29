<?php
$host = 'localhost:3306';
$db   = 'ibsd_db';
$user = 'root';
$pass = 'Imnotready!@';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset"; // build DSN or data source name, para ituro sa php  paano mag connect sa mysql //
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());  // trying to connect sa database, if fail , ginamitan ko ng try and catch para hindi agad mag stop ang script at mailabas yung error // 
}

$email = trim($_POST['email']); // from the adminRegister.html form fields, trim to remove extra spaces //
$password = trim($_POST['password']);

if ($email == "" || $password == "") {
    die("Please fill all fields."); // if empty mag stop yung script at mag lalabas error message //
}

$stmt = $pdo->prepare("SELECT id FROM admins WHERE email = ?");
$stmt->execute([$email]);
if ($stmt->rowCount() > 0) {
    echo "<script>alert('Email already registered!'); window.location.href='adminRegister.html';</script>";
    exit;
} // if yung query nag match sa input ni user mag aalert //

$hashedPassword = password_hash($password, PASSWORD_DEFAULT); // for security purposes ni user, so kahit may accces ka sa database secured parin yung sensitive info ni user by encryption //

$stmt = $pdo->prepare("INSERT INTO admins (email, password) VALUES (?, ?)"); // to prepare na mag iinsert ng email at hashed password//
if ($stmt->execute([$email, $hashedPassword])) {
    echo "<script>alert('Registration successful!'); window.location.href='adminRegister.html';</script>"; // if successful pumasok sa database//
} else {
    echo "Error saving user data."; // pag hindi successful //
}
?>
