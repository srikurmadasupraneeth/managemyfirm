<?php
include 'db.php';

$id = $_GET['id'];
$sql = "UPDATE conversations SET status='closed' WHERE id='$id'";

if ($conn->query($sql) === TRUE) {
  echo "✅ Conversation closed successfully!";
} else {
  echo "❌ Error closing conversation: " . $conn->error;
}

$conn->close();
?>
