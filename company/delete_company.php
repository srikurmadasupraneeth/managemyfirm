<?php
include '../db.php';

$id = $_GET['id'];
$companies = $db->companies;
$deleteResult = $companies->deleteOne(['_id' => new MongoDB\BSON\ObjectId($id)]);

if ($deleteResult->getDeletedCount() > 0) {
  echo "Company deleted successfully!";
} else {
  echo "No company found with that ID.";
}
?>
