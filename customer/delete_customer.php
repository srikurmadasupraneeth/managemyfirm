<?php
include '../db.php';

$id = $_GET['id'];
$customers = $db->customers;
$result = $customers->deleteOne(['_id' => new MongoDB\BSON\ObjectId($id)]);

if ($result->getDeletedCount() > 0) {
  echo "Customer deleted successfully!";
} else {
  echo "Customer not found!";
}
?>

