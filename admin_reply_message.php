<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();

$conn = new mysqli("localhost", "root", "", "munira");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (!isset($_GET['id'])) {
    die("No message ID provided.");
}
$message_id = intval($_GET['id']);

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $reply = $_POST['admin_reply'];
    $stmt = $conn->prepare("UPDATE contact_messages SET admin_reply = ? WHERE id = ?");
    if (!$stmt) { die("Prepare failed: " . $conn->error); }
    $stmt->bind_param("si", $reply, $message_id);
    if (!$stmt->execute()) { die("Execute failed: " . $stmt->error); }
    $stmt->close();

    header("Location: admin_dashboard.php");
    exit();
}

// Fetch the message safely
$stmt = $conn->prepare("SELECT * FROM contact_messages WHERE id = ?");
if (!$stmt) { die("Prepare failed: " . $conn->error); }
$stmt->bind_param("i", $message_id);
$stmt->execute();
$result = $stmt->get_result();
if (!$result) { die("Get result failed: " . $stmt->error); }

$message = $result->fetch_assoc();
if (!$message) { die("Message not found."); }

$stmt->close();
$conn->close();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Reply to Message</title>
    <link href="css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
    <h3>Reply to <?= htmlspecialchars($message['name']); ?>'s Message</h3>
    <p><strong>Message:</strong> <?= htmlspecialchars($message['message']); ?></p>
<form method="post">
    <div class="mb-3">
        <label for="admin_reply" class="form-label">Your Reply</label>
        <textarea name="admin_reply" id="admin_reply" class="form-control" required><?= htmlspecialchars($message['admin_reply'] ?? ''); ?></textarea>
    </div>
    <button type="submit" class="btn btn-primary">Send Reply</button>
    <a href="admin_dashboard.php" class="btn btn-secondary">Cancel</a>
</form>
</body>
</html>
