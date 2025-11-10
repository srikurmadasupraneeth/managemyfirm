<?php
include '../db.php';

$id = $_GET['id'];
$companies = $db->companies;
$company = $companies->findOne(['_id' => new MongoDB\BSON\ObjectId($id)]);

if ($company) {
  echo "<h2>Company Details</h2>";
  echo "ID: " . $company->_id . "<br>";
  echo "Name: " . $company->name . "<br>";
  echo "Website: " . $company->website . "<br>";
  echo "Phone: " . $company->phone . "<br>";
  echo "Support Email: " . $company->support_email . "<br>";
} else {
  echo "Company not found!";
}
?>
