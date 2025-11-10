<?php
include '../db.php';

$customer_id = $_GET['customer_id'] ?? '';
$status = $_GET['status'] ?? '';
$action_items = $db->action_items;
$customers = $db->customers;
$companies = $db->companies;

$query = [];
if (!empty($customer_id)) {
  $query['customer_id'] = new MongoDB\BSON\ObjectId($customer_id);
}
if (!empty($status)) {
  $query['status'] = $status;
}

$results = $action_items->find($query, ['sort' => ['_id' => -1]]);

echo "<h2>All Action Items</h2>";
foreach ($results as $action) {
  $cust = $customers->findOne(['_id' => $action->customer_id]);
  $company = $companies->findOne(['_id' => $cust->company_id]);
  echo "Action ID: " . $action->action_id . " | ";
  echo "Customer: " . $cust->first_name . " " . $cust->last_name . " | ";
  echo "Company: " . ($company ? $company->name : 'N/A') . " | ";
  echo "Date: " . $action->action_date . " | ";
  echo "Status: " . $action->status . "<br>";
}
?>
