<?php
$host = 'localhost';
$db = 'login_system';
$user = 'root';
$pass = '';

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die('Database connection failed');
}

$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

if (empty($username) || empty($password)) {
    echo "<div class='alert alert-warning'>Please fill in all fields.</div>";
    exit;
}

$hashed = password_hash($password, PASSWORD_DEFAULT);

$stmt = $conn->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
$stmt->bind_param("ss", $username, $hashed);

if ($stmt->execute()) {
    echo "<div class='alert alert-success'>Registration successful! You can now <a href='index.html'>login</a>.</div>";
} else {
    echo "<div class='alert alert-danger'>Username already exists.</div>";
}

$stmt->close();
$conn->close();
?>
