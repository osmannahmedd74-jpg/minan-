<?php
$servername = "localhost";
$username = "root";
$password = ""; // If you have no password, leave it empty
$dbname = "minandb"; // Replace with your database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}
?>
