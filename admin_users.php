<?php
session_start();

if (!isset($_SESSION['username']) || $_SESSION['username'] !== 'admin') {
    header("Location: loginNew.php");
    exit();
}

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "aboshoghi_thrifting";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM users WHERE id=$id");
    header("Location: admin_users.php");
    exit();
}

$result = $conn->query("SELECT * FROM users");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin - Manage Users</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        .admin-container { padding: 40px 50px; }
        table { width: 100%; background: #16213e; border-radius: 15px; overflow: hidden; border-collapse: collapse; }
        table th { background: #0f3460; color: #e94560; padding: 15px; }
        table td { padding: 12px; text-align: center; border-bottom: 1px solid #0f3460; }
        .btn { padding: 8px 15px; border-radius: 8px; text-decoration: none; display: inline-block; margin: 3px; }
        .btn-delete { background: #ff5c5c; color: white; }
        .btn-delete:hover { background: #d63030; }
        h1 { color: #e94560; margin-bottom: 20px; }
    </style>
</head>
<body>
    <div class="header">
        <div class="logo">
            <img src="images/logo.png" alt="AboShoghi Thrifting">
            <h1 style="display:inline-block;">Admin Panel</h1>
        </div>
        <div class="nav">
            <a href="admin_products.php">Products</a>
            <a href="admin_users.php">Users</a>
            <a href="admin_orders.php">Orders</a>
            <a href="admin_feedback.php">Feedback</a>
            <a href="logout.php">Logout</a>
        </div>
    </div>

    <div class="admin-container">
        <h1>👥 Manage Users</h1>
        <table>
            <tr>
                <th>ID</th>
                <th>Username</th>
                <th>First Name</th>
                <th>Last Name</th>
                <th>Actions</th>
            </tr>
            <?php while($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= htmlspecialchars($row['username']) ?></td>
                <td><?= htmlspecialchars($row['FirstName']) ?></td>
                <td><?= htmlspecialchars($row['LastName']) ?></td>
                <td>
                    <a href="?delete=<?= $row['id'] ?>" class="btn btn-delete" onclick="return confirm('Delete this user?')">🗑️ Delete</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>
    <script src="js/main.js"></script>
</body>
</html>
<?php $conn->close(); ?>