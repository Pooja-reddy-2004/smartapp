<?php
$conn = new mysqli("localhost", "root", "", "complaint_system", 3307);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$username = $_POST['username'];
$password = $_POST['password'];
$role = $_POST['role'];

if ($username && $password && $role) {
    // Check for duplicate user
    $check = $conn->query("SELECT * FROM users WHERE username='$username'");
    if ($check->num_rows > 0) {
        echo "<script>alert('Username already exists.'); window.location.href='login.html';</script>";
    } else {
        $sql = "INSERT INTO users (username, password, role) VALUES ('$username', '$password', '$role')";
        if ($conn->query($sql) === TRUE) {
            echo "<script>alert('Signup successful! Please log in.'); window.location.href='login.html';</script>";
        } else {
            echo "Error: " . $conn->error;
        }
    }
} else {
    echo "<script>alert('Please fill all fields.'); window.location.href='login.html';</script>";
}

$conn->close();
?>
