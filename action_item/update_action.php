<?php
include 'db.php';

$id = $_POST['id'];
$message = $_POST['message'];
$action_date = $_POST['action_date'];
$status = $_POST['status'];

$sql = "UPDATE action_items 
        SET message='$message', action_date='$action_date', status='$status'
        WHERE id='$id'";

if ($conn->query($sql) === TRUE) {
  echo "✅ Action item updated successfully!";
} else {
  echo "❌ Error updating action item: " . $conn->error;
}

$conn->close();
?>
