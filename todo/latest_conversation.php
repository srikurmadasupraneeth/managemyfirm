<?php
include '../db.php';

$customer_id = $_GET['customer_id'];
$conversations = $db->conversations;
$customers = $db->customers;
$companies = $db->companies;

// find latest conversation by descending order
$conv = $conversations->findOne(
  ['customer_id' => new MongoDB\BSON\ObjectId($customer_id)],
  ['sort' => ['_id' => -1]]
);

if ($conv) {
  $cust = $customers->findOne(['_id' => $conv->customer_id]);
  $company = $companies->findOne(['_id' => $cust->company_id]);

  echo "<h3>Latest Conversation</h3>";
  echo "<b>Conversation ID:</b> " . $conv->conv_id . "<br>";
  echo "<b>Customer:</b> " . $cust->first_name . " " . $cust->last_name . "<br>";
  echo "<b>Company:</b> " . ($company ? $company->name : 'N/A') . "<br>";
  echo "<b>Message:</b> " . $conv->message . "<br>";
  echo "<b>Reminder Date:</b> " . $conv->reminder_date . "<br>";
  echo "<b>Status:</b> " . $conv->status . "<br>";
} else {
  echo "No conversation found for this customer.";
}
?>
