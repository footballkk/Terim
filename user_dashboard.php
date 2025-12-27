<?php
session_start();
if (!isset($_SESSION['loggedin'])) {
    header("Location: login.html");
    exit();
}

$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];

$conn = new mysqli('localhost', 'root', '', 'munira');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch user reservations
$sql_reservations = "SELECT * FROM reservations WHERE user_id = ? ORDER BY created_at DESC";
$stmt_res = $conn->prepare($sql_reservations);
$stmt_res->bind_param("i", $user_id);
$stmt_res->execute();
$reservations = $stmt_res->get_result();

// Fetch user contact messages
$sql_contacts = "SELECT * FROM contact_messages WHERE user_id = ? ORDER BY created_at DESC";
$stmt_contact = $conn->prepare($sql_contacts);
$stmt_contact->bind_param("i", $user_id);
$stmt_contact->execute();
$contacts = $stmt_contact->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>User Dashboard</title>
<!-- Google Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600&display=swap" rel="stylesheet">
<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body {
    font-family: 'Plus Jakarta Sans', sans-serif;
    background: #f0f2f5;
    min-height: 100vh;
}

.navbar {
    background: #343a40;
}

.navbar a {
    color: #fff;
}

.container h3 {
    margin-top: 2rem;
    margin-bottom: 1rem;
    font-weight: 600;
    color: #333;
}

.table th, .table td {
    vertical-align: middle;
}

.table thead {
    background-color: #343a40;
    color: #fff;
}

.status-pending {
    color: #ffc107;
    font-weight: 600;
}

.status-approved {
    color: #28a745;
    font-weight: 600;
}

.status-rejected {
    color: #dc3545;
    font-weight: 600;
}

.card {
    margin-bottom: 2rem;
    border-radius: 12px;
    box-shadow: 0 6px 15px rgba(0,0,0,0.1);
}

.card-header {
    background-color: #ff7f50;
    color: #fff;
    font-weight: 600;
    font-size: 1.2rem;
    border-radius: 12px 12px 0 0;
}

@media (max-width: 768px) {
    .table-responsive {
        font-size: 0.9rem;
    }
}
</style>
</head>
<body>

<nav class="navbar navbar-expand-lg">
  <div class="container">
    <a class="navbar-brand" href="#">Welcome, <?php echo htmlspecialchars($username); ?></a>
    <div class="ms-auto">
      <a href="index.html" class="btn btn-outline-light btn-sm">Logout</a>
    </div>
  </div>
</nav>

<div class="container">

  <!-- Reservations Card -->
  <div class="card">
    <div class="card-header">My Reservations</div>
    <div class="card-body table-responsive">
      <table class="table table-bordered table-striped">
        <thead>
          <tr>
            <th>ID</th>
            <th>Date</th>
            <th>Time</th>
            <th>People</th>
            <th>Message</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
          <?php if ($reservations->num_rows > 0): ?>
            <?php while($row = $reservations->fetch_assoc()): ?>
              <tr>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo $row['date']; ?></td>
                <td><?php echo $row['time']; ?></td>
                <td><?php echo $row['number_of_people']; ?></td>
                <td><?php echo htmlspecialchars($row['message']); ?></td>
                <td class="<?php
                    $reply = $row['admin_reply'];
                    if ($reply == "Approved") echo 'status-approved';
                    elseif ($reply == "Rejected") echo 'status-rejected';
                    else echo 'status-pending';
                ?>">
                    <?php echo htmlspecialchars($row['admin_reply'] ?? 'Pending'); ?>
                </td>
              </tr>
            <?php endwhile; ?>
          <?php else: ?>
            <tr><td colspan="6" class="text-center">No reservations found</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- Contact Messages Card -->
  <div class="card">
    <div class="card-header">My Contact Messages</div>
    <div class="card-body table-responsive">
      <table class="table table-bordered table-striped">
        <thead>
          <tr>
            <th>ID</th>
            <th>Message</th>
            <th>Admin Reply</th>
            <th>Sent At</th>
          </tr>
        </thead>
        <tbody>
          <?php if ($contacts->num_rows > 0): ?>
            <?php while($row = $contacts->fetch_assoc()): ?>
              <tr>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo htmlspecialchars($row['message']); ?></td>
                <td><?php echo htmlspecialchars($row['admin_reply'] ?? 'No reply yet'); ?></td>
                <td><?php echo $row['created_at']; ?></td>
              </tr>
            <?php endwhile; ?>
          <?php else: ?>
            <tr><td colspan="4" class="text-center">No messages found</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>

</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php
$stmt_res->close();
$stmt_contact->close();
$conn->close();
?>
