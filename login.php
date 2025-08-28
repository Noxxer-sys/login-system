<?php
session_start();
$host = 'localhost';
$db = 'login_system';
$user = 'root';
$pass = ''; // Change if needed

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die('Database connection failed');
}

$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

$stmt = $conn->prepare("SELECT password FROM users WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows === 1) {
    $stmt->bind_result($hashed_password);
    $stmt->fetch();
    if (password_verify($password, $hashed_password)) {
        $_SESSION['user'] = $username;
        echo "<div class='alert alert-success'>Login successful!</div>";
    } else {
        echo "<div class='alert alert-danger'>Invalid password.</div>";
    }
} else {
    echo "<div class='alert alert-danger'>User not found.</div>";
}

$stmt->close();
$conn->close();
?>
