<?php
include '../db.php';
include '../tags/utils.php';
include 'get_next_id.php';

$message = $_POST['message'];
$customer_id = $_POST['customer_id'];
$reminder_date = $_POST['reminder_date'];
$status = 'active';
$custom_tags = isset($_POST['tags']) ? explode(',', $_POST['tags']) : [];
$conversations = $db->conversations;
// generate conv_id
$new_conv_id = getNextConversationId($db);

// insert conversation
$result = $conversations->insertOne([
  'conv_id' => $new_conv_id,
  'customer_id' => new MongoDB\BSON\ObjectId($customer_id),
  'message' => $message,
  'reminder_date' => $reminder_date,
  'status' => $status
]);

if ($result->getInsertedCount() > 0) {
  $convId = (string)$result->getInsertedId();

  // added system Tag
  $ref = ['conversationId' => $convId];
  $sysTagId = AddSystemTag('Conversation', 'system', 3, $ref);

  // added custom Tags
  $customTagIds = [];
  if (!empty($custom_tags)) {
    $customTagIds = AddCustomTags($custom_tags, 'custom', 3, $ref);
  }

  // attach tags
  $conversations->updateOne(
    ['_id' => new MongoDB\BSON\ObjectId($convId)],
    ['$set' => [
      'system_tags' => [$sysTagId],
      'tags' => $customTagIds
    ]]
  );

  echo "Conversation created successfully with tags! (conv_id: $new_conv_id)";
} else {
  echo "Error creating conversation.";
}
?>

