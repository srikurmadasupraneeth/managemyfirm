<?php
$host = "localhost";
$user = "root";     
$pass = "testing@123";         
$dbname = "test_db"; 

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}
?>
