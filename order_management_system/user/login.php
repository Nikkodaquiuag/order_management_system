<?php
session_start();
require_once '../db.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    // Fetch user from DB without restricting role first
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user) {
        if ($user['role'] !== 'user') {
            $error = "This account is not a user account.";
        } elseif (!password_verify($password, $user['password'])) {
            $error = "Incorrect password.";
        } elseif (!empty($user['is_suspended'])) {
            $error = "Your account is suspended. Contact admin.";
        } else {
            // All good, set session
            $_SESSION['user'] = $user;
            header("Location: dashboard.php");
            exit;
        }
    } else {
        $error = "Username not found.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>User Login - Order System</title>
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
    p.error { color: red; margin-top: 10px; font-weight: 500; }
    a.register {
        display:block;
        margin-top:15px;
        text-decoration:none;
        color:#667eea;
        font-weight: 500;
    }
    a.register:hover { text-decoration: underline; }
</style>
</head>
<body>
<div class="container">
    <h1>User Login</h1>
    <form method="POST">
        <input type="text" name="username" placeholder="Username" required><br>
        <input type="password" name="password" placeholder="Password" required><br>
        <button type="submit">Login</button>
    </form>
    <?php if($error) echo "<p class='error'>$error</p>"; ?>
    <a class="register" href="register.php">Create Account</a>
</div>
</body>
</html>
