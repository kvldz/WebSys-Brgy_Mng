<?php
session_start();

$host = 'localhost:3306';
$user = 'root';
$pass = 'Imnotready!@';
$db   = 'ibsd_residents'; 

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    $sql = "SELECT * FROM residents WHERE email = '$email' LIMIT 1";
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();

        if (password_verify($password, $row['password'])) {
            $_SESSION['resident_id'] = $row['id'];
            $_SESSION['resident_name'] = $row['fullname'];
            $_SESSION['resident_email'] = $row['email'];

            echo "<script>
                    alert('Login successful! Redirecting to your dashboard...');
                    window.location.href = 'residents_dashboard.php';
                  </script>";
            exit;
        } else {
            echo "<script>
                    alert('Incorrect password. Please try again.');
                    window.history.back();
                  </script>";
        }
    } else {
        echo "<script>
                alert('No account found with that email.');
                window.history.back();
              </script>";
    }

    $conn->close();
} else {
    echo "<script>
            alert('Invalid request method.');
            window.history.back();
          </script>";
}
?>
