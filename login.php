<?php
include 'db_connection.php';

// Get form data
$email = $_POST['email'];
$password = $_POST['password'];

// Find user by email
$sql = "SELECT * FROM users WHERE email='$email'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    // User found
    $row = $result->fetch_assoc();

    // Verify password
    if (password_verify($password, $row['password'])) {
        header("location: payment.html");
        // Here you can start a session or redirect
        // Example: header("Location: dashboard.php");
    } else {
        echo "Invalid password.";
    }
} else {
    echo "No user found with that email.";
}

$conn->close();
?>
