<?php
include '../db.php';

$id = $_GET['id'];
$customers = $db->customers;
$companies = $db->companies;

// get the customer
$customer = $customers->findOne(['_id' => new MongoDB\BSON\ObjectId($id)]);

if ($customer) {
  // get the company name first 
  $company = $companies->findOne(['_id' => $customer->company_id]);
  $company_name = $company ? $company->name : 'N/A';

  echo "<h2>Customer Details</h2>";
  echo "First Name: " . $customer->first_name . "<br>";
  echo "Middle Name: " . $customer->middle_name . "<br>";
  echo "Last Name: " . $customer->last_name . "<br>";
  echo "Company: " . $company_name . "<br>";
  echo "Email: " . $customer->email . "<br>";
  echo "Gender: " . $customer->gender . "<br>";
  echo "Status: " . $customer->status . "<br>";
} else {
  echo "Customer not found!";
}
?>
