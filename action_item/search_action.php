<?php
include '../db.php';

$action_id = $_GET['action_id'];
$action_items = $db->action_items;
$customers = $db->customers;
$companies = $db->companies;
$results = $action_items->find(['action_id' => intval($action_id)]);

echo "<h2>Search Results for Action ID: $action_id</h2>";

foreach ($results as $action) {
  $cust = $customers->findOne(['_id' => $action->customer_id]);
  $company = $companies->findOne(['_id' => $cust->company_id]);
  echo "Action ID: " . $action->action_id . " | ";
  echo "Customer: " . $cust->first_name . " " . $cust->last_name . " | ";
  echo "Company: " . ($company ? $company->name : 'N/A') . " | ";
  echo "Message: " . $action->message . " | ";
  echo "Date: " . $action->action_date . " | ";
  echo "Status: " . $action->status . "<br>";
}
?>
