<?php
session_start();

// Database connection
$conn = new mysqli('localhost', 'root', '', 'munira');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Prepare SQL to fetch user by name
    $sql = "SELECT * FROM eshetu WHERE name = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $name);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();

        if (password_verify($password, $user['password'])) {
            // Store necessary session variables
            $_SESSION['loggedin'] = true;
            $_SESSION['username'] = $user['name'];
            $_SESSION['user_id'] = $user['id']; // <-- add this

            // Redirect to user dashboard
            header("Location: user_dashboard.php");
            exit();
        } else {
            echo "<p style='color:red;'>Invalid password.</p>";
        }
    } else {
        echo "<p style='color:red;'>No user found with this name.</p>";
    }

    $stmt->close();
}

$conn->close();
?>
