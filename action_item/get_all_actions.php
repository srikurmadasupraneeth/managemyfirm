<?php
include 'db.php';

$customer_id = $_GET['customer_id'];
$status = $_GET['status'];

$sql = "SELECT act.*, cust.first_name, cust.last_name, comp.name AS company_name
        FROM action_items act
        LEFT JOIN customers cust ON act.customer_id = cust.id
        LEFT JOIN companies comp ON cust.company_id = comp.id
        WHERE 1=1";

if (!empty($customer_id)) {
  $sql .= " AND act.customer_id = '$customer_id'";
}

if (!empty($status)) {
  $sql .= " AND act.status = '$status'";
}

$sql .= " ORDER BY act.id DESC";

$result = $conn->query($sql);

if ($result->num_rows > 0) {
  echo "<h2>All Action Items</h2>";
  while ($row = $result->fetch_assoc()) {
    echo "Action ID: " . $row['action_id'] . " | ";
    echo "Customer: " . $row['first_name'] . " " . $row['last_name'] . " | ";
    echo "Company: " . $row['company_name'] . " | ";
    echo "Date: " . $row['action_date'] . " | ";
    echo "Status: " . $row['status'] . "<br>";
  }
} else {
  echo "No action items found!";
}

$conn->close();
?>
