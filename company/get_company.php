<?php
include 'db.php';

$id = $_GET['id'];
$sql = "SELECT * FROM companies WHERE id='$id'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
  $row = $result->fetch_assoc();
  echo "<h2>Company Details</h2>";
  echo "ID: " . $row['id'] . "<br>";
  echo "Name: " . $row['name'] . "<br>";
  echo "Website: " . $row['website'] . "<br>";
  echo "Phone: " . $row['phone'] . "<br>";
  echo "Support Email: " . $row['support_email'] . "<br>";
} else {
  echo "❌ Company not found!";
}

$conn->close();
?>

