<?php
date_default_timezone_set('Asia/Kolkata');


session_start(); // Start session at the top

include 'db_connection.php'; // DB connection

// Get user input
$username = $_POST['username'];
$password = $_POST['password'];

// Check credentials in database (this assumes password is stored in plain text — for real apps, use hashing!)
$sql = "SELECT * FROM users WHERE username='$username' AND password='$password'";
$result = $conn->query($sql);

if ($result->num_rows == 1) {
    // Valid login
    $_SESSION['username'] = $username;
    $_SESSION['role'] = 'user'; // or fetch actual role from DB

    // Store login time and insert into session_logs
    $login_time = date("Y-m-d H:i:s");

    $insert_sql = "INSERT INTO session_logs (username, login_time) VALUES ('$username', '$login_time')";
    if ($conn->query($insert_sql) === TRUE) {
        // Store the generated session log ID
        $_SESSION['sessionId'] = $conn->insert_id;
    }

    // Redirect to home.jsp or another page
    header("Location: home.jsp");
    exit();
} else {
    echo "Invalid username or password!";
}
?>
