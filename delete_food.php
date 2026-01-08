<?php
// delete_food.php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "munira";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

if(isset($_GET['id'])){
    $id = intval($_GET['id']);
    
    // Optional: remove the image file too
    $res = $conn->query("SELECT image FROM menu_items WHERE id=$id");
    if($res && $res->num_rows > 0){
        $row = $res->fetch_assoc();
        if(file_exists('uploads/foods/'.$row['image'])){
            unlink('uploads/foods/'.$row['image']);
        }
    }

    $conn->query("DELETE FROM menu_items WHERE id=$id");
}

$conn->close();
header("Location: admin_dashboard.php");
exit;
?>
