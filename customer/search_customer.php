<?php
include '../db.php';

$search = $_GET['search'];
$customers = $db->customers;
$companies = $db->companies;

// search by first, middle, or last name (case-insensitive)
$query = [
  '$or' => [
    ['first_name' => ['$regex' => $search, '$options' => 'i']],
    ['middle_name' => ['$regex' => $search, '$options' => 'i']],
    ['last_name' => ['$regex' => $search, '$options' => 'i']]
  ]
];

$results = $customers->find($query);

echo "<h2>Search Results for '$search'</h2>";

foreach ($results as $cust) {
  $company = $companies->findOne(['_id' => $cust->company_id]);
  $company_name = $company ? $company->name : 'N/A';

  echo "Name: " . $cust->first_name . " " . $cust->middle_name . " " . $cust->last_name . " | ";
  echo "Company: " . $company_name . " | ";
  echo "Email: " . $cust->email . " | ";
  echo "Gender: " . $cust->gender . " | ";
  echo "Status: " . $cust->status . "<br>";
}
?>
