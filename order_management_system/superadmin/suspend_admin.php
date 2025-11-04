<?php
require_once '../db.php';
require_once '../auth.php';

require_superadmin(); // Only superadmin can access

$message = '';

// Handle suspension
if (isset($_GET['suspend_id'])) {
    $suspend_id = intval($_GET['suspend_id']);
    $stmt = $pdo->prepare("UPDATE users SET is_suspended = 1 WHERE id = ? AND role='admin'");
    if ($stmt->execute([$suspend_id])) {
        $message = "Admin suspended successfully.";
    } else {
        $message = "Failed to suspend admin.";
    }
}

// Fetch all admins
$admins = $pdo->query("SELECT * FROM users WHERE role='admin' ORDER BY date_added DESC")->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Suspend Admin - Superadmin</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: #f0f2f5;
            padding: 50px 20px;
        }
        .container {
            background: #fff;
            padding: 30px 40px;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            max-width: 800px;
            margin: 0 auto;
        }
        h1 {
            text-align: center;
            margin-bottom: 25px;
            color: #333;
        }
        a.back-btn {
            display: inline-block;
            margin-bottom: 20px;
            color: #667eea;
            text-decoration: none;
        }
        a.back-btn:hover { text-decoration: underline; }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        th, td {
            padding: 12px;
            border-bottom: 1px solid #ccc;
            text-align: left;
        }
        th { background: #f7f7f7; }
        tr:hover { background: #f9f9f9; }
        .suspend-btn {
            background: #e53e3e;
            color: #fff;
            border: none;
            padding: 6px 12px;
            border-radius: 6px;
            cursor: pointer;
            text-decoration: none;
            transition: background 0.3s;
        }
        .suspend-btn:hover { background: #c53030; }
        .message {
            text-align: center;
            font-weight: 500;
            margin-bottom: 15px;
            color: green;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Suspend Admin</h1>
        <a href="../dashboard.php" class="back-btn">&larr; Back to Dashboard</a>

        <?php if ($message) echo "<div class='message'>$message</div>"; ?>

        <table>
            <tr>
                <th>ID</th>
                <th>Username</th>
                <th>Date Added</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
            <?php foreach ($admins as $admin): ?>
            <tr>
                <td><?= $admin['id'] ?></td>
                <td><?= htmlspecialchars($admin['username']) ?></td>
                <td><?= $admin['date_added'] ?></td>
                <td><?= $admin['is_suspended'] ? 'Suspended' : 'Active' ?></td>
                <td>
                    <?php if (!$admin['is_suspended']): ?>
                        <a href="?suspend_id=<?= $admin['id'] ?>" class="suspend-btn" onclick="return confirm('Are you sure you want to suspend this admin?')">Suspend</a>
                    <?php else: ?>
                        -
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
    </div>
</body>
</html>
