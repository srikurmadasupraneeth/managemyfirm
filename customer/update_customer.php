<?php
include 'db.php';

$id = $_POST['id'];
$first_name = $_POST['first_name'];
$last_name = $_POST['last_name'];
$middle_name = $_POST['middle_name'];
$company_id = $_POST['company_id'];
$email = $_POST['email'];
$gender = $_POST['gender'];
$status = $_POST['status'];

// check if email already exists for another customer
$checkEmail = "SELECT * FROM customers WHERE email='$email' AND id != '$id'";
$result = $conn->query($checkEmail);

if ($result->num_rows > 0) {
  die("Error: Email already used by another customer!");
}

// update record
$sql = "UPDATE customers SET 
        first_name='$first_name',
        last_name='$last_name',
        middle_name='$middle_name',
        company_id='$company_id',
        email='$email',
        gender='$gender',
        status='$status'
        WHERE id='$id'";

if ($conn->query($sql) === TRUE) {
  echo "✅ Customer updated successfully!";
} else {
  echo "❌ Error updating record: " . $conn->error;
}

$conn->close();
?>
