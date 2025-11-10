<?php
include 'utils.php';

$name = $_POST['name'];            
$module = intval($_POST['module']); 
$type = 'system';
$referenceId = $_POST['referenceId']; 
$id = AddSystemTag($name, $type, $module, $referenceId);
echo "System tag created or found successfully! ID: $id";
?>
