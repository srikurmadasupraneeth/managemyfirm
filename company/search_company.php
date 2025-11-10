<?php
include 'db.php';

$name = $_GET['name'];
$sql = "SELECT * FROM companies WHERE name LIKE '%$name%'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
  echo "<h2>Search Results for '$name'</h2>";
  while ($row = $result->fetch_assoc()) {
    echo "ID: " . $row['id'] . " | ";
    echo "Name: " . $row['name'] . " | ";
    echo "Website: " . $row['website'] . " | ";
    echo "Phone: " . $row['phone'] . " | ";
    echo "Email: " . $row['support_email'] . "<br>";
  }
} else {
  echo "No companies found with name '$name'.";
}

$conn->close();
?>
