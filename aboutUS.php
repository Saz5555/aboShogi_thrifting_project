<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - AboShoghi Thrifting</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        .about-hero {
            text-align: center;
            padding: 60px 20px;
            background: linear-gradient(135deg, #16213e, #0f3460);
            margin-bottom: 40px;
        }
        .about-hero h1 {
            color: #e94560;
            font-size: 48px;
            margin-bottom: 20px;
        }
        .about-hero p {
            font-size: 20px;
            max-width: 800px;
            margin: 0 auto;
            color: #ccc;
        }
        .about-content {
            max-width: 1000px;
            margin: 0 auto;
            padding: 0 30px;
        }
        .mission-vision {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            margin: 40px 0;
        }
        .card {
            background: #16213e;
            padding: 30px;
            border-radius: 15px;
            border: 1px solid #e94560;
            text-align: center;
        }
        .card h3 {
            color: #e94560;
            font-size: 24px;
            margin-bottom: 15px;
        }
        .card p {
            color: #ccc;
            line-height: 1.7;
        }
        .values-list {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin: 40px 0;
        }
        .value-item {
            background: #0f3460;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
        }
        .value-item h4 {
            color: #e94560;
            font-size: 20px;
            margin-bottom: 10px;
        }
        .team-section {
            text-align: center;
            margin: 50px 0;
        }
        .team-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 30px;
            margin-top: 30px;
        }
        .team-member {
            background: #16213e;
            padding: 20px;
            border-radius: 15px;
        }
        .team-member img {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #e94560;
        }
        @media (max-width: 768px) {
            .about-hero h1 { font-size: 32px; }
            .about-hero p { font-size: 16px; }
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

    <div class="about-hero">
        <h1>♻️ About AboShoghi Thrifting</h1>
        <p>Giving fashion a second chance, one piece at a time.</p>
    </div>

    <div class="about-content">
        <div class="mission-vision">
            <div class="card">
                <h3>🎯 Our Mission</h3>
                <p>To make sustainable fashion accessible and affordable for everyone while reducing textile waste and promoting eco-conscious living.</p>
            </div>
            <div class="card">
                <h3>👁️ Our Vision</h3>
                <p>A world where fashion is circular, waste is minimized, and everyone can express their unique style without harming the planet.</p>
            </div>
        </div>

        <h2 style="color:#e94560; text-align:center;">Our Values</h2>
        <div class="values-list">
            <div class="value-item">
                <h4>🌍 Sustainability</h4>
                <p>We're committed to reducing fashion waste and promoting eco-friendly choices.</p>
            </div>
            <div class="value-item">
                <h4>💰 Affordability</h4>
                <p>Quality second-hand fashion at prices that won't break the bank.</p>
            </div>
            <div class="value-item">
                <h4>✨ Quality</h4>
                <p>Every item is carefully inspected and cleaned before reaching you.</p>
            </div>
            <div class="value-item">
                <h4>🤝 Community</h4>
                <p>Building a community of conscious consumers who love thrift shopping.</p>
            </div>
        </div>

        <div class="team-section">
            <h2 style="color:#e94560;">Meet Our Founder</h2>
            <div class="team-grid">
                <div class="team-member">
                    <img src="images/logo.png" alt="Founder" onerror="this.src='https://via.placeholder.com/120x120?text=AboShoghi'">
                    <h3 style="color:#e94560; margin-top:15px;">AboShoghi</h3>
                    <p>Founder & CEO</p>
                    <p style="color:#ccc; font-size:14px; margin-top:10px;">"I started this journey to prove that style doesn't have to come at the expense of our planet."</p>
                </div>
            </div>
        </div>

        <div class="card" style="margin: 40px 0;">
            <h3>📊 Our Impact So Far</h3>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 20px; margin-top: 20px;">
                <div>
                    <h2 style="color:#e94560; font-size: 36px;">5000+</h2>
                    <p>Items Saved</p>
                </div>
                <div>
                    <h2 style="color:#e94560; font-size: 36px;">1000+</h2>
                    <p>Happy Customers</p>
                </div>
                <div>
                    <h2 style="color:#e94560; font-size: 36px;">2.5T</h2>
                    <p>CO2 Reduced</p>
                </div>
            </div>
        </div>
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
            <p><a href="contactForm.php">Contact</a></p>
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