<?php
// Using the same port number (3307) as your working code
$conn = new mysqli("localhost", "root", "", "complaint_system", 3307);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Prepare and execute query to fetch all complaints
$stmt = $conn->prepare("SELECT * FROM complaints");
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <title>All Complaint Status</title>
    <style>
        body {
            font-family: Arial;
            background: #2d3748;
            background-image: url("login.png");
            color: white;
            padding: 30px;
            text-align: center;
        }
        h2 {
            color: #63b3ed;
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

<h2>All Complaints Status:</h2>

<table>
    <tr>
        <th>ID</th>
        <th>User Name</th>
        <th>Title</th>
        <th>Category</th>
        <th>Description</th>
        <th>Date</th>
        <th>Status</th>
    </tr>

    <?php if ($result->num_rows > 0): ?>
        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= htmlspecialchars($row['user_name']) ?></td>
            <td><?= htmlspecialchars($row['complaint_title']) ?></td>
            <td><?= htmlspecialchars($row['category']) ?></td>
            <td><?= htmlspecialchars($row['complaint_text']) ?></td>
            <td><?= $row['created_at'] ?></td>
            <td>
                <strong style="color: 
                    <?= $row['status'] == 'Pending' ? 'orange' : ($row['status'] == 'In Progress' ? 'blue' : 'green') ?>;">
                    <?= htmlspecialchars($row['status']) ?>
                </strong>
            </td>
        </tr>
        <?php endwhile; ?>
    <?php else: ?>
        <tr><td colspan="7">No complaints found.</td></tr>
    <?php endif; ?>

</table>

<a href="http://localhost:8080/smartapp/home.jsp" class="back-btn">Back to Home</a>

</body>
</html>

<?php
// Close connection
$stmt->close();
$conn->close();
?>
