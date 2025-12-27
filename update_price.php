<?php
$conn = new mysqli("localhost", "root", "", "munira");
if($conn->connect_error) die("Connection failed: " . $conn->connect_error);

if(isset($_POST['update_price'])){
    $id = $_POST['id'];
    $price = $_POST['price'];
    $discount = $_POST['discount_price'] ?: NULL;

    $stmt = $conn->prepare("UPDATE menu_items SET price=?, discount_price=? WHERE id=?");
    $stmt->bind_param("ddi", $price, $discount, $id);
    $stmt->execute();
}

header("Location: admin_dashboard.php");
exit;
?>
