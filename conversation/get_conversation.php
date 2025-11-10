<?php
include 'db.php';

$id = $_GET['id'];
$sql = "SELECT conv.*, cust.first_name, cust.last_name, comp.name AS company_name
        FROM conversations conv
        LEFT JOIN customers cust ON conv.customer_id = cust.id
        LEFT JOIN companies comp ON cust.company_id = comp.id
        WHERE conv.id = '$id'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
  $row = $result->fetch_assoc();
  echo "<h2>Conversation Details</h2>";
  echo "Conversation ID: " . $row['conv_id'] . "<br>";
  echo "Customer: " . $row['first_name'] . " " . $row['last_name'] . "<br>";
  echo "Company: " . $row['company_name'] . "<br>";
  echo "Message: " . $row['message'] . "<br>";
  echo "Reminder Date: " . $row['reminder_date'] . "<br>";
  echo "Status: " . $row['status'] . "<br>";
} else {
  echo "❌ Conversation not found!";
}

$conn->close();
?>
