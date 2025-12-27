<?php
session_start();

// Ensure user is logged in
if (!isset($_SESSION['loggedin'])) {
    die("You must be logged in to send a message.");
}

// Get message from form
$message = $_POST['message'];

// Database connection
$conn = new mysqli('localhost', 'root', '', 'munira');
if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}

// Use session info for name, email, and user_id
$user_id = $_SESSION['user_id'];
$name = $_SESSION['username'];
$email = $_SESSION['email'] ?? ''; // optional if you also stored email in session

// Prepare SQL statement
$stmt = $conn->prepare("INSERT INTO contact_messages (user_id, name, email, message, created_at) VALUES (?, ?, ?, ?, NOW())");
if ($stmt === false) {
    die('Error preparing statement: ' . $conn->error);
}

// Bind parameters and execute
$stmt->bind_param("isss", $user_id, $name, $email, $message);

if ($stmt->execute()) {
    echo "Your message has been sent successfully!";
} else {
    echo "Error: " . $stmt->error;
}

// Close connection
$stmt->close();
$conn->close();
?>
