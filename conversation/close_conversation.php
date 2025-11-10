<?php
include '../db.php';

$id = $_GET['id'];

$conversations = $db->conversations;
$result = $conversations->updateOne(
  ['_id' => new MongoDB\BSON\ObjectId($id)],
  ['$set' => ['status' => 'closed']]
);

if ($result->getModifiedCount() > 0) {
  echo "Conversation closed successfully!";
} else {
  echo "Conversation not found or already closed.";
}
?>
