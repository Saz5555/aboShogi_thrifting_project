<?php
session_start();

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "aboshoghi_thrifting";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

$error = "";

function test_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = test_input($_POST['username']);
    $password = test_input($_POST['password']);
    $username = $conn->real_escape_string($username);

    if ($username === "admin" && $password === "admin123456") {
        $_SESSION['username'] = "admin";
        $_SESSION['user_id'] = 1;
        header("Location: admin_products.php");
        exit();
    }

    $sql = "SELECT * FROM users WHERE username='$username' LIMIT 1";
    $result = $conn->query($sql);

    if ($result->num_rows == 1) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            $_SESSION['username'] = $user['username'];
            $_SESSION['FirstName'] = $user['FirstName'];
            $_SESSION['LastName'] = $user['LastName'];
            $_SESSION['user_id'] = $user['id'];
            header("Location: index.php");
            exit();
        } else {
            $error = "Incorrect password!";
        }
    } else {
        $error = "Username not found!";
    }
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - AboShoghi Thrifting</title>
    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', Arial, sans-serif;
            background: #1a1a2e;
            color: white;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }
        .container {
            background: #16213e;
            padding: 40px 50px;
            border-radius: 20px;
            border: 1px solid #e94560;
            width: 450px;
            text-align: center;
            box-shadow: 0 0 30px rgba(233, 69, 96, 0.2);
        }
        .container h1 {
            color: #e94560;
            margin-bottom: 20px;
        }
        .container input[type="text"],
        .container input[type="password"] {
            width: 100%;
            padding: 14px;
            margin: 10px 0;
            border-radius: 10px;
            border: none;
            background: #0f3460;
            color: white;
            font-size: 16px;
            box-sizing: border-box;
        }
        .container input[type="submit"] {
            background: #e94560;
            color: white;
            border: none;
            padding: 14px;
            width: 100%;
            border-radius: 10px;
            font-size: 18px;
            font-weight: bold;
            cursor: pointer;
            margin-top: 15px;
            transition: 0.3s;
        }
        .container input[type="submit"]:hover {
            background: #ff6b8a;
            transform: scale(1.02);
        }
        .container a {
            color: #e94560;
            text-decoration: none;
            display: block;
            margin-top: 15px;
        }
        .error {
            color: #ff5c5c;
            margin-top: 10px;
        }
        .logo-img {
            width: 100px;
            margin-bottom: 20px;
        }
        @media (max-width: 600px) {
            .container { width: 90%; padding: 30px 25px; }
        }
    </style>
</head>
<body>
    <div class="container">
        <img src="images/logo.png" class="logo-img" alt="AboShoghi Thrifting" onerror="this.src='https://via.placeholder.com/100x100'">
        <h1>🔐 Login</h1>
        <form method="post" action="">
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <input type="submit" value="Login">
            <?php if (!empty($error)) echo "<p class='error'>$error</p>"; ?>
        </form>
        <a href="sign.php">Don't have an account? Sign Up</a>
        <a href="index.php">← Back to Home</a>
    </div>
</body>
</html>