<?php
include 'db.php';

$first_name = $_POST['first_name'];
$last_name = $_POST['last_name'];
$middle_name = $_POST['middle_name'];
$company_id = $_POST['company_id'];
$support_email = $_POST['support_email'];
$gender = $_POST['gender'];
$status = $_POST['status']; 

// check if email already exists
$checkEmail = "SELECT * FROM customers WHERE support_email='$support_email'";
$result = $conn->query($checkEmail);

if ($result->num_rows > 0) {
  die("Error: Email already exists!");
}

// inserting new customer
$sql = "INSERT INTO customers (first_name, last_name, middle_name, company_id,support_email, gender, status)
        VALUES ('$first_name', '$last_name', '$middle_name', '$company_id', '$support_email', '$gender', '$status')";

if ($conn->query($sql) === TRUE) {
  echo "✅ Customer created successfully!";
} else {
  echo "❌ Error: " . $conn->error;
}

$conn->close();
?>
