<?php
include '../db.php';

$tags = $db->tags->find([], ['sort' => ['_id' => -1]]);

echo "<h2>All Tags</h2>";
foreach ($tags as $tag) {
  echo "Tag: " . $tag->tag_name . " | ";
  echo "Type: " . $tag->type . " | ";
  echo "Module: " . $tag->module . " | ";
  echo "Ref: " . json_encode($tag->referenceId) . "<br>";
}
?>
