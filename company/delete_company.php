<?php
include 'db.php';

$id = $_GET['id'];
$sql = "DELETE FROM companies WHERE id='$id'";

if ($conn->query($sql) === TRUE) {
  echo "✅ Company deleted successfully!";
} else {
  echo "❌ Error deleting record: " . $conn->error;
}

$conn->close();
?>

