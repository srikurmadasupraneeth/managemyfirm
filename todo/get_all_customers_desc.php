<?php
include '../db.php';

$customers = $db->customers->find([], ['sort' => ['_id' => -1]]);
$companies = $db->companies;

echo "<h3>All Customers (Newest First)</h3>";

foreach ($customers as $cust) {
  $company = $companies->findOne(['_id' => $cust->company_id]);
  $company_name = $company ? $company->name : 'N/A';

  echo "ID: " . $cust->_id . " | ";
  echo "Name: " . $cust->first_name . " " . $cust->middle_name . " " . $cust->last_name . " | ";
  echo "Company: " . $company_name . " | ";
  echo "Email: " . $cust->email . " | ";
  echo "Status: " . $cust->status . "<br>";
}
?>
