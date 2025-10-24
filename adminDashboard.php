<?php
$conn = new mysqli("localhost", "root", "", "complaint_system", 3307);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// ✅ Handle status update
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['id']) && isset($_POST['status'])) {
    $id = intval($_POST['id']);
    $status = $conn->real_escape_string($_POST['status']);

    $updateSQL = "UPDATE complaints SET status='$status' WHERE id=$id";
    if ($conn->query($updateSQL)) {
        // Optional: success message or redirect
    } else {
        echo "<script>alert('Failed to update status');</script>";
    }
}

// ✅ Get all complaints
$result = $conn->query("SELECT * FROM complaints");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard - Manage Complaints</title>
    <style>
        body {
            font-family: Arial;
            background: #1a202c;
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
            background-color: #3182ce;
            color: white;
        }
        select, input[type="submit"] {
            padding: 6px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }
        .back-btn {
            margin-top: 20px;
            display: inline-block;
            padding: 10px 20px;
            background: #f56565;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }
    </style>
</head>
<body>


<h2>Admin Dashboard - Manage Complaints</h2>

<a href="http://localhost/smartapp/sessionLogs.php" class="back-btn" style="background-color:#4299e1; margin-bottom:20px;">View Session Logs</a>


<table>
    <tr>
        <th>ID</th>
        <th>Username</th>
        <th>Title</th>
        <th>Category</th>
        <th>Description</th>
        <th>Date</th>
        <th>Status</th>
        <th>Update</th>
    </tr>

    <?php while($row = $result->fetch_assoc()) { ?>
    <tr>
        <form method="POST">
            <td><?= $row['id'] ?></td>
            <td><?= $row['user_name'] ?></td>
            <td><?= $row['complaint_title'] ?></td>
            <td><?= $row['category'] ?></td>
            <td><?= $row['complaint_text'] ?></td>
            <td><?= $row['created_at'] ?></td>
            <td>
                <select name="status">
                    <option value="Pending" <?= $row['status'] == 'Pending' ? 'selected' : '' ?>>Pending</option>
                    <option value="In Progress" <?= $row['status'] == 'In Progress' ? 'selected' : '' ?>>In Progress</option>
                    <option value="Resolved" <?= $row['status'] == 'Resolved' ? 'selected' : '' ?>>Resolved</option>
                </select>
            </td>
            <td>
                <input type="hidden" name="id" value="<?= $row['id'] ?>">
                <input type="submit" value="Update">
            </td>
        </form>
    </tr>
    <?php } ?>
</table>

<a href="http://localhost:8080/smartapp/home.jsp" class="back-btn">Back to Home</a>
<script>
  function logoutUser() {
    const username = sessionStorage.getItem("username");
    const role = sessionStorage.getItem("role");
    const logoutTime = new Date().toISOString().slice(0, 19).replace("T", " ");

    if (username && role) {
      fetch("logLogout.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ username, role, logout_time: logoutTime })
      }).then(() => {
        sessionStorage.clear();
        window.location.href = "login.html";
      });
    } else {
      window.location.href = "login.html"; // fallback
    }
  }
</script>

</body>
</html>
