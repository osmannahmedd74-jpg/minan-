<?php
session_start(); // Start session
include 'db_connection.php';

// Get form data
$email = $_POST['email'];
$password = $_POST['password'];

// Find user by email
$sql = "SELECT * FROM admins WHERE email='$email'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    // User found
    $row = $result->fetch_assoc();

    // Verify password
    if (password_verify($password, $row['password'])) {
        // Store user info in session
        $_SESSION['admin_email'] = $row['email'];

        // Redirect to admin page
        header("Location: admin.html");
        exit();
    } else {
        echo "Invalid password.";
    }
} else {
    echo "No user found with that email.";
}

$conn->close();
?>
