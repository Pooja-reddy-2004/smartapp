<?php
// logout.php

// Get the input data (username, role, logout time)
$data = json_decode(file_get_contents("php://input"), true);
$username = $data['username'];
$logout_time = $data['logout_time'];

// Validate input data
if (empty($username) || empty($logout_time)) {
    echo json_encode(["status" => "error", "message" => "Missing required data"]);
    exit;
}

// Connect to the database
$servername = "localhost";
$db_username = "root";  // your db username
$db_password = "";      // your db password
$dbname = "complaint_system";

$conn = new mysqli($servername, $db_username, $db_password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Update the logout time for the active session
$sql = "UPDATE session_logs SET logout_time = ? WHERE username = ? AND logout_time IS NULL";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $logout_time, $username); // bind parameters
$stmt->execute();

if ($stmt->affected_rows > 0) {
    echo json_encode(["status" => "success", "message" => "Logout time recorded"]);
} else {
    echo json_encode(["status" => "error", "message" => "No active session found for this user"]);
}

$stmt->close();
$conn->close();
?>
