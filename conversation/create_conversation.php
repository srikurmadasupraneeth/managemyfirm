<?php
include 'db.php';

$message = $_POST['message'];
$customer_id = $_POST['customer_id'];
$reminder_date = $_POST['reminder_date'];

// find latest conv_id and increment it by 1
$check = "SELECT MAX(conv_id) AS last_id FROM conversations";
$result = $conn->query($check);
$row = $result->fetch_assoc();
$last_id = $row['last_id'] ?? 100;
$new_conv_id = $last_id + 1;

$status = "active";

$sql = "INSERT INTO conversations (conv_id, customer_id, message, reminder_date, status)
        VALUES ('$new_conv_id', '$customer_id', '$message', '$reminder_date', '$status')";

if ($conn->query($sql) === TRUE) {
  echo "✅ Conversation created successfully! (conv_id: $new_conv_id)";
} else {
  echo "❌ Error: " . $conn->error;
}

$conn->close();
?>
