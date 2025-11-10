<?php
function getNextActionId($db) {
  $counter = $db->counters->findOneAndUpdate(
    ['_id' => 'action_id'],
    ['$inc' => ['seq' => 1]],
    ['upsert' => true, 'returnDocument' => MongoDB\Operation\FindOneAndUpdate::RETURN_DOCUMENT_AFTER]
  );
  return 200 + $counter->seq; // starts from 201
}
?>
