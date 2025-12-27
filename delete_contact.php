<?php
// delete_contact.php
$conn = new mysqli("localhost", "root", "", "munira");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$id = intval($_GET['id']);

$sql = "DELETE FROM contact_messages WHERE id = $id";
$conn->query($sql);

$conn->close();

// Redirect back to admin dashboard
header("Location: admin_dashboard.php");
exit;
?>
