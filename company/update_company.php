<?php
include 'db.php';

$id = $_POST['id'];
$name = $_POST['name'];
$website = $_POST['website'];
$phone = $_POST['phone'];
$support_email = $_POST['support_email'];

// check if email exists for another company
$checkEmail = "SELECT * FROM companies WHERE support_email='$support_email' AND id != '$id'";
$result = $conn->query($checkEmail);

if ($result->num_rows > 0) {
  die("Error: Support email already used by another company!");
}

// update company
$sql = "UPDATE companies SET 
        name='$name', 
        website='$website', 
        phone='$phone', 
        support_email='$support_email'
        WHERE id='$id'";

if ($conn->query($sql) === TRUE) {
  echo "✅ Company updated successfully!";
} else {
  echo "❌ Error updating record: " . $conn->error;
}

$conn->close();
?>
