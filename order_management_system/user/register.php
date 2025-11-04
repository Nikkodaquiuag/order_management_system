<?php
session_start();
require_once '../db.php';

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if (empty($username) || empty($password) || empty($confirm_password)) {
        $error = "All fields are required.";
    } elseif ($password !== $confirm_password) {
        $error = "Passwords do not match.";
    } else {
        // Check if username already exists
        $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->execute([$username]);
        if ($stmt->fetch()) {
            $error = "Username already exists.";
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            
            // Insert user with role = 'user'
            $stmt = $pdo->prepare("INSERT INTO users (username, password, role, is_suspended) VALUES (?, ?, 'user', 0)");
            if ($stmt->execute([$username, $hashed_password])) {
                $message = "Registration successful. You can now login.";
            } else {
                $error = "Registration failed. Try again.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>User Registration</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
<style>
    body {
        font-family: 'Inter', sans-serif;
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
        background: #f0f2f5;
        margin: 0;
    }
    .container {
        background: #fff;
        padding: 40px;
        border-radius: 12px;
        box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        width: 350px;
        text-align: center;
    }
    h1 { margin-bottom: 25px; color: #333; }
    input {
        width: 90%;
        padding: 12px;
        margin: 10px 0;
        border-radius: 8px;
        border: 1px solid #ccc;
        font-size: 14px;
    }
    input:focus {
        outline: none;
        border-color: #667eea;
        box-shadow: 0 0 5px rgba(102,126,234,0.5);
    }
    button {
        width: 95%;
        padding: 12px;
        background: #667eea;
        color: #fff;
        border: none;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
        margin-top: 15px;
        transition: background 0.3s;
    }
    button:hover { background: #764ba2; }
    p.error { color: red; margin-top: 10px; }
    p.message { color: green; margin-top: 10px; }
    a.login { display:block; margin-top:15px; text-decoration:none; color:#667eea; }
</style>
</head>
<body>
<div class="container">
    <h1>User Registration</h1>
    <form method="POST">
        <input type="text" name="username" placeholder="Username" required><br>
        <input type="password" name="password" placeholder="Password" required><br>
        <input type="password" name="confirm_password" placeholder="Confirm Password" required><br>
        <button type="submit">Register</button>
    </form>
    <?php
        if($error) echo "<p class='error'>$error</p>";
        if($message) echo "<p class='message'>$message</p>";
    ?>
    <a class="login" href="login.php">Back to Login</a>
</div>
</body>
</html>
