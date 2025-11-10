<?php
include '../db.php';

$id = $_GET['id'];
$conversations = $db->conversations;
$result = $conversations->deleteOne(['_id' => new MongoDB\BSON\ObjectId($id)]);

if ($result->getDeletedCount() > 0) {
  echo "Conversation deleted successfully!";
} else {
  echo "No conversation found with that ID.";
}
?>
