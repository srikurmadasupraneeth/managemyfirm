<?php
include 'db.php';

$conv_id = $_GET['conv_id'];
$sql = "SELECT conv.*, cust.first_name, cust.last_name, comp.name AS company_name
        FROM conversations conv
        LEFT JOIN customers cust ON conv.customer_id = cust.id
        LEFT JOIN companies comp ON cust.company_id = comp.id
        WHERE conv.conv_id = '$conv_id'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
  echo "<h2>Conversation Search Result (conv_id: $conv_id)</h2>";
  while ($row = $result->fetch_assoc()) {
    echo "Conv ID: " . $row['conv_id'] . " | ";
    echo "Customer: " . $row['first_name'] . " " . $row['last_name'] . " | ";
    echo "Company: " . $row['company_name'] . " | ";
    echo "Message: " . $row['message'] . " | ";
    echo "Status: " . $row['status'] . "<br>";
  }
} else {
  echo "No conversation found with ID $conv_id.";
}

$conn->close();
?>
