<?php
session_start();
require_once 'db.php';
require_once 'auth.php';
require_login();

$user = $_SESSION['user'];

// Fetch summary data
$total_products = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
$total_orders = $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
$total_sales = $pdo->query("SELECT SUM(total_price) FROM orders")->fetchColumn() ?? 0;

// Total active admins (for superadmin only)
if ($user['role'] === 'superadmin') {
    $total_admins = $pdo->query("SELECT COUNT(*) FROM users WHERE role='admin'")->fetchColumn();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - <?= ucfirst($user['role']) ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Inter', sans-serif; }
        body { background: #f0f2f5; padding: 20px; }
        h1 { margin-bottom: 20px; color: #333; font-size: 28px; }
        nav {
            background: #fff;
            padding: 15px 20px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.05);
            margin-bottom: 30px;
        }
        nav a {
            margin-right: 15px;
            text-decoration: none;
            color: #4a4a4a;
            font-weight: 500;
            transition: color 0.2s;
        }
        nav a:hover { color: #667eea; }
        a.logout-btn {
            float: right;
            padding: 6px 12px;
            background: #d9534f;
            color: #fff;
            border-radius: 6px;
            text-decoration: none;
            font-weight: 500;
            transition: background 0.2s;
        }
        a.logout-btn:hover { background: #c9302c; }

        .summary {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
        }
        .card {
            position: relative;
            padding: 20px;
            border-radius: 12px;
            color: #fff;
            overflow: hidden;
            box-shadow: 0 6px 20px rgba(0,0,0,0.05);
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .card:hover { transform: translateY(-5px); box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
        .card i {
            position: absolute;
            font-size: 50px;
            opacity: 0.2;
            top: 10px;
            right: 15px;
        }
        .card h2 {
            font-size: 16px;
            margin-bottom: 10px;
            font-weight: 500;
        }
        .card p {
            font-size: 24px;
            font-weight: 600;
        }

        /* Card Colors */
        .products { background: #667eea; }
        .orders { background: #f6ad55; }
        .sales { background: #48bb78; }
        .admins { background: #ed64a6; }
    </style>
</head>
<body>
    <h1>
        Welcome, <?= htmlspecialchars($user['username']) ?> (<?= ucfirst($user['role']) ?>)
        <a href="<?= $user['role'] === 'admin' ? 'admin/logout.php' : 'logout.php' ?>" class="logout-btn">Logout</a>
    </h1>

    <nav>
        <?php if ($user['role'] === 'superadmin'): ?>
            <a href="superadmin/add_product.php">Add Product</a>
            <a href="superadmin/register_admin.php">Register Admin</a>
            <a href="superadmin/suspend_admin.php">Suspend Admin</a>
            <a href="admin/orders.php">Order History</a>
        <?php else: ?>
            <a href="admin/pos.php">POS</a>
            <a href="admin/add_product.php">Add Product</a>
            <a href="admin/orders.php">Order History</a>
        <?php endif; ?>
    </nav>

    <div class="summary">
        <div class="card products">
            <h2>Total Products</h2>
            <p><?= $total_products ?></p>
            <i class="fas fa-box"></i>
        </div>
        <div class="card orders">
            <h2>Total Orders</h2>
            <p><?= $total_orders ?></p>
            <i class="fas fa-cart-shopping"></i>
        </div>
        <div class="card sales">
            <h2>Total Sales (₱)</h2>
            <p><?= number_format($total_sales, 2) ?></p>
            <i class="fas fa-coins"></i>
        </div>
        <?php if ($user['role'] === 'superadmin'): ?>
        <div class="card admins">
            <h2>Total Admins</h2>
            <p><?= $total_admins ?></p>
            <i class="fas fa-user-shield"></i>
        </div>
        <?php endif; ?>
    </div>
</body>
</html>
