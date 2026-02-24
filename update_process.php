<?php
session_start();

if (!isset($_SESSION['username'])) {
    die("Unauthorized access.");
}

$old_username = $_SESSION['username'];
$new_username = $_POST['username'];
$new_phone = $_POST['phone'];

// DB connection
require 'db.php';

// Update user data
$stmt = $conn->prepare("UPDATE users SET username = ?, phone = ? WHERE username = ?");
$stmt->bind_param("sss", $new_username, $new_phone, $old_username);

if ($stmt->execute()) {
    $_SESSION['username'] = $new_username; // Update session
    echo "Profile updated successfully. <a href='chng_psw.php'>Back</a>";
} else {
    echo "Error updating profile: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
