<?php
$conn = new mysqli("localhost", "root", "", "complaint_system", 3307);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Match names exactly from your HTML form and trim the input
$username = isset($_POST['username']) ? trim($_POST['username']) : '';
$title = isset($_POST['title']) ? trim($_POST['title']) : '';
$category = isset($_POST['category']) ? trim($_POST['category']) : '';
$description = isset($_POST['description']) ? trim($_POST['description']) : '';

// Validate that all fields are filled
if (!empty($username) && !empty($title) && !empty($category) && !empty($description)) {
    // 'status' and 'created_at' will be auto-filled by default in the database
    $sql = "INSERT INTO complaints (user_name, complaint_title, category, complaint_text) 
            VALUES ('$username', '$title', '$category', '$description')";

    if ($conn->query($sql) === TRUE) {
        echo "<script>
                alert('Complaint submitted successfully!');
                window.location.href='http://localhost:8080/smartapp/home.jsp';
              </script>";
    } else {
        echo "Database Error: " . $conn->error;
    }
} else {
    echo "<script>
            alert('Please fill in all fields.');
            window.location.href='submitComplaint.html';
          </script>";
}

$conn->close();
?>
