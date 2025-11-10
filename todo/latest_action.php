<?php
include '../db.php';

$customer_id = $_GET['customer_id'];
$today = date('Y-m-d');

$action_items = $db->action_items;
$customers = $db->customers;
$companies = $db->companies;

// find next upcoming action item 
$action = $action_items->findOne(
  [
    'customer_id' => new MongoDB\BSON\ObjectId($customer_id),
    'action_date' => ['$gte' => $today]
  ],
  ['sort' => ['action_date' => 1]]
);

if ($action) {
  $cust = $customers->findOne(['_id' => $action->customer_id]);
  $company = $companies->findOne(['_id' => $cust->company_id]);

  echo "<h3>Upcoming Action Item</h3>";
  echo "<b>Action ID:</b> " . $action->action_id . "<br>";
  echo "<b>Customer:</b> " . $cust->first_name . " " . $cust->last_name . "<br>";
  echo "<b>Company:</b> " . ($company ? $company->name : 'N/A') . "<br>";
  echo "<b>Message:</b> " . $action->message . "<br>";
  echo "<b>Action Date:</b> " . $action->action_date . "<br>";
  echo "<b>Status:</b> " . $action->status . "<br>";
} else {
  echo "No upcoming action item found for this customer.";
}
?>
