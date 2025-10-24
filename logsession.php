<?php
// Database connection
$conn = new mysqli("localhost", "root", "", "complaint_system", 3307);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get JSON input from the request body
$data = json_decode(file_get_contents('php://input'), true);

$username = $data['username'];
$role = $data['role'];
$login_time = $data['login_time'];

// Insert session log into the database
$stmt = $conn->prepare("INSERT INTO session_logs (username, role, login_time) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $username, $role, $login_time);
$stmt->execute();

$stmt->close();
$conn->close();
?>
