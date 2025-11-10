<?php
include 'db.php';

$sql = "SELECT * FROM companies ORDER BY id DESC";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
  echo "<h2>All Companies</h2>";
  while ($row = $result->fetch_assoc()) {
    echo "ID: " . $row['id'] . " | ";
    echo "Name: " . $row['name'] . " | ";
    echo "Website: " . $row['website'] . " | ";
    echo "Phone: " . $row['phone'] . " | ";
    echo "Support Email:" . $row['support_email'] . "<br>";
  }
} else {
  echo "No companies found!";
}

$conn->close();
?>

