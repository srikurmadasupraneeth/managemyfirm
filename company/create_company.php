<?php
include '../db.php';

$name = $_POST['name'];
$website = $_POST['website'];
$phone = $_POST['phone'];
$support_email = $_POST['support_email'];
$companies = $db->companies;

// check if email already exists
$existing = $companies->findOne(['support_email' => $support_email]);

if ($existing) {
  die("Error: Email already exists!");
}

// insert new company
$insertResult = $companies->insertOne([
  'name' => $name,
  'website' => $website,
  'phone' => $phone,
  'support_email' => $support_email
]);

if ($insertResult->getInsertedCount() > 0) {
  echo "Company created successfully!";
} else {
  echo "Error creating company.";
}
?>
