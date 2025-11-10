<?php
include '../db.php';

$id = $_GET['id'];
$tags = $db->tags;
$tag = $tags->findOne(['_id' => new MongoDB\BSON\ObjectId($id)]);

if ($tag) {
  echo "<h2>Tag Details</h2>";
  echo "Tag Name: " . $tag->tag_name . "<br>";
  echo "Type: " . $tag->type . "<br>";
  echo "Module: " . $tag->module . "<br>";
  echo "Reference ID: " . json_encode($tag->referenceId) . "<br>";
} else {
  echo "Tag not found!";
}
?>
