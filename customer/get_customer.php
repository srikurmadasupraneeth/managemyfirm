<?php
include 'db.php';

$id = $_GET['id'];
$sql = "SELECT c.*, comp.name AS company_name 
        FROM customers c 
        LEFT JOIN companies comp ON c.company_id = comp.id 
        WHERE c.id='$id'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
  $row = $result->fetch_assoc();
  echo "<h2>Customer Details</h2>";
  echo "ID: " . $row['id'] . "<br>";
  echo "First Name: " . $row['first_name'] . "<br>";
  echo "Middle Name: " . $row['middle_name'] . "<br>";
  echo "Last Name: " . $row['last_name'] . "<br>";
  echo "Company: " . $row['company_name'] . "<br>";
  echo "Email: " . $row['email'] . "<br>";
  echo "Gender: " . $row['gender'] . "<br>";
  echo "Status: " . $row['status'] . "<br>";
} else {
  echo "❌ Customer not found!";
}

$conn->close();
?>
