<?php
include '../db.php';

// module id - mapping
$moduleMap = [
  0 => "customer",
  1 => "action",
  2 => "item",
  3 => "conversation"
];

function AddSystemTag($name, $type, $module, $referenceId) {
  global $db, $moduleMap;

  $tags = $db->tags;

  $tag_name = $name . '-' . $moduleMap[$module];

  // check if tag exists
  $existing = $tags->findOne([
    'tag_name' => $tag_name,
    'type' => 'system',
    'module' => $moduleMap[$module]
  ]);

  if ($existing) {
    return (string)$existing->_id; // return existing tag ID
  }

  // insert new system tag
  $insert = $tags->insertOne([
    'tag_name' => $tag_name,
    'type' => $type,
    'module' => $moduleMap[$module],
    'referenceId' => $referenceId
  ]);

  return (string)$insert->getInsertedId();
}


// function to add custom tags
function AddCustomTags($names, $type, $module, $referenceId) {
  global $db, $moduleMap;

  $tags = $db->tags;
  $ids = [];

  foreach ($names as $name) {
    // check if tag exists for this module
    $existing = $tags->findOne([
      'tag_name' => $name,
      'type' => 'custom',
      'module' => $moduleMap[$module]
    ]);

    if ($existing) {
      $ids[] = (string)$existing->_id;
      continue;
    }

    // insert new custom tag
    $insert = $tags->insertOne([
      'tag_name' => $name,
      'type' => 'custom',
      'module' => $moduleMap[$module],
      'referenceId' => $referenceId
    ]);

    $ids[] = (string)$insert->getInsertedId();
  }

  return $ids; // return all tag IDs
}
?>
