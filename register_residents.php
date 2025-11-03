<?php
// ✅ Correct Database Configuration
$host = 'localhost:3306';
$user = 'root';
$pass = 'Imnotready!@';
$db   = 'ibsd_residents'; // ❌ Don't include '.residents' — just the database name

// Create connection
$conn = new mysqli($host, $user, $pass, $db);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if form submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect and sanitize input data
    $fullname = mysqli_real_escape_string($conn, $_POST['fullname']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $birthday = mysqli_real_escape_string($conn, $_POST['birthday']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // ✅ Insert into the table "residents"
    $sql = "INSERT INTO residents (fullname, email, phone, address, birthday, password)
            VALUES ('$fullname', '$email', '$phone', '$address', '$birthday', '$password')";

    if ($conn->query($sql) === TRUE) {
        echo "<script>
                alert('Registration successful! You can now log in.');
                window.location.href='residentlogin.html';
              </script>";
    } else {
        echo "<script>
                alert('Database error: " . addslashes($conn->error) . "');
                window.history.back();
              </script>";
    }

    $conn->close();
} else {
    echo "<script>
            alert('Invalid request.');
            window.history.back();
          </script>";
}
?>
