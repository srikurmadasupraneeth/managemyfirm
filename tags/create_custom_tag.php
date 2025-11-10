<?php
include 'utils.php';

$names = explode(',', $_POST['tags']); 
$module = intval($_POST['module']); 
$type = 'custom';
$referenceId = $_POST['referenceId'];
$ids = AddCustomTags($names, $type, $module, $referenceId);

echo "Custom tags processed successfully! IDs: " . implode(', ', $ids);
?>
