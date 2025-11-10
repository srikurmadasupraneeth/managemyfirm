<?php
include 'db.php';

$name = $_POST['name'];
$website = $_POST['website'];
$phone = $_POST['phone'];
$support_email = $_POST['support_email'];

// check if email already exists
$checkEmail = "SELECT * FROM companies WHERE support_email='$support_email'";
$result = $conn->query($checkEmail);

if ($result->num_rows > 0) {
  die("Email already exists, use a differnet email for loggin in");
}

// inserting values to the companies
$sql = "INSERT INTO companies (name, website, phone, support_email)
        VALUES ('$name', '$website', '$phone', '$support_email')";

if ($conn->query($sql) === TRUE) {
  echo "✅ Company created successfully!";
} else {
  echo "Company is alreday registered, please check it " . $conn->error;
}

$conn->close();
?>
