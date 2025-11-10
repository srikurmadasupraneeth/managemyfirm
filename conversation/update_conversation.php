<?php
include 'db.php';

$id = $_POST['id'];
$message = $_POST['message'];
$reminder_date = $_POST['reminder_date'];
$status = $_POST['status'];

$sql = "UPDATE conversations 
        SET message='$message', reminder_date='$reminder_date', status='$status'
        WHERE id='$id'";

if ($conn->query($sql) === TRUE) {
  echo "✅ Conversation updated successfully!";
} else {
  echo "❌ Error updating conversation: " . $conn->error;
}

$conn->close();
?>
