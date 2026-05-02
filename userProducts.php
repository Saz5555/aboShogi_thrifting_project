<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AboShoghi Thrifting - Products</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        .products-container {
            padding: 40px 50px;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 30px;
        }
        .product-card {
            background-color: #16213e;
            border: 1px solid #e94560;
            border-radius: 15px;
            overflow: hidden;
            transition: 0.3s;
            cursor: pointer;
            text-align: center;
        }
        .product-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 8px 25px rgba(233, 69, 96, 0.4);
        }
        .product-img {
            width: 100%;
            height: 280px;
            object-fit: cover;
        }
        .product-info {
            padding: 15px;
        }
        .product-info h3 {
            color: #e94560;
            font-size: 20px;
            margin-bottom: 10px;
        }
        .price-box {
            margin-top: 10px;
        }
        .new-price {
            color: #e94560;
            font-size: 24px;
            font-weight: bold;
        }
        .old-price {
            text-decoration: line-through;
            color: #888;
            font-size: 16px;
            margin-left: 8px;
        }
        .discount-badge {
            background: #e94560;
            color: white;
            padding: 3px 8px;
            border-radius: 20px;
            font-size: 12px;
            margin-left: 8px;
        }
        @media (max-width: 768px) {
            .products-container { padding: 20px; gap: 20px; }
        }
    </style>
</head>
<body>
    <div id="scroll-progress"></div>

    <div class="header">
        <div class="logo">
            <img src="images/logo.png" alt="AboShoghi Thrifting" onerror="this.src='https://via.placeholder.com/70x70?text=AST'">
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

    <h1 style="text-align:center; margin-top:30px; color:#e94560;">🛍️ Our Thrift Collection</h1>

    <?php
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "aboshoghi_thrifting";

    $conn = new mysqli($servername, $username, $password, $dbname);
    if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

    $products = $conn->query("SELECT * FROM products");
    ?>

    <div class="products-container">
        <?php while($row = $products->fetch_assoc()): ?>
            <div class="product-card" onclick="if(confirmPurchase('<?= addslashes($row['name']) ?>')) location.href='productDetails.php?id=<?= $row['id'] ?>'">
                <img class="product-img" src="uploads/<?= $row['image'] ?>" alt="<?= $row['name'] ?>" onerror="this.src='https://via.placeholder.com/280x280?text=Product'">
                <div class="product-info">
                    <h3><?= $row['name'] ?></h3>
                    <div class="price-box">
                        <?php 
                            $price = $row['price'];
                            $discount = $row['discount']; 
                            $newPrice = $price - ($price * ($discount / 100));
                        ?>
                        <?php if ($discount > 0): ?>
                            <span class="new-price">$<?= number_format($newPrice, 2) ?></span>
                            <span class="old-price">$<?= number_format($price, 2) ?></span>
                            <span class="discount-badge">-<?= $discount ?>%</span>
                        <?php else: ?>
                            <span class="new-price">$<?= number_format($price, 2) ?></span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    </div>

    <div class="footer">
        <div class="footer-column">
            <h3>AboShoghi Thrifting</h3>
            <p>Giving fashion a second chance. Sustainable, affordable, unique.</p>
        </div>
        <div class="footer-column">
            <h3>Quick Links</h3>
            <p><a href="userProducts.php">Shop Now</a></p>
            <p><a href="aboutUS.php">About Us</a></p>
        </div>
        <div class="footer-column">
            <h3>Contact</h3>
            <p>Email: support@aboshoghi.thrifting</p>
            <p>Phone: +963 958 689 690</p>
        </div>
    </div>

    <button id="backTop">↑</button>
    <script src="js/main.js"></script>
</body>
</html>
<?php $conn->close(); ?>