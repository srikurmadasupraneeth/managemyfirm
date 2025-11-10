<?php
function getNextConversationId($db) {
  $counter = $db->counters->findOneAndUpdate(
    ['_id' => 'conv_id'],
    ['$inc' => ['seq' => 1]],
    ['upsert' => true, 'returnDocument' => MongoDB\Operation\FindOneAndUpdate::RETURN_DOCUMENT_AFTER]
  );
  return 100 + $counter->seq; // starts from 101
}
?>
