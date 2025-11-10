<?php
include '../db.php';
$id = $_POST['id']; 
$name = $_POST['name'];
$website = $_POST['website'];
$phone = $_POST['phone'];
$support_email = $_POST['support_email'];

$companies = $db->companies;

// check if there is another email
$existing = $companies->findOne([
  'support_email' => $support_email,
  '_id' => ['$ne' => new MongoDB\BSON\ObjectId($id)]
]);

if ($existing) {
  die("Error: Support email already used by another company!");
}

// update company
$updateResult = $companies->updateOne(
  ['_id' => new MongoDB\BSON\ObjectId($id)],
  ['$set' => [
    'name' => $name,
    'website' => $website,
    'phone' => $phone,
    'support_email' => $support_email
  ]]
);

if ($updateResult->getModifiedCount() > 0) {
  echo "Company updated successfully!";
} else {
  echo "No changes made or invalid ID.";
}
?>
