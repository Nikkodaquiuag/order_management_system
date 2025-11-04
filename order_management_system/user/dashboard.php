<?php
session_start();
require_once '../db.php';
require_once '../auth.php';

require_login(); // user must be logged in

if ($_SESSION['user']['role'] !== 'user') {
    die("Access denied.");
}

// Handle order submission
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['order_product'])) {
    $product_id = $_POST['product_id'];
    $quantity = intval($_POST['quantity']);
    
    // Get product price
    $stmt = $pdo->prepare("SELECT price FROM products WHERE id=?");
    $stmt->execute([$product_id]);
    $product = $stmt->fetch();

    if ($product && $quantity > 0) {
        $total_price = $product['price'] * $quantity;
        $stmt = $pdo->prepare("INSERT INTO orders (product_id, quantity, total_price, cashier_id) VALUES (?, ?, ?, ?)");
        $stmt->execute([$product_id, $quantity, $total_price, $_SESSION['user']['id']]);
        $message = "Order placed successfully!";
    } else {
        $message = "Invalid order.";
    }
}

// Fetch products
$products = $pdo->query("SELECT * FROM products ORDER BY date_added DESC")->fetchAll();

// Fetch user order history
$orders = $pdo->prepare("
    SELECT o.*, p.name AS product_name 
    FROM orders o 
    JOIN products p ON o.product_id = p.id 
    WHERE o.cashier_id=? 
    ORDER BY o.date_added DESC
");
$orders->execute([$_SESSION['user']['id']]);
$orders = $orders->fetchAll();

// Summary data
$totalOrders = count($orders);
$totalQuantity = array_sum(array_column($orders, 'quantity'));
$totalSpent = array_sum(array_column($orders, 'total_price'));
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>User Dashboard</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
<style>
    body { font-family: 'Inter', sans-serif; background:#f0f2f5; margin:0; padding:20px; }
    .container { max-width:900px; margin:0 auto; background:#fff; padding:20px; border-radius:10px; box-shadow:0 5px 15px rgba(0,0,0,0.1); }
    h1 { text-align:center; color:#333; }
    .logout-btn { display:inline-block; padding:8px 16px; background:#e53e3e; color:#fff; border-radius:6px; text-decoration:none; margin-bottom:20px; }
    .logout-btn:hover { background:#c53030; }

    /* Summary cards */
    .summary { display:flex; gap:20px; margin-bottom:30px; flex-wrap:wrap; justify-content:center; }
    .card {
        flex:1; min-width:180px;
        background:linear-gradient(135deg, #667eea, #764ba2);
        color:#fff; padding:20px; border-radius:12px; text-align:center; box-shadow:0 5px 15px rgba(0,0,0,0.1);
    }
    .card h2 { margin:0 0 10px; font-size:18px; }
    .card p { font-size:26px; font-weight:600; margin:0; }

    /* Form */
    form { display:flex; gap:10px; flex-wrap:wrap; margin-bottom:30px; align-items:center; }
    form select, form input, form button { padding:10px; border-radius:6px; border:1px solid #ccc; font-size:14px; }
    form select:focus, form input:focus { outline:none; border-color:#667eea; box-shadow:0 0 5px rgba(102,126,234,0.5); }
    form button { background:#48bb78; color:#fff; border:none; cursor:pointer; font-weight:600; transition:0.3s; }
    form button:hover { background:#38a169; }

    .message { color:green; text-align:center; margin-bottom:15px; }

    /* Tables */
    table { width:100%; border-collapse:collapse; margin-bottom:40px; background:#fff; border-radius:8px; overflow:hidden; }
    th, td { padding:12px; text-align:left; }
    th { background:#667eea; color:#fff; }
    tr:nth-child(even) { background:#f7f7f7; }
    tr:hover { background:#e2e8f0; }
</style>
</head>
<body>
<div class="container">
    <h1>Welcome, <?= htmlspecialchars($_SESSION['user']['username']) ?></h1>
    <p><a href="../logout.php" class="logout-btn">Logout</a></p>

    <?php if($message) echo "<p class='message'>$message</p>"; ?>

    <!-- Summary Cards -->
    <div class="summary">
        <div class="card">
            <h2>Total Orders</h2>
            <p><?= $totalOrders ?></p>
        </div>
        <div class="card">
            <h2>Total Quantity</h2>
            <p><?= $totalQuantity ?></p>
        </div>
        <div class="card">
            <h2>Total Spent (₱)</h2>
            <p><?= number_format($totalSpent, 2) ?></p>
        </div>
    </div>

    <!-- Place Order Form -->
    <h2>Place an Order</h2>
    <form method="POST">
        <select name="product_id" required>
            <option value="">Select Product</option>
            <?php foreach($products as $p): ?>
                <option value="<?= $p['id'] ?>"><?= htmlspecialchars($p['name']) ?> - ₱<?= number_format($p['price'], 2) ?></option>
            <?php endforeach; ?>
        </select>
        <input type="number" name="quantity" placeholder="Quantity" min="1" required>
        <button type="submit" name="order_product">Order</button>
    </form>

    <!-- Orders Table -->
    <h2>Your Order History</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Product</th>
            <th>Quantity</th>
            <th>Total Price</th>
            <th>Date</th>
        </tr>
        <?php foreach($orders as $o): ?>
        <tr>
            <td><?= $o['id'] ?></td>
            <td><?= htmlspecialchars($o['product_name']) ?></td>
            <td><?= $o['quantity'] ?></td>
            <td><?= number_format($o['total_price'], 2) ?></td>
            <td><?= $o['date_added'] ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
</div>
</body>
</html>
