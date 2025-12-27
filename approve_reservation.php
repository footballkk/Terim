<?php
$conn = new mysqli("localhost", "root", "", "munira");

$id = $_GET['id'];

$sql = "UPDATE reservations 
        SET admin_reply='Approved' 
        WHERE id=$id";

if ($conn->query($sql) === TRUE) {
    echo "Reservation approved successfully!";
} else {
    echo "Error: " . $conn->error;
}

$conn->close();
header("Location: admin_dashboard.php");
exit;
?>
