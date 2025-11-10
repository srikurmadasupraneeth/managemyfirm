<?php
include '../db.php';

$name = $_GET['name'];
$companies = $db->companies;

$results = $companies->find([
  'name' => ['$regex' => $name, '$options' => 'i']
]);

echo "<h2>Search Results for '$name'</h2>";
foreach ($results as $company) {
  echo "ID: " . $company->_id . " | ";
  echo "Name: " . $company->name . " | ";
  echo "Website: " . $company->website . " | ";
  echo "Phone: " . $company->phone . " | ";
  echo "Email: " . $company->support_email . "<br>";
}
?>
