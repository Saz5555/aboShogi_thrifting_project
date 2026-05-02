<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AboShoghi Thrifting - Home</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        .gallery {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            padding: 20px 50px;
        }
        .gallery img {
            width: 100%;
            height: 250px;
            object-fit: cover;
            border-radius: 10px;
            border: 2px solid #e94560;
            transition: transform 0.3s;
        }
        .gallery img:hover {
            transform: scale(1.05);
        }
        .essay {
            background: #16213e;
            padding: 30px;
            margin: 20px 50px;
            border-radius: 15px;
            border-left: 5px solid #e94560;
        }
        .call-us {
            text-align: center;
            padding: 30px;
            background: #0f3460;
            margin: 20px 50px;
            border-radius: 15px;
        }
        .call-us a {
            display: inline-block;
            background: #e94560;
            color: white;
            padding: 12px 30px;
            border-radius: 30px;
            text-decoration: none;
            font-weight: bold;
            margin-top: 10px;
        }
        .about-company {
            padding: 20px 50px;
            line-height: 1.8;
        }
        .news-list {
            list-style: none;
        }
        .news-list li a {
            color: #ccc;
            text-decoration: none;
        }
        .news-list li a:hover {
            color: #e94560;
        }
    </style>
</head>
<body>
    <div id="scroll-progress"></div>

    <div class="header">
        <div class="logo">
            <img src="images/logo.png" alt="AboShoghi Thrifting Logo" onerror="this.src='https://via.placeholder.com/70x70?text=AST'">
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

    <h2 id="rotating">♻️ AboShoghi Thrifting — Sustainable Fashion</h2>

    <div class="slider">
        <img src="images/slide1.jpg" alt="Thrift Fashion 1" class="active" onerror="this.src='https://via.placeholder.com/800x400?text=Thrift+Style+1'">
        <img src="images/slide2.jpg" alt="Thrift Fashion 2" onerror="this.src='https://via.placeholder.com/800x400?text=Thrift+Style+2'">
        <img src="images/slide3.jpg" alt="Thrift Fashion 3" onerror="this.src='https://via.placeholder.com/800x400?text=Thrift+Style+3'">
        <div class="slider-prev" onclick="slider(-1)">&#10094;</div>
        <div class="slider-next" onclick="slider(1)">&#10095;</div>
    </div>

    <div class="about-company">
        <h2 class="section-title">About AboShoghi Thrifting</h2>
        <p>Welcome to AboShoghi Thrifting – your destination for high-quality, pre-loved clothing and accessories. We believe in sustainable fashion that doesn't break the bank. Every piece tells a story, and we're proud to give it a second life.</p>
    </div>

    <h2 class="section-title">Latest News</h2>
    <div class="essay">
        <ul class="news-list">
            <li><a href="#">🎉 Summer clearance sale - Up to 70% off!</a></li>
            <li><a href="#">📦 New vintage collection arriving next week</a></li>
            <li><a href="#">🌍 We've partnered with eco-friendly packaging providers</a></li>
            <li><a href="#">🏆 AboShoghi named "Best Thrift Store 2024"</a></li>
        </ul>
    </div>

    <h2 class="section-title">Our Gallery</h2>
    <div class="gallery">
        <img src="images/gallery1.jpg" alt="Thrift Outfit 1" onerror="this.src='https://via.placeholder.com/250x250?text=Outfit+1'">
        <img src="images/gallery2.jpg" alt="Thrift Outfit 2" onerror="this.src='https://via.placeholder.com/250x250?text=Outfit+2'">
        <img src="images/gallery3.jpg" alt="Thrift Outfit 3" onerror="this.src='https://via.placeholder.com/250x250?text=Outfit+3'">
        <img src="images/gallery4.jpg" alt="Thrift Outfit 4" onerror="this.src='https://via.placeholder.com/250x250?text=Outfit+4'">
    </div>

    <h2 class="section-title">Why Choose Thrifting?</h2>
    <div class="essay">
        <p>Thrifting isn't just about saving money – it's about making a statement. By choosing pre-loved clothing, you're reducing textile waste, lowering carbon emissions, and embracing unique styles that no one else will have. At AboShoghi Thrifting, we carefully curate our collection to ensure quality, style, and affordability. From vintage denim to designer jackets, every item is inspected and cleaned before it reaches you. Join the thrift revolution today!</p>
    </div>

    <div class="call-us">
        <h3>📞 Call Us Now</h3>
        <p>For inquiries or bulk purchases, reach out to our team.</p>
        <a href="tel:+963 958 689 690 "> +963 958 689 690</a>
        <p style="margin-top:10px;">Email: support@aboshoghi.thrifting</p>
    </div>

    <div class="map-section">
        <h2 class="section-title">Find Us</h2>
        <div class="map-frame">
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3326.5222197314833!2d36.2765333!3d33.5138057!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x1518e0b2fd166793%3A0x1e5a4e39ab5956f3!2z2LPYp9it2Kkg2KfZhNij2YXZiNmK2YrZhg!5e0!3m2!1sar!2s!4v1765529494053!5m2!1sar!2s" width="100%" height="350" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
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
            <p>Phone: +963 958 689 690</p>
            <div class="Socials">
                <a href="#"><img src="images/instagram.png" alt="Instagram" onerror="this.src='https://via.placeholder.com/25x25'"></a>
                <a href="#"><img src="images/twitter.png" alt="Twitter" onerror="this.src='https://via.placeholder.com/25x25'"></a>
            </div>
        </div>
        <div class="footer-column">
            <h3>Newsletter</h3>
            <p>Subscribe for deals</p>
            <button onclick="subscribeNewsletter()" style="background:#e94560; color:white; padding:8px 15px; border:none; border-radius:20px; cursor:pointer;">Subscribe</button>
        </div>
    </div>

    <button id="backTop">↑</button>

    <script src="js/main.js"></script>
</body>
</html>