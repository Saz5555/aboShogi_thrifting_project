<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: loginNew.php");
    exit();
}

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "aboshoghi_thrifting";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

if (!isset($_GET['id'])) die("Product not found!");

$id = intval($_GET['id']);
$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$product = $stmt->get_result()->fetch_assoc();

if (!$product) die("Product does not exist!");

$price = $product["price"];
$discount = $product["discount"];
$newPrice = ($discount > 0) ? $price - ($price * ($discount / 100)) : $price;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"content="width=device-width, initial-scale=1.0">
    <title><?= $product['name'] ?> - AboShoghi Thrifting</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        .details-wrapper {
            padding: 40px 60px;
        }
        .details-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
            background: #16213e;
            padding: 30px;
            border-radius: 20px;
            border: 2px solid #e94560;
        }
        .product-image {
            width: 100%;
            height: 450px;
            object-fit: cover;
            border-radius: 15px;
            border: 2px solid #e94560;
        }
        .product-info-box h1 {
            color: #e94560;
            font-size: 32px;
            margin-bottom: 15px;
        }
        .new-price {
            color: #e94560;
            font-size: 32px;
            font-weight: bold;
        }
        .old-price {
            text-decoration: line-through;
            color: #888;
            font-size: 20px;
            margin-left: 10px;
        }
        .discount-badge {
            background: #e94560;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 14px;
            margin-left: 10px;
        }
        .description {
            margin-top: 25px;
            line-height: 1.8;
            color: #ccc;
        }
        .purchase-btn, .back-btn {
            display: inline-block;
            margin-top: 25px;
            padding: 12px 25px;
            border-radius: 30px;
            text-decoration: none;
            font-weight: bold;
            transition: 0.3s;
            border: none;
            cursor: pointer;
        }
        .purchase-btn {
            background: #e94560;
            color: white;
            margin-right: 15px;
        }
        .purchase-btn:hover {
            background: #ff6b8a;
            transform: scale(1.05);
        }
        .back-btn {
            background: #0f3460;
            color: #e94560;
            border: 1px solid #e94560;
        }
        .back-btn:hover {
            background: #e94560;
            color: white;
        }
        @media (max-width: 800px) {
            .details-grid { grid-template-columns: 1fr; }
            .product-image { height: 350px; }
            .details-wrapper { padding: 20px; }
        }
    </style>
</head>
<body>
    <div id="scroll-progress"></div>

    <div class="header">
        <div class="logo">
            <img src="images/logo.png" alt="AboShoghi Thrifting" onerror="this.src='https://via.placeholder.com/70x70'">
            <h1 style="display:inline-block;">AboShoghi Thrifting</h1>
        </div>
        <div class="nav">
            <a href="index.php">Home</a>
            <a href="userProducts.php">Products</a>
            <a href="aboutUS.php">About Us</a>
            <a href="contactForm.php">Contact</a>
            <?php if(isset($_SESSION['username'])): ?>
                <a href="logout.php">Logout (<?= $_SESSION['username'] ?>)</a>
            <?php else: ?>
                <a href="loginNew.php">Login</a>
                <a href="sign.php">Sign Up</a>
            <?php endif; ?>
        </div>
    </div>

    <div class="details-wrapper">
        <div class="details-grid">
            <img class="product-image" src="uploads/<?= $product['image'] ?>" alt="<?= $product['name'] ?>" onerror="this.src='https://via.placeholder.com/450x450?text=Product'">
            <div class="product-info-box">
                <h1><?= $product['name'] ?></h1>
                <div>
                    <?php if ($discount > 0): ?>
                        <span class="new-price">$<?= number_format($newPrice, 2) ?></span>
                        <span class="old-price">$<?= number_format($price, 2) ?></span>
                        <span class="discount-badge">-<?= $discount ?>%</span>
                    <?php else: ?>
                        <span class="new-price">$<?= number_format($price, 2) ?></span>
                    <?php endif; ?>
                </div>
                <div class="description">
                    <h3 style="color:#e94560;">Description:</h3>
                    <p><?= nl2br(htmlspecialchars($product['description'])) ?></p>
                </div>
                <?php if(isset($_SESSION['user_id'])): ?>
                    <form action="purchase.php" method="POST" style="display:inline;">
                        <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                        <input type="hidden" name="total_price" value="<?= $newPrice ?>">
                        <input type="hidden" name="user_id" value="<?= $_SESSION['user_id'] ?>">
                        <button type="submit" class="purchase-btn">🛒 Purchase Now</button>
                    </form>
                <?php else: ?>
                    <a href="loginNew.php" class="purchase-btn">🔐 Login to Purchase</a>
                <?php endif; ?>
                <a href="userProducts.php" class="back-btn">← Back to Products</a>
            </div>
        </div>
    </div>

    <div class="footer">
        <div class="footer-column">
            <h3>AboShoghi Thrifting</h3>
            <p>Giving fashion a second chance.</p>
        </div>
        <div class="footer-column">
            <h3>Contact</h3>
            <p>Email: support@aboshoghi.thrifting</p>
            <p>Phone: +963 958 689 690 </p>
        </div>
    </div>

    <button id="backTop">↑</button>
    <script src="js/main.js"></script>
</body>
</html>
<?php $conn->close(); ?>