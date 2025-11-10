<?php
include '../db.php';

$id = $_POST['id'];
$message = $_POST['message'];
$reminder_date = $_POST['reminder_date'];
$status = $_POST['status'];
$conversations = $db->conversations;

$result = $conversations->updateOne(
  ['_id' => new MongoDB\BSON\ObjectId($id)],
  ['$set' => [
    'message' => $message,
    'reminder_date' => $reminder_date,
    'status' => $status
  ]]
);

if ($result->getModifiedCount() > 0) {
  echo "Conversation updated successfully!";
} else {
  echo "No changes made or invalid ID.";
}
?>
