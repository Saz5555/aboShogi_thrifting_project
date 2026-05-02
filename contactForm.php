<?php
session_start();
$username = isset($_SESSION['username']) ? $_SESSION['username'] : '';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact - AboShoghi Thrifting</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        .contact-form-container {
            max-width: 700px;
            margin: 50px auto;
            background: #16213e;
            padding: 40px;
            border-radius: 20px;
            border: 1px solid #e94560;
        }
        .contact-form-container h1 {
            color: #e94560;
            text-align: center;
            margin-bottom: 30px;
        }
        .contact-form-container label {
            color: #e94560;
            display: block;
            margin: 15px 0 5px;
        }
        .contact-form-container input,
        .contact-form-container textarea {
            width: 100%;
            padding: 12px;
            border-radius: 10px;
            border: none;
            background: #0f3460;
            color: white;
            font-size: 16px;
            box-sizing: border-box;
        }
        .contact-form-container textarea {
            min-height: 150px;
            resize: vertical;
        }
        .contact-form-container input[type="submit"] {
            background: #e94560;
            color: white;
            font-weight: bold;
            cursor: pointer;
            margin-top: 20px;
            transition: 0.3s;
        }
        .contact-form-container input[type="submit"]:hover {
            background: #ff6b8a;
            transform: scale(1.02);
        }
        .info-box {
            text-align: center;
            margin-bottom: 20px;
            padding: 15px;
            background: #0f3460;
            border-radius: 10px;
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

    <div class="contact-form-container">
        <h1>📬 Contact Us</h1>
        <div class="info-box">
            <p>📧 support@aboshoghi.thrifting</p>
            <p>📞 +963 958 689 690 </p>
            <p>📍 Damascus, Syria</p>
        </div>
        <form action="submitContact.php" method="post">
            <label>Username:</label>
            <input type="text" name="name" value="<?= htmlspecialchars($username) ?>" readonly>

            <label>Message:</label>
            <textarea name="message" placeholder="Tell us about your thrift experience or ask a question..." required></textarea>

            <input type="submit" value="Send Message">
        </form>
    </div>

    <div class="footer">
        <div class="footer-column">
            <h3>AboShoghi Thrifting</h3>
            <p>Giving fashion a second chance.</p>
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