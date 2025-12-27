<?php
$conn = new mysqli("localhost", "root", "", "munira");

$id = $_GET['id'];

$sql = "UPDATE reservations 
        SET admin_reply='Rejected' 
        WHERE id=$id";

if ($conn->query($sql) === TRUE) {
    echo "Reservation rejected successfully!";
} else {
    echo "Error: " . $conn->error;
}

$conn->close();
header("Location: admin_dashboard.php");
exit;
?>
