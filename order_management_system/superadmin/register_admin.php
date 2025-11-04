<?php
require_once '../db.php';
require_once '../auth.php';

require_superadmin(); // Only superadmin can access

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    if (empty($username) || empty($password)) {
        $message = "Please provide both username and password.";
    } else {
        // Check if username already exists
        $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->execute([$username]);
        if ($stmt->fetch()) {
            $message = "Username already exists.";
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $role = 'admin';

            $stmt = $pdo->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, ?)");
            if ($stmt->execute([$username, $hashed_password, $role])) {
                $message = "Admin registered successfully.";
            } else {
                $message = "Failed to register admin. Please try again.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register Admin - Superadmin</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: #f0f2f5;
            display: flex;
            justify-content: center;
            align-items: flex-start;
            padding: 50px 20px;
        }
        .container {
            background: #fff;
            padding: 30px 40px;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            width: 380px;
        }
        h1 {
            text-align: center;
            margin-bottom: 25px;
            color: #333;
        }
        form input, form button {
            width: 100%;
            padding: 12px;
            margin-bottom: 15px;
            border-radius: 8px;
            border: 1px solid #ccc;
            font-size: 14px;
        }
        form input:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 5px rgba(102, 126, 234, 0.5);
        }
        form button {
            background: #667eea;
            color: #fff;
            border: none;
            cursor: pointer;
            font-weight: 600;
            transition: background 0.3s ease;
        }
        form button:hover {
            background: #5a67d8;
        }
        .message {
            text-align: center;
            font-weight: 500;
            margin-bottom: 15px;
            color: green;
        }
        .error {
            text-align: center;
            font-weight: 500;
            margin-bottom: 15px;
            color: #e53e3e;
        }
        a.back-btn {
            display: inline-block;
            margin-bottom: 20px;
            color: #667eea;
            text-decoration: none;
        }
        a.back-btn:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Register Admin</h1>
        <a href="../dashboard.php" class="back-btn">&larr; Back to Dashboard</a>

        <?php
        if ($message) {
            $class = strpos($message, 'successfully') !== false ? 'message' : 'error';
            echo "<div class='$class'>$message</div>";
        }
        ?>

        <form method="POST">
            <input type="text" name="username" placeholder="Admin username" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Register Admin</button>
        </form>
    </div>
</body>
</html>
