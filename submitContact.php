<?php
session_start();

$username = isset($_SESSION['username']) ? $_SESSION['username'] : 'Guest';

$servername = "localhost";
$username_db = "root";
$password_db = "";
$dbname = "aboshoghi_thrifting";

$conn = new mysqli($servername, $username_db, $password_db, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$message = $_POST['message'];

$stmt = $conn->prepare("INSERT INTO feedback (username, feedback) VALUES (?, ?)");
$stmt->bind_param("ss", $username, $message);

if ($stmt->execute()) {
    echo "<script>alert('📨 Message sent successfully! We\'ll get back to you soon.'); window.location='contactForm.php';</script>";
} else {
    echo "Error: " . $conn->error;
}

$stmt->close();
$conn->close();
?>