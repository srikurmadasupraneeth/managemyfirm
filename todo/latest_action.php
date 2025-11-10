<?php
include 'db.php';

$customer_id = $_GET['customer_id'];
$today = date('Y-m-d');
$sql = "SELECT act.*, cust.first_name, cust.last_name, comp.name AS company_name
        FROM action_items act
        LEFT JOIN customers cust ON act.customer_id = cust.id
        LEFT JOIN companies comp ON cust.company_id = comp.id
        WHERE act.customer_id = '$customer_id'
        AND act.action_date >= '$today'
        ORDER BY act.action_date ASC
        LIMIT 1";

$result = $conn->query($sql);

if ($result->num_rows > 0) {
  $row = $result->fetch_assoc();
  echo "<h3>Upcoming Action Item</h3>";
  echo "<b>Action ID:</b> " . $row['action_id'] . "<br>";
  echo "<b>Customer:</b> " . $row['first_name'] . " " . $row['last_name'] . "<br>";
  echo "<b>Company:</b> " . $row['company_name'] . "<br>";
  echo "<b>Message:</b> " . $row['message'] . "<br>";
  echo "<b>Action Date:</b> " . $row['action_date'] . "<br>";
  echo "<b>Status:</b> " . $row['status'] . "<br>";
} else {
  echo "No upcoming action item found for this customer.";
}

$conn->close();
?>
