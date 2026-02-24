<?php
session_start();
require 'db.php';

// Validate inputs before using
if (empty($_POST['username']) || empty($_POST['phone'])) {
    die("Username and phone are required.");
}

$username = $_POST['username'];
$phone = $_POST['phone'];
$remember = isset($_POST['remember']);

// Prepare and validate user from DB
$stmt = $conn->prepare("SELECT * FROM users WHERE username = ? AND phone = ?");
$stmt->bind_param("ss", $username, $phone);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    // Set session
    $_SESSION['username'] = $username;
    $_SESSION['phone'] = $phone;

    // Set cookies if Remember Me is checked
    if ($remember) {
        setcookie("username", htmlspecialchars($username), time() + (86400 * 30), "/");
        setcookie("phone", htmlspecialchars($phone), time() + (86400 * 30), "/");
    } else {
        setcookie("username", "", time() - 3600, "/");
        setcookie("phone", "", time() - 3600, "/");
    }

    // Redirect to index
    header("Location: index.php");
    exit();
} else {
    echo "Invalid username or phone number.";
}

$stmt->close();
$conn->close();
?>
