<?php

date_default_timezone_set('Asia/Kolkata');


$conn = new mysqli("localhost", "root", "", "complaint_system", 3307);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$result = $conn->query("SELECT * FROM session_logs ORDER BY login_time DESC");
?>

<!DOCTYPE html>
<html>
<head>
  <title>Session Logs - Admin</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #edf2f7;
      background-image: url("login.png");
      text-align: center;
      padding: 30px;
    }
    h2 {
      margin-bottom: 20px;
    }
    table {
      width: 90%;
      margin: auto;
      border-collapse: collapse;
      background: white;
    }
    th, td {
      border: 1px solid #ccc;
      padding: 10px;
    }
    th {
      background-color: #48bb78;
      color: white;
    }
    .back-btn {
      display: inline-block;
      margin-top: 30px;
      padding: 10px 20px;
      background-color: #3182ce;
      color: white;
      text-decoration: none;
      border-radius: 6px;
    }
    .back-btn:hover {
      background-color: #2c5282;
    }
  </style>
</head>
<body>

<h2>User Session Logs</h2>

<table>
  <tr>
    <th>Session ID</th>
    <th>Username</th>
    <th>Role</th>
    <th>Login Time</th>
    
  </tr>
  <?php while($row = $result->fetch_assoc()) { ?>
    <tr>
      <td><?= $row['id'] ?></td>
      <td><?= $row['username'] ?></td>
      <td><?= $row['role'] ?></td>
      <td><?= $row['login_time'] ?></td>
     
    </tr>
  <?php } ?>
</table>

<a href="http://localhost/smartapp/adminDashboard.php" class="back-btn">⬅ Back to Admin Dashboard</a>

</body>
</html>
