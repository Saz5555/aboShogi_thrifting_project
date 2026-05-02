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

$editMode = false;
$editData = ['id'=>'','name'=>'','description'=>'','price'=>'','discount'=>'','image'=>''];

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_product'])) {
    $name = $conn->real_escape_string($_POST['name']);
    $desc = $conn->real_escape_string($_POST['description']);
    $price = $conn->real_escape_string($_POST['price']);
    $discount = $conn->real_escape_string($_POST['discount']);
    
    if (!is_dir('uploads')) mkdir('uploads');
    
    $imageName = time() . '_' . basename($_FILES["image"]["name"]);
    $targetPath = "uploads/" . $imageName;
    move_uploaded_file($_FILES["image"]["tmp_name"], $targetPath);
    
    $conn->query("INSERT INTO products (name, price, discount, description, image) VALUES ('$name', '$price', '$discount', '$desc', '$imageName')");
    header("Location: admin_products.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['edit_product'])) {
    $id = $_POST['id'];
    $name = $conn->real_escape_string($_POST['name']);
    $desc = $conn->real_escape_string($_POST['description']);
    $price = $conn->real_escape_string($_POST['price']);
    $discount = $conn->real_escape_string($_POST['discount']);
    $image = $_POST['old_image'];
    
    if (!empty($_FILES["image"]["name"])) {
        $imageName = time() . '_' . basename($_FILES["image"]["name"]);
        $targetPath = "uploads/" . $imageName;
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $targetPath)) {
            if (file_exists("uploads/" . $_POST['old_image']) && $_POST['old_image'] != 'default.jpg') {
                unlink("uploads/" . $_POST['old_image']);
            }
            $image = $imageName;
        }
    }
    
    $conn->query("UPDATE products SET name='$name', description='$desc', price='$price', discount='$discount', image='$image' WHERE id=$id");
    header("Location: admin_products.php");
    exit();
}

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $res = $conn->query("SELECT image FROM products WHERE id=$id");
    if ($row = $res->fetch_assoc()) {
        if (file_exists("uploads/" . $row['image']) && $row['image'] != 'default.jpg') {
            unlink("uploads/" . $row['image']);
        }
    }
    $conn->query("DELETE FROM products WHERE id=$id");
    header("Location: admin_products.php");
    exit();
}

if (isset($_GET['edit'])) {
    $editMode = true;
    $id = $_GET['edit'];
    $res = $conn->query("SELECT * FROM products WHERE id=$id");
    if ($res->num_rows > 0) $editData = $res->fetch_assoc();
}

$result = $conn->query("SELECT * FROM products");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin - Manage Products</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        .admin-container { padding: 40px 50px; }
        .form-container { background: #16213e; padding: 25px; border-radius: 15px; margin-bottom: 30px; }
        .form-container input, .form-container textarea { width: 100%; padding: 12px; margin: 10px 0; border-radius: 8px; border: none; background: #0f3460; color: white; }
        .form-container input[type="submit"] { background: #e94560; cursor: pointer; font-weight: bold; }
        .form-container input[type="submit"]:hover { background: #ff6b8a; }
        .btn { padding: 8px 15px; border-radius: 8px; border: none; cursor: pointer; text-decoration: none; display: inline-block; margin: 5px; font-weight: bold; }
        .btn-edit { background: #4da3ff; color: white; }
        .btn-delete { background: #ff5c5c; color: white; }
        .btn-add { background: #e94560; color: white; }
        table { width: 100%; background: #16213e; border-radius: 15px; overflow: hidden; border-collapse: collapse; }
        table th { background: #0f3460; color: #e94560; padding: 12px; }
        table td { padding: 12px; text-align: center; border-bottom: 1px solid #0f3460; }
        table img { width: 60px; height: 60px; object-fit: cover; border-radius: 8px; }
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
        <h1 style="color:#e94560;">🛍️ Manage Thrift Products</h1>

        <div class="form-container">
            <h2><?= $editMode ? 'Edit Product' : 'Add New Product' ?></h2>
            <form method="post" enctype="multipart/form-data">
                <?php if($editMode): ?>
                    <input type="hidden" name="id" value="<?= $editData['id'] ?>">
                    <input type="hidden" name="old_image" value="<?= $editData['image'] ?>">
                <?php endif; ?>
                
                <input type="text" name="name" placeholder="Product Name" value="<?= $editMode ? htmlspecialchars($editData['name']) : '' ?>" required>
                <textarea name="description" placeholder="Description" rows="4" required><?= $editMode ? htmlspecialchars($editData['description']) : '' ?></textarea>
                <input type="number" name="price" step="0.01" placeholder="Price ($)" value="<?= $editMode ? $editData['price'] : '' ?>" required>
                <input type="number" name="discount" step="0.01" placeholder="Discount (%)" value="<?= $editMode ? $editData['discount'] : '0' ?>">
                <input type="file" name="image" accept="image/*" <?= $editMode ? '' : 'required' ?>>
                <input type="submit" name="<?= $editMode ? 'edit_product' : 'add_product' ?>" value="<?= $editMode ? 'Update Product' : 'Add Product' ?>">
                <?php if($editMode): ?>
                    <a href="admin_products.php" class="btn" style="background:#777; color:white;">Cancel</a>
                <?php endif; ?>
            </form>
        </div>

        <table>
            <tr>
                <th>ID</th>
                <th>Image</th>
                <th>Name</th>
                <th>Price</th>
                <th>Discount</th>
                <th>Final Price</th>
                <th>Actions</th>
            </tr>
            <?php while($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><img src="uploads/<?= $row['image'] ?>" onerror="this.src='https://via.placeholder.com/60x60'"></td>
                <td><?= htmlspecialchars($row['name']) ?></td>
                <td>$<?= number_format($row['price'], 2) ?></td>
                <td><?= $row['discount'] ?>%</td>
                <td>$<?= number_format($row['price'] * (1 - $row['discount']/100), 2) ?></td>
                <td>
                    <a href="?edit=<?= $row['id'] ?>" class="btn btn-edit">✏️ Edit</a>
                    <a href="?delete=<?= $row['id'] ?>" class="btn btn-delete" onclick="return confirm('Delete this product?')">🗑️ Delete</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>

    <script src="js/main.js"></script>
</body>
</html>
<?php $conn->close(); ?>