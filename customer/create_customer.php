<?php
include '../db.php';
include '../tags/utils.php';

$first_name = $_POST['first_name'];
$last_name = $_POST['last_name'];
$middle_name = $_POST['middle_name'];
$company_id = $_POST['company_id'];
$email = $_POST['email'];
$gender = $_POST['gender'];
$status = 'active'; 
$custom_tags = isset($_POST['tags']) ? explode(',', $_POST['tags']) : [];

$customers = $db->customers;

// check if the email is unique
$existing = $customers->findOne(['email' => $email]);
if ($existing) {
  die("Error: Email already exists!");
}

// insert customer
$result = $customers->insertOne([
  'first_name' => $first_name,
  'last_name' => $last_name,
  'middle_name' => $middle_name,
  'company_id' => new MongoDB\BSON\ObjectId($company_id),
  'email' => $email,
  'gender' => $gender,
  'status' => $status
]);

if ($result->getInsertedCount() > 0) {
  $customer_id = (string)$result->getInsertedId();

  // create system tag
  $ref = ['customerId' => $customer_id];
  $sysTagId = AddSystemTag($first_name, 'system', 0, $ref);

  // create custom tags
  $customTagIds = [];
  if (!empty($custom_tags)) {
    $customTagIds = AddCustomTags($custom_tags, 'custom', 0, $ref);
  }

  // update customer document with tags
  $customers->updateOne(
    ['_id' => new MongoDB\BSON\ObjectId($customer_id)],
    ['$set' => [
      'system_tags' => [$sysTagId],
      'tags' => $customTagIds
    ]]
  );

  echo "Customer created successfully with tags!";
} else {
  echo "Error creating customer.";
}
?>

