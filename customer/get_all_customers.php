<?php
include '../db.php';

$customers = $db->customers->find([], ['sort' => ['_id' => -1]]);
$companies = $db->companies;

echo "<h2>All Customers</h2>";

foreach ($customers as $cust) {
  $company = $companies->findOne(['_id' => $cust->company_id]);
  $company_name = $company ? $company->name : 'N/A';

  echo "Name: " . $cust->first_name . " " . $cust->middle_name . " " . $cust->last_name . " | ";
  echo "Company: " . $company_name . " | ";
  echo "Email: " . $cust->email . " | ";
  echo "Gender: " . $cust->gender . " | ";
  echo "Status: " . $cust->status . "<br>";
}
?>
