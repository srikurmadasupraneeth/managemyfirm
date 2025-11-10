<?php
include 'db.php';

$message = $_POST['message'];
$customer_id = $_POST['customer_id'];
$action_date = $_POST['action_date'];

// find latest action_id and increment by 1
$check = "SELECT MAX(action_id) AS last_id FROM action_items";
$result = $conn->query($check);
$row = $result->fetch_assoc();
$last_id = $row['last_id'] ?? 200; // start from 200 if none is there
$new_action_id = $last_id + 1;

$status = "active";

$sql = "INSERT INTO action_items (action_id, customer_id, message, action_date, status)
        VALUES ('$new_action_id', '$customer_id', '$message', '$action_date', '$status')";

if ($conn->query($sql) === TRUE) {
  echo "✅ Action item created successfully! (action_id: $new_action_id)";
} else {
  echo "❌ Error: " . $conn->error;
}

$conn->close();
?>
