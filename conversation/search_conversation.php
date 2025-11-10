<?php
include '../db.php';

$conv_id = $_GET['conv_id'];
$conversations = $db->conversations;
$customers = $db->customers;
$companies = $db->companies;
$result = $conversations->find(['conv_id' => intval($conv_id)]);

echo "<h2>Conversation Search Result (conv_id: $conv_id)</h2>";

foreach ($result as $conv) {
  $cust = $customers->findOne(['_id' => $conv->customer_id]);
  $company = $companies->findOne(['_id' => $cust->company_id]);

  echo "Conv ID: " . $conv->conv_id . " | ";
  echo "Customer: " . $cust->first_name . " " . $cust->last_name . " | ";
  echo "Company: " . ($company ? $company->name : 'N/A') . " | ";
  echo "Message: " . $conv->message . " | ";
  echo "Reminder: " . $conv->reminder_date . " | ";
  echo "Status: " . $conv->status . "<br>";
}
?>
