<?php
include 'db.php';

$customer_id = $_GET['customer_id'];
$status = $_GET['status'];
$sql = "SELECT conv.*, cust.first_name, cust.last_name, comp.name AS company_name
        FROM conversations conv
        LEFT JOIN customers cust ON conv.customer_id = cust.id
        LEFT JOIN companies comp ON cust.company_id = comp.id
        WHERE 1=1";

if (!empty($customer_id)) {
  $sql .= " AND conv.customer_id = '$customer_id'";
}

if (!empty($status)) {
  $sql .= " AND conv.status = '$status'";
}

$sql .= " ORDER BY conv.id DESC";

$result = $conn->query($sql);

if ($result->num_rows > 0) {
  echo "<h2>All Conversations</h2>";
  while ($row = $result->fetch_assoc()) {
    echo "Conv ID: " . $row['conv_id'] . " | ";
    echo "Customer: " . $row['first_name'] . " " . $row['last_name'] . " | ";
    echo "Company: " . $row['company_name'] . " | ";
    echo "Status: " . $row['status'] . " | ";
    echo "Reminder: " . $row['reminder_date'] . "<br>";
  }
} else {
  echo "No conversations found!";
}

$conn->close();
?>
