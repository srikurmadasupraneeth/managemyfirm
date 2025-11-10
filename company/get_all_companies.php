<?php
include '../db.php';

$companies = $db->companies->find([], ['sort' => ['_id' => -1]]);

echo "<h2>All Companies</h2>";
foreach ($companies as $company) {
  echo "ID: " . $company->_id . " | ";
  echo "Name: " . $company->name . " | ";
  echo "Website: " . $company->website . " | ";
  echo "Phone: " . $company->phone . " | ";
  echo "Email: " . $company->support_email . "<br>";
}
?>
