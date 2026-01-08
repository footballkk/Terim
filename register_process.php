<?php
session_start(); // Start the session

// Collect form data
$Name = $_POST['name'];
$Email = $_POST['email'];
$Password = $_POST['password'];

// Hash the password
$hashedPassword = password_hash($Password, PASSWORD_DEFAULT);

// Connect to MySQL
$conn = new mysqli('localhost', 'root', '', 'munira');

if ($conn->connect_error) {
    $_SESSION['register_error'] = 'Database connection failed: ' . $conn->connect_error;
    header("Location: register.php");
    exit;
}

// Prepare the SQL statement
$stmt = $conn->prepare("INSERT INTO eshetu(name, email, password) VALUES (?, ?, ?)");

if ($stmt === false) {
    $_SESSION['register_error'] = 'Error preparing statement: ' . $conn->error;
    header("Location: register.php");
    exit;
}

// Bind parameters and execute
$stmt->bind_param("sss", $Name, $Email, $hashedPassword);

if ($stmt->execute()) {
    // Registration successful
    $_SESSION['register_success'] = "You have registered successfully!";
} else {
    // Registration failed
    $_SESSION['register_error'] = "Error: " . $stmt->error;
}

// Close connections
$stmt->close();
$conn->close();

// Redirect back to the registration page to show message
header("Location: register.php");
exit;
?>
