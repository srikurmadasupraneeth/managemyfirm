<?php
include 'db.php';

$id = $_GET['id'];
$sql = "DELETE FROM action_items WHERE id='$id'";

if ($conn->query($sql) === TRUE) {
  echo "✅ Action item deleted successfully!";
} else {
  echo "❌ Error deleting action item: " . $conn->error;
}

$conn->close();
?>
