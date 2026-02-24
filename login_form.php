<?php
include 'db.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login - Secure Access</title>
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
    <div class="login-container">
        <h2>Login</h2>
        <form action="login.php" method="POST">
            <label for="username">Username</label>
        
			<input type="text" name="username" value="<?php echo isset($_COOKIE['username']) ? htmlspecialchars($_COOKIE['username']) : ''; ?>" required>

            <label for="phone">Phone Number</label>
           <input type="text" name="phone" value="<?php echo isset($_COOKIE['phone']) ? htmlspecialchars($_COOKIE['phone']) : ''; ?>" required>

            <div class="checkbox-group">
                <input type="checkbox" id="remember" name="remember">
                <label for="remember">Remember Me</label>
            </div>

            <input type="submit" value="Login">
        </form>
        <div class="footer-text">
            &copy; 2025 Surnandan Bharati 
        </div>
    </div>
</body>
</html>
