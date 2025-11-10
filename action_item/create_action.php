<?php
include '../db.php';
include '../tags/utils.php';
include 'get_next_id.php';

$message = $_POST['message'];
$customer_id = $_POST['customer_id'];
$action_date = $_POST['action_date'];
$status = 'active';
$custom_tags = isset($_POST['tags']) ? explode(',', $_POST['tags']) : [];
$action_items = $db->action_items;
// generate the next ID
$new_action_id = getNextActionId($db);

// Insert
$result = $action_items->insertOne([
  'action_id' => $new_action_id,
  'customer_id' => new MongoDB\BSON\ObjectId($customer_id),
  'message' => $message,
  'action_date' => $action_date,
  'status' => $status
]);

if ($result->getInsertedCount() > 0) {
  $actionId = (string)$result->getInsertedId();

  //add the system Tag
  $ref = ['actionId' => $actionId];
  $sysTagId = AddSystemTag('Action', 'system', 1, $ref);

  // add custom tags 
  $customTagIds = [];
  if (!empty($custom_tags)) {
    $customTagIds = AddCustomTags($custom_tags, 'custom', 1, $ref);
  }

  // attach tags to action document
  $action_items->updateOne(
    ['_id' => new MongoDB\BSON\ObjectId($actionId)],
    ['$set' => [
      'system_tags' => [$sysTagId],
      'tags' => $customTagIds
    ]]
  );

  echo "Action item created successfully with tags! (action_id: $new_action_id)";
} else {
  echo "Error creating action item.";
}
?>

