<?php
$conn = new mysqli("localhost", "root", "", "complaint_system", 3307);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$result = $conn->query("SELECT * FROM complaints");
?>

<!DOCTYPE html>
<html>
<head>
  <title>Complaint List - Smart Complaint System</title>
  <style>
    body {
      font-family: Arial;
      background: linear-gradient(to right, #283c86, #45a247);
      background-image: url("login.png");
      color: white;
      padding: 30px;
      text-align: center;
    }
    table {
      width: 90%;
      margin: auto;
      border-collapse: collapse;
      background-color: white;
      color: #333;
    }
    th, td {
      padding: 12px;
      border: 1px solid #999;
    }
    th {
      background-color: #48bb78;
      color: white;
    }
    a.button {
      margin-top: 20px;
      display: inline-block;
      padding: 10px 20px;
      background: #f56565;
      color: white;
      text-decoration: none;
      border-radius: 5px;
    }
    a.button:hover {
      background: #c53030;
    }
  </style>
</head>
<body>
  <h2>All Complaints</h2>
  <table>
    <tr>
      <th>ID</th>
      <th>Username</th>
      <th>Title</th>
      <th>Category</th>
      <th>Description</th>
      <th>Date Submitted</th>
    </tr>

    <?php while($row = $result->fetch_assoc()) { ?>
      <tr>
        <td><?= $row['id'] ?></td>
        <td><?= $row['user_name'] ?></td> <!-- Correct column name -->
        <td><?= $row['complaint_title'] ?></td> <!-- Correct column name -->
        <td><?= $row['category'] ?></td>
        <td><?= $row['complaint_text'] ?></td> <!-- Correct column name -->
        <td><?= $row['created_at'] ?></td>
      </tr>
    <?php } ?>

  </table>

  <br>
  <a href="http://localhost:8080/smartapp/home.jsp" class="button">Back to Home</a>
</body>
</html>
