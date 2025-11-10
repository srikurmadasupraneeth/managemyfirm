<?php
include 'db.php';

$customer_id = $_GET['customer_id'];
$sql = "SELECT conv.*, cust.first_name, cust.last_name, comp.name AS company_name
        FROM conversations conv
        LEFT JOIN customers cust ON conv.customer_id = cust.id
        LEFT JOIN companies comp ON cust.company_id = comp.id
        WHERE conv.customer_id = '$customer_id'
        ORDER BY conv.id DESC
        LIMIT 1";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
  $row = $result->fetch_assoc();
  echo "<h3>Latest Conversation</h3>";
  echo "<b>Conversation ID:</b> " . $row['conv_id'] . "<br>";
  echo "<b>Customer:</b> " . $row['first_name'] . " " . $row['last_name'] . "<br>";
  echo "<b>Company:</b> " . $row['company_name'] . "<br>";
  echo "<b>Message:</b> " . $row['message'] . "<br>";
  echo "<b>Reminder Date:</b> " . $row['reminder_date'] . "<br>";
  echo "<b>Status:</b> " . $row['status'] . "<br>";
} else {
  echo "No conversation found for this customer.";
}

$conn->close();
?>
