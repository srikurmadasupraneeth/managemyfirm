<?php
include '../db.php';

$customer_id = $_GET['customer_id'] ?? '';
$status = $_GET['status'] ?? '';
$conversations = $db->conversations;
$customers = $db->customers;
$companies = $db->companies;

$query = [];
if (!empty($customer_id)) {
  $query['customer_id'] = new MongoDB\BSON\ObjectId($customer_id);
}
if (!empty($status)) {
  $query['status'] = $status;
}

$results = $conversations->find($query, ['sort' => ['_id' => -1]]);

echo "<h2>All Conversations</h2>";

foreach ($results as $conv) {
  $cust = $customers->findOne(['_id' => $conv->customer_id]);
  $company = $companies->findOne(['_id' => $cust->company_id]);

  echo "Conv ID: " . $conv->conv_id . " | ";
  echo "Customer: " . $cust->first_name . " " . $cust->last_name . " | ";
  echo "Company: " . ($company ? $company->name : 'N/A') . " | ";
  echo "Reminder: " . $conv->reminder_date . " | ";
  echo "Status: " . $conv->status . "<br>";
}
?>
