<?php
include 'db.php';

$id = $_GET['id'];
$sql = "SELECT act.*, cust.first_name, cust.last_name, comp.name AS company_name
        FROM action_items act
        LEFT JOIN customers cust ON act.customer_id = cust.id
        LEFT JOIN companies comp ON cust.company_id = comp.id
        WHERE act.id = '$id'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
  $row = $result->fetch_assoc();
  echo "<h2>Action Item Details</h2>";
  echo "Action ID: " . $row['action_id'] . "<br>";
  echo "Customer: " . $row['first_name'] . " " . $row['last_name'] . "<br>";
  echo "Company: " . $row['company_name'] . "<br>";
  echo "Message: " . $row['message'] . "<br>";
  echo "Action Date: " . $row['action_date'] . "<br>";
  echo "Status: " . $row['status'] . "<br>";
} else {
  echo "❌ Action item not found!";
}

$conn->close();
?>
