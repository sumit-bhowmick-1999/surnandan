<?php
session_start();

require 'db.php';

// Fetch current user data
$current_username = $_SESSION['username'];

$stmt = $conn->prepare("SELECT username, phone FROM users WHERE username = ?");
$stmt->bind_param("s", $current_username);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows !== 1) {
    die("User not found.");
}

$user = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Update Profile</title>
    <style>
        /* Background & overall layout */
        body {
            background: #1a1a1a; /* Very dark background */
            color: #f4f7f9;       /* Light text */
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 50px 20px;
            margin: 0;
            min-height: 100vh;
        }

        h2 {
            font-weight: 900;
            font-size: 2.5rem;
            margin-bottom: 40px;
            letter-spacing: 2px;
            text-transform: uppercase;
            border-bottom: 3px solid #87cefa; /* Light Sky Blue underline */
            padding-bottom: 10px;
            width: 100%;
            max-width: 400px;
            text-align: center;
        }

        form {
            background: #111; /* Even darker form background */
            border: 3px solid #87cefa;
            border-radius: 4px;
            padding: 30px 40px;
            width: 100%;
            max-width: 400px;
            box-shadow: 0 0 15px #87cefa;
        }

        label {
            display: block;
            font-weight: 700;
            margin-bottom: 8px;
            letter-spacing: 1px;
        }

        input[type="text"] {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #87cefa;
            border-radius: 3px;
            background: #222;
            color: #f4f7f9;
            font-size: 1rem;
            font-weight: 600;
            transition: border-color 0.3s ease;
        }

        input[type="text"]:focus {
            border-color: #00bfff; /* brighter blue */
            outline: none;
            background: #333;
        }

        input[type="submit"] {
            width: 100%;
            background: #87cefa;
            border: none;
            color: #111;
            font-weight: 900;
            font-size: 1.2rem;
            padding: 15px 0;
            margin-top: 30px;
            cursor: pointer;
            text-transform: uppercase;
            letter-spacing: 2px;
            border-radius: 3px;
            box-shadow: 0 0 10px #00bfff;
            transition: background 0.3s ease;
        }

        input[type="submit"]:hover {
            background: #00bfff;
        }

        a {
            margin-top: 30px;
            color: #87cefa;
            text-decoration: none;
            font-weight: 700;
            letter-spacing: 1px;
            transition: color 0.3s ease;
        }

        a:hover {
            color: #00bfff;
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <a href="index.php">Home Page</a>
    <h2>Update Profile</h2>
    <form action="update_process.php" method="POST">
        <label for="username">New Username:</label>
        <input type="text" id="username" name="username" value="<?= htmlspecialchars($user['username']) ?>" required>

        <label for="phone">New Phone:</label>
        <input type="text" id="phone" name="phone" value="<?= htmlspecialchars($user['phone']) ?>" required>

        <input type="submit" value="Update">
    </form>

    <a href="logout.php">Logout</a>
</body>
</html>

