<?php
session_start();

if (!isset($_SESSION['loggedin'])) {
    $_SESSION['contact_error'] = "You must be logged in to send a message.";
    header("Location: index.php#section_5");
    exit;
}

$message = trim($_POST['message']);

if ($message == '') {
    $_SESSION['contact_error'] = "Message cannot be empty.";
    header("Location: index.php#section_5");
    exit;
}

$conn = new mysqli('localhost', 'root', '', 'munira');
if ($conn->connect_error) {
    $_SESSION['contact_error'] = "Database connection failed.";
    header("Location: index.php#section_5");
    exit;
}

$user_id = $_SESSION['user_id'];
$name    = $_SESSION['username'];
$email   = $_SESSION['email'] ?? '';

$stmt = $conn->prepare("INSERT INTO contact_messages (user_id, name, email, message, created_at) VALUES (?, ?, ?, ?, NOW())");
$stmt->bind_param("isss", $user_id, $name, $email, $message);

if ($stmt->execute()) {
    $_SESSION['contact_success'] = "Message sent successfully!";
} else {
    $_SESSION['contact_error'] = "Failed to send message.";
}

$stmt->close();
$conn->close();

header("Location: index.php#section_5");
exit;
