<?php
// admin_dashboard.php

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "munira";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

// -------------------------
// Handle Add Food Form
// -------------------------
if(isset($_POST['add']) && !empty($_POST['name']) && isset($_FILES['food_image']) && $_FILES['food_image']['error'] === 0){
    
    $name = $_POST['name'];
    $category = $_POST['category'];

    // Check for duplicate first
    $check = $conn->prepare("SELECT id FROM menu_items WHERE name=? AND category=?");
    $check->bind_param("ss", $name, $category);
    $check->execute();
    $check->store_result();

    if($check->num_rows > 0){
        echo "<div class='alert alert-danger'>Food already exists in this category.</div>";
    } else {
        $imageName = time().'_'.basename($_FILES['food_image']['name']);
        $targetPath = "uploads/foods/".$imageName;

        if(move_uploaded_file($_FILES['food_image']['tmp_name'], $targetPath)){
            $stmt = $conn->prepare("INSERT INTO menu_items(name,description,price,discount_price,image,category) VALUES(?,?,?,?,?,?)");
            $stmt->bind_param("ssddss",
                $name,
                $_POST['desc'],
                $_POST['price'],
                $_POST['discount'],
                $imageName,
                $category
            );
            $stmt->execute();
            echo "<div class='alert alert-success'>Food added successfully!</div>";
        } else {
            echo "<div class='alert alert-danger'>Failed to upload image.</div>";
        }
    }
}

// -------------------------
// Fetch reservations
// -------------------------
$sql = "SELECT * FROM reservations ORDER BY created_at DESC";
$result = $conn->query($sql);

// -------------------------
// Fetch contact messages
// -------------------------
$sql2 = "SELECT * FROM contact_messages ORDER BY created_at DESC";
$result2 = $conn->query($sql2);
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Admin Dashboard</title>
    <link href="css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
<!-- Hamburger Menu -->
<nav class="navbar navbar-light bg-light mb-4">
    <div class="container-fluid">
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminMenu" aria-controls="adminMenu" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span> Admin Menu
        </button>
    </div>
</nav>

<div class="collapse" id="adminMenu">
    <div class="card card-body bg-light mb-4">
        <button class="btn btn-outline-primary me-2" onclick="showSection('addFood')">Add Food</button>
        <button class="btn btn-outline-secondary me-2" onclick="showSection('updatePrice')">Update Price</button>
    </div>
</div>

    <div class="row">
        <!-- Add Food Form -->
<div id="addFood" style="display:none;">
    <div id="addFood">
        <div class="col-lg-4 mb-4">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Add New Food</h5>
                </div>
                <div class="card-body">
                    <form method="post"  enctype="multipart/form-data">
                        <div class="mb-3">
                            <input name="name" placeholder="Food Name" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <textarea name="desc" placeholder="Description" class="form-control"></textarea>
                        </div>
                        <div class="mb-3">
                            <input name="price" type="number" step="0.01" placeholder="Price" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <input name="discount" type="number" step="0.01" placeholder="Discount Price" class="form-control">
                        </div>
                        <div class="mb-3">
                            <select name="category" class="form-select">
                                <option>Breakfast</option>
                                <option>Coffee</option>
                                <option>Lunch</option>
                                <option>Dinner</option>
                                <option>Dessert</option>
                                <option>Drinks</option>
                            </select>
                        </div>
                        <div class="mb-3">
    <input type="file" name="food_image" class="form-control" accept="image/*" required>
</div>
                        <button name="add" class="btn btn-success w-100">Add Food</button>
                    </form>
                </div>
            </div>
        </div>
        </div>
        </div>
<!-- Update Price Section -->
<div id="updatePrice" style="display:none;">
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-secondary text-white">
            <h5 class="mb-0">Update Food Prices</h5>
        </div>
        <div class="card-body table-responsive">
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Food Name</th>
                        <th>Current Price</th>
                        <th>Discount Price</th>
                        <th>Category</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <!-- <tbody> -->
                    <!-- <?php
                    // $menuItems = $conn->query("SELECT * FROM menu_items ORDER BY category, name");
                    // if($menuItems->num_rows > 0){
                        // while($item = $menuItems->fetch_assoc()){
                        //     echo "<tr>
                        //         <form method='post' action='update_price.php'>
                        //             <td>{$item['id']}</td>
                        //             <td>{$item['name']}</td>
                        //             <td>
                        //                 <input type='number' step='0.01' name='price' class='form-control' value='{$item['price']}' required>
                        //             </td>
                        //             <td>
                        //                 <input type='number' step='0.01' name='discount_price' class='form-control' value='{$item['discount_price']}'>
                        //             </td>
                        //             <td>{$item['category']}</td>
                        //       echo <<<HTML
                        //      <td>
                        //   <input type='hidden' name='id' value='{$item['id']}'>
                        //   <button type='submit' name='update_price' class='btn btn-primary btn-sm mb-1'>Update</button>
                        //   <a href='delete_food.php?id={$item['id']}' class='btn btn-danger btn-sm mb-1' onclick="return confirm('Are you sure you want to delete this food item?');">Delete</a>
                        //        </td>
                        //              HTML;
                        //         </form>
                        //     </tr>";
                    //     }
                    // } else {
                    //     echo "<tr><td colspan='6' class='text-center'>No menu items found</td></tr>";
                    // }
                    ?> -->
                <!-- </tbody> -->
                 <tbody>
    <?php
    $menuItems = $conn->query("SELECT * FROM menu_items ORDER BY category, name");
    if($menuItems->num_rows > 0){
        while($item = $menuItems->fetch_assoc()){
            ?>
            <tr>
                <form method='post' action='update_price.php'>
                    <td><?php echo $item['id']; ?></td>
                    <td><?php echo $item['name']; ?></td>
                    <td>
                        <input type='number' step='0.01' name='price' class='form-control' value='<?php echo $item['price']; ?>' required>
                    </td>
                    <td>
                        <input type='number' step='0.01' name='discount_price' class='form-control' value='<?php echo $item['discount_price']; ?>'>
                    </td>
                    <td><?php echo $item['category']; ?></td>
                    <td>
                        <input type='hidden' name='id' value='<?php echo $item['id']; ?>'>
                        <button type='submit' name='update_price' class='btn btn-primary btn-sm mb-1'>Update</button>
                        <a href='delete_food.php?id=<?php echo $item['id']; ?>' 
                           class='btn btn-danger btn-sm mb-1' 
                           onclick="return confirm('Are you sure you want to delete this food item?');">
                           Delete
                        </a>
                    </td>
                </form>
            </tr>
            <?php
        }
    } else {
        echo "<tr><td colspan='6' class='text-center'>No menu items found</td></tr>";
    }
    ?>
