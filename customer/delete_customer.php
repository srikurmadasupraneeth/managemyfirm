<?php
include 'db.php';

$id = $_GET['id'];
$sql = "DELETE FROM customers WHERE id='$id'";

if ($conn->query($sql) === TRUE) {
  echo "✅ Customer deleted successfully!";
} else {
  echo "❌ Error deleting customer: " . $conn->error;
}

$conn->close();
?>
