<?php
include 'db.php';

$id = $_GET['id'];
$sql = "DELETE FROM conversations WHERE id='$id'";

if ($conn->query($sql) === TRUE) {
  echo "✅ Conversation deleted successfully!";
} else {
  echo "❌ Error deleting conversation: " . $conn->error;
}

$conn->close();
?>
