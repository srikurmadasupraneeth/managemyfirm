<?php
include 'db.php';

$sql = "SELECT c.*, comp.name AS company_name 
        FROM customers c 
        LEFT JOIN companies comp ON c.company_id = comp.id 
        ORDER BY c.id DESC";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
  echo "<h2>All Customers</h2>";
  while ($row = $result->fetch_assoc()) {
    echo "ID: " . $row['id'] . " | ";
    echo "Name: " . $row['first_name'] . " " . $row['middle_name'] . " " . $row['last_name'] . " | ";
    echo "Company: " . $row['company_name'] . " | ";
    echo "Email: " . $row['email'] . " | ";
    echo "Gender: " . $row['gender'] . " | ";
    echo "Status: " . $row['status'] . "<br>";
  }
} else {
  echo "No customers found!";
}

$conn->close();
?>
