<?php
include '../db.php';

$id = $_GET['id'];
$action_items = $db->action_items;

$result = $action_items->updateOne(
  ['_id' => new MongoDB\BSON\ObjectId($id)],
  ['$set' => ['status' => 'closed']]
);

if ($result->getModifiedCount() > 0) {
  echo "Action item closed successfully!";
} else {
  echo "Action item not found or already closed.";
}
?>
