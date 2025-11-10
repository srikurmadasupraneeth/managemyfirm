<?php
include '../db.php';

$id = $_POST['id'];
$message = $_POST['message'];
$action_date = $_POST['action_date'];
$status = $_POST['status'];
$action_items = $db->action_items;

$result = $action_items->updateOne(
  ['_id' => new MongoDB\BSON\ObjectId($id)],
  ['$set' => [
    'message' => $message,
    'action_date' => $action_date,
    'status' => $status
  ]]
);

if ($result->getModifiedCount() > 0) {
  echo "Action item updated successfully!";
} else {
  echo "No changes made or invalid ID.";
}
?>