</tbody>
            </table>
        </div>
    </div>
</div>

        <!-- Reservations Table -->
        <div class="col-12 mb-4">
            <div class="card shadow-sm">
                <div class="card-header bg-warning text-dark">
                    <h5 class="mb-0">Restaurant Reservations</h5>
                </div>
                <div class="card-body table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Full Name</th>
                                <th>Phone</th>
                                <th>Time</th>
                                <th>Date</th>
                                <th>No. People</th>
                                <th>Message</th>
                                <th>Created At</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if ($result->num_rows > 0) {
                                while($row = $result->fetch_assoc()) {
                                    echo "<tr>
                                        <td>{$row['id']}</td>
                                        <td>{$row['full_name']}</td>
                                        <td>{$row['phone']}</td>
                                        <td>{$row['time']}</td>
                                        <td>{$row['date']}</td>
                                        <td>{$row['number_of_people']}</td>
                                        <td>{$row['message']}</td>
                                        <td>{$row['created_at']}</td>
                                        <td>
                                            <span class='badge " . 
                                                ($row['admin_reply'] == 'Approved' ? "bg-success" : 
                                                 ($row['admin_reply'] == 'Rejected' ? "bg-danger" : "bg-secondary")) . "'>
                                                {$row['admin_reply']}
                                            </span>
                                        </td>
                                        <td>
                                            <a href='approve_reservation.php?id={$row['id']}' class='btn btn-success btn-sm mb-1'>Approve</a>
                                            <a href='reject_reservation.php?id={$row['id']}' class='btn btn-warning btn-sm mb-1'>Reject</a>
                                            <a href='delete_reservation.php?id={$row['id']}' class='btn btn-danger btn-sm mb-1'
                                                onclick=\"return confirm('Are you sure you want to delete this reservation?');\">Delete</a>
                                            " . ($row['confirmation_sent'] == 0 
                                                ? "<a href='send_reservation_email.php?id={$row['id']}' class='btn btn-info btn-sm mb-1'>Send Email</a>" 
                                                : "<span class='badge bg-success'>Email Sent</span>") . "
                                        </td>
                                    </tr>";
                                }
                            } else {
                                echo "<tr><td colspan='10' class='text-center'>No reservations yet</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Contact Messages Table -->
    <div class="card shadow-sm">
        <div class="card-header bg-info text-white">
            <h5 class="mb-0">Contact Messages</h5>
        </div>
        <div class="card-body table-responsive">
            <table class="table table-bordered table-striped mt-3">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Message</th>
                        <th>Sent At</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($result2->num_rows > 0) {
                        while($row = $result2->fetch_assoc()) {
                            echo '<tr>
                                <td>'.$row['id'].'</td>
                                <td>'.$row['name'].'</td>
                                <td>'.$row['email'].'</td>
                                <td>'.$row['message'].'</td>
                                <td>'.$row['created_at'].'</td>
                                <td>
                                    <a href="admin_reply_message.php?id='.$row['id'].'" class="btn btn-primary btn-sm mb-1">Reply</a>
                                    <a href="delete_contact.php?id='.$row['id'].'" class="btn btn-danger btn-sm" onclick="return confirm(\'Delete this contact message?\');">Delete</a>
                                </td>
                            </tr>';
                        }
                    } else {
                        echo "<tr><td colspan='6' class='text-center'>No contact messages yet</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
      </div>
   </div>
<script>
function showSection(sectionId){
    // Only hide sections that are toggleable
    const toggleSections = ['addFood', 'updatePrice'];
    toggleSections.forEach(id => {
        document.getElementById(id).style.display = 'none';
    });

    // Show the selected section if it's toggleable
    if (toggleSections.includes(sectionId)) {
        document.getElementById(sectionId).style.display = 'block';
    }
}

</script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js"></script>
</body>
</html>

<?php
$conn->close();
?>
