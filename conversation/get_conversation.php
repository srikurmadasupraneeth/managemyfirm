<?php
include '../db.php';

$id = $_GET['id'];
$conversations = $db->conversations;
$customers = $db->customers;
$companies = $db->companies;

$conv = $conversations->findOne(['_id' => new MongoDB\BSON\ObjectId($id)]);

if ($conv) {
  $cust = $customers->findOne(['_id' => $conv->customer_id]);
  $company = $companies->findOne(['_id' => $cust->company_id]);

  echo "<h2>Conversation Details</h2>";
  echo "Conversation ID: " . $conv->conv_id . "<br>";
  echo "Customer: " . $cust->first_name . " " . $cust->last_name . "<br>";
  echo "Company: " . ($company ? $company->name : 'N/A') . "<br>";
  echo "Message: " . $conv->message . "<br>";
  echo "Reminder Date: " . $conv->reminder_date . "<br>";
  echo "Status: " . $conv->status . "<br>";
} else {
  echo "Conversation not found!";
}
?>
