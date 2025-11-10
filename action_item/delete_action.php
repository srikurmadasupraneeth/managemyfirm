<?php
include '../db.php';

$id = $_GET['id'];
$action_items = $db->action_items;
$result = $action_items->deleteOne(['_id' => new MongoDB\BSON\ObjectId($id)]);

if ($result->getDeletedCount() > 0) {
  echo "Action item deleted successfully!";
} else {
  echo "Action item not found!";
}
?>
