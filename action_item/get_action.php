<?php
include '../db.php';

$id = $_GET['id'];
$action_items = $db->action_items;
$customers = $db->customers;
$companies = $db->companies;
$action = $action_items->findOne(['_id' => new MongoDB\BSON\ObjectId($id)]);

if ($action) {
  $cust = $customers->findOne(['_id' => $action->customer_id]);
  $company = $companies->findOne(['_id' => $cust->company_id]);

  echo "<h2>Action Item Details</h2>";
  echo "Action ID: " . $action->action_id . "<br>";
  echo "Customer: " . $cust->first_name . " " . $cust->last_name . "<br>";
  echo "Company: " . ($company ? $company->name : 'N/A') . "<br>";
  echo "Message: " . $action->message . "<br>";
  echo "Action Date: " . $action->action_date . "<br>";
  echo "Status: " . $action->status . "<br>";
} else {
  echo "Action item not found!";
}
?>

