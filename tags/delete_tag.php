<?php
include '../db.php';

$id = $_GET['id'];
$tags = $db->tags;
$result = $tags->deleteOne(['_id' => new MongoDB\BSON\ObjectId($id)]);

if ($result->getDeletedCount() > 0) {
  echo "Tag deleted successfully!";
} else {
  echo "Tag not found!";
}
?>
