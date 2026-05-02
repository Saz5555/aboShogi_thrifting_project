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

$orders = $conn->query("SELECT orders.*, products.name as product_name, users.username as user_name FROM orders JOIN products ON orders.product_id = products.id JOIN users ON orders.user_id = users.id ORDER BY orders.id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin - Manage Orders</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        .admin-container { padding: 40px 50px; }
        table { width: 100%; background: #16213e; border-radius: 15px; overflow: hidden; border-collapse: collapse; }
        table th { background: #0f3460; color: #e94560; padding: 15px; }
        table td { padding: 12px; text-align: center; border-bottom: 1px solid #0f3460; }
        h1 { color: #e94560; margin-bottom: 20px; }
        .status { background: #e94560; padding: 5px 12px; border-radius: 20px; font-size: 12px; display: inline-block; }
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
        <h1>📦 Manage Orders</h1>
        <table>
            <tr>
                <th>Order ID</th>
                <th>Product</th>
                <th>Customer</th>
                <th>Total Price</th>
                <th>Order Date</th>
                <th>Status</th>
            </tr>
            <?php while($row = $orders->fetch_assoc()): ?>
            <tr>
                <td>#<?= $row['id'] ?></td>
                <td><?= htmlspecialchars($row['product_name']) ?></td>
                <td><?= htmlspecialchars($row['user_name']) ?></td>
                <td>$<?= number_format($row['total_price'], 2) ?></td>
                <td><?= $row['order_date'] ?></td>
                <td><span class="status">✅ Completed</span></td>
            </tr>
            <?php endwhile; ?>
        </table>
        <?php if($orders->num_rows == 0): ?>
            <p style="text-align:center; color:#ccc;">No orders yet.</p>
        <?php endif; ?>
    </div>
    <script src="js/main.js"></script>
</body>
</html>
<?php $conn->close(); ?>