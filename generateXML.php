<?php
header("Content-Type: text/xml");

$conn = new mysqli("localhost", "root", "", "complaint_system", 3307);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

echo "<?xml version=\"1.0\" encoding=\"UTF-8\"?>";
echo "<complaints>";

$result = $conn->query("SELECT * FROM complaints");
while ($row = $result->fetch_assoc()) {
    echo "<complaint>";
    echo "<id>" . $row['id'] . "</id>";
    echo "<username>" . htmlspecialchars($row['username']) . "</username>";
    echo "<title>" . htmlspecialchars($row['title']) . "</title>";
    echo "<category>" . htmlspecialchars($row['category']) . "</category>";
    echo "<description>" . htmlspecialchars($row['description']) . "</description>";
    echo "<date>" . $row['created_at'] . "</date>";
    echo "</complaint>";
}

echo "</complaints>";
$conn->close();
?>
