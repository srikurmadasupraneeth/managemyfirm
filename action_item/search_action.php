<?php
include 'db.php';

$action_id = $_GET['action_id'];
$sql = "SELECT act.*, cust.first_name, cust.last_name, comp.name AS company_name
        FROM action_items act
        LEFT JOIN customers cust ON act.customer_id = cust.id
        LEFT JOIN companies comp ON cust.company_id = comp.id
        WHERE act.action_id = '$action_id'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
  echo "<h2>Search Result (action_id: $action_id)</h2>";
  while ($row = $result->fetch_assoc()) {
    echo "Action ID: " . $row['action_id'] . " | ";
    echo "Customer: " . $row['first_name'] . " " . $row['last_name'] . " | ";
    echo "Company: " . $row['company_name'] . " | ";
    echo "Message: " . $row['message'] . " | ";
    echo "Date: " . $row['action_date'] . " | ";
    echo "Status: " . $row['status'] . "<br>";
  }
} else {
  echo "No action item found with ID $action_id.";
}

$conn->close();
?>
