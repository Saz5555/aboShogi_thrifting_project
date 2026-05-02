<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "aboshoghi_thrifting";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

function test_input($data) {
    return htmlspecialchars(stripslashes(trim($data)));
}

$firstErr = $lastErr = $userErr = $passErr = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $firstname = test_input($_POST['firstname']);
    $lastname  = test_input($_POST['lastname']);
    $username  = test_input($_POST['username']);
    $rawPassword = test_input($_POST['password']);

    if (!preg_match("/^[A-Za-z]{2,20}$/", $firstname)) {
        $firstErr = "Only letters (2-20 characters)";
    }
    if (!preg_match("/^[A-Za-z]{2,20}$/", $lastname)) {
        $lastErr = "Only letters (2-20 characters)";
    }
    if (!preg_match("/^[A-Za-z0-9_]{4,16}$/", $username)) {
        $userErr = "4-16 chars (letters, numbers, _)";
    }
    if (strlen($rawPassword) < 6) {
        $passErr = "Password must be at least 6 characters";
    }

    if ($firstErr == "" && $lastErr == "" && $userErr == "" && $passErr == "") {
        $firstname = $conn->real_escape_string($firstname);
        $lastname  = $conn->real_escape_string($lastname);
        $username  = $conn->real_escape_string($username);
        $hashedPassword = password_hash($rawPassword, PASSWORD_DEFAULT);

        $checkQuery = "SELECT id FROM users WHERE username = '$username' LIMIT 1";
        $result = $conn->query($checkQuery);

        if ($result->num_rows > 0) {
            $userErr = "Username already exists";
        } else {
            $sql = "INSERT INTO users (username, FirstName, LastName, password) VALUES ('$username', '$firstname', '$lastname', '$hashedPassword')";
            if ($conn->query($sql) === TRUE) {
                header("Location: loginNew.php");
                exit();
            } else {
                $userErr = "Database error, try again.";
            }
        }
    }
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up - AboShoghi Thrifting</title>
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
            width: 480px;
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
            margin: 8px 0;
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
        }
        .container a {
            color: #e94560;
            text-decoration: none;
            display: block;
            margin-top: 15px;
        }
        .error {
            color: #ff5c5c;
            font-size: 12px;
            margin: -5px 0 5px 0;
            text-align: left;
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
        <h1>📝 Create Account</h1>
        <form method="post" action="">
            <input type="text" name="firstname" placeholder="First Name">
            <div class="error"><?= $firstErr ?></div>
            <input type="text" name="lastname" placeholder="Last Name">
            <div class="error"><?= $lastErr ?></div>
            <input type="text" name="username" placeholder="Username">
            <div class="error"><?= $userErr ?></div>
            <input type="password" name="password" placeholder="Password (min 6 chars)">
            <div class="error"><?= $passErr ?></div>
            <input type="submit" value="Register">
            <a href="loginNew.php">Already have an account? Login</a>
            <a href="index.php">← Back to Home</a>
        </form>
    </div>
</body>
</html>