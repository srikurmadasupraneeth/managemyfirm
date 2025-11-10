<?php
include 'db.php';

$id = $_GET['id'];
$sql = "UPDATE action_items SET status='closed' WHERE id='$id'";

if ($conn->query($sql) === TRUE) {
  echo "✅ Action item closed successfully!";
} else {
  echo "❌ Error closing action item: " . $conn->error;
}

$conn->close();
?>
