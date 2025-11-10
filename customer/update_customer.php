<?php
include '../db.php';

$id = $_POST['id'];
$first_name = $_POST['first_name'];
$last_name = $_POST['last_name'];
$middle_name = $_POST['middle_name'];
$company_id = $_POST['company_id'];
$email = $_POST['email'];
$gender = $_POST['gender'];
$status = $_POST['status'];

$customers = $db->customers;

// check if email already exists for another customer
$existing = $customers->findOne([
  'email' => $email,
  '_id' => ['$ne' => new MongoDB\BSON\ObjectId($id)]
]);

if ($existing) {
  die("Error: Email already used by another customer!");
}

// update customer
$result = $customers->updateOne(
  ['_id' => new MongoDB\BSON\ObjectId($id)],
  ['$set' => [
    'first_name' => $first_name,
    'last_name' => $last_name,
    'middle_name' => $middle_name,
    'company_id' => new MongoDB\BSON\ObjectId($company_id),
    'email' => $email,
    'gender' => $gender,
    'status' => $status
  ]]
);

if ($result->getModifiedCount() > 0) {
  echo "Customer updated successfully!";
} else {
  echo "No changes made or invalid ID.";
}
?>
