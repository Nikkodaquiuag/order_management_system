<?php
require_once '../db.php';
require_once '../auth.php';
require_admin(); // Only admin or superadmin can access

$message = '';

// Handle product addition
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_product'])) {
    $name = trim($_POST['name']);
    $price = floatval($_POST['price']);

    // Image upload handling
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = '../uploads/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

        $fileName = time() . '_' . basename($_FILES['image']['name']);
        $filePath = $uploadDir . $fileName;

        if (move_uploaded_file($_FILES['image']['tmp_name'], $filePath)) {
            $stmt = $pdo->prepare("
                INSERT INTO products (name, price, image, added_by)
                VALUES (?, ?, ?, ?)
            ");
            if ($stmt->execute([$name, $price, $fileName, $_SESSION['user']['id']])) {
                $message = "✅ Product added successfully.";
            } else {
                $message = "❌ Failed to add product.";
            }
        } else {
            $message = "⚠️ Image upload failed.";
        }
    } else {
        $message = "⚠️ Please select an image file.";
    }
}

// Fetch all products
$stmt = $pdo->query("
    SELECT p.*, u.username AS added_by_user
    FROM products p
    LEFT JOIN users u ON p.added_by = u.id
    ORDER BY p.date_added DESC
");
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Date filter for orders
$date_start = $_GET['date_start'] ?? '2000-01-01';
$date_end = $_GET['date_end'] ?? date('Y-m-d');

// Fetch all orders (user and admin)
$stmt = $pdo->prepare("
    SELECT o.id, p.name AS product_name, o.quantity, o.total_price, u.username AS cashier_name, o.date_added
    FROM orders o
    LEFT JOIN products p ON o.product_id = p.id
    LEFT JOIN users u ON o.cashier_id = u.id
    WHERE DATE(o.date_added) BETWEEN ? AND ?
    ORDER BY o.date_added DESC
");
$stmt->execute([$date_start, $date_end]);
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Calculate summary data
$totalProducts = count($products);
$totalOrders = count($orders);
$totalSales = array_sum(array_column($orders, 'total_price'));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard - POS</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: #f0f2f5;
            margin: 0;
            padding: 0;
        }
        .container { max-width: 1200px; margin: 0 auto; padding: 30px; }
        h1 { text-align: center; margin-bottom: 20px; color: #333; }
        .logout-btn {
            display: inline-block; padding: 8px 16px;
            background: #e53e3e; color: #fff;
            text-decoration: none; border-radius: 6px;
            margin-bottom: 20px; transition: background 0.3s;
        }
        .logout-btn:hover { background: #c53030; }

        .summary { display: flex; gap: 20px; flex-wrap: wrap; justify-content: center; margin-bottom: 30px; }
        .card {
            flex: 1; min-width: 200px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: #fff; padding: 20px;
            border-radius: 12px; text-align: center;
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }
        .card h2 { margin: 0 0 10px; font-size: 20px; }
        .card p { font-size: 28px; font-weight: 600; margin: 0; }

        form { display: flex; gap: 15px; flex-wrap: wrap; align-items: center; margin-bottom: 30px; }
        form input, form button {
            padding: 10px; border-radius: 8px; border: 1px solid #ccc; font-size: 14px;
        }
        form input:focus { outline: none; border-color: #667eea; box-shadow: 0 0 5px rgba(102,126,234,0.5); }
        form button {
            background: #48bb78; color: #fff; border: none;
            cursor: pointer; font-weight: 600; transition: background 0.3s;
        }
        form button:hover { background: #38a169; }

        .message { color: green; margin-bottom: 15px; text-align: center; font-weight: 500; }

        table {
            width: 100%; border-collapse: collapse;
            background: #fff; border-radius: 8px; overflow: hidden;
            margin-bottom: 40px;
        }
        th, td { padding: 12px; text-align: left; }
        th { background: #667eea; color: #fff; }
        tr:nth-child(even) { background: #f7f7f7; }
        tr:hover { background: #e2e8f0; }
        img { max-width: 80px; border-radius: 4px; }

        .filter-form {
            display: flex; flex-wrap: wrap; gap: 10px; align-items: center; margin-bottom: 15px;
        }
        .filter-form input, .filter-form button, .filter-form a {
            padding: 8px 12px; border-radius: 6px;
            border: 1px solid #ccc; font-size: 14px; text-decoration: none;
        }
        .filter-form button { background: #667eea; color: #fff; border: none; cursor: pointer; }
        .filter-form button:hover { background: #5a67d8; }
        .filter-form a { background: #48bb78; color: #fff; }
        .filter-form a:hover { background: #38a169; }
    </style>
</head>
<body>
<div class="container">
    <h1>Welcome, <?= htmlspecialchars($_SESSION['user']['username']) ?></h1>
    <p><a href="../logout.php" class="logout-btn">Logout</a></p>

    <!-- Summary -->
    <div class="summary">
        <div class="card"><h2>Total Products</h2><p><?= $totalProducts ?></p></div>
        <div class="card"><h2>Total Orders</h2><p><?= $totalOrders ?></p></div>
        <div class="card"><h2>Total Sales (₱)</h2><p><?= number_format($totalSales, 2) ?></p></div>
    </div>

    <!-- Add Product -->
    <?php if ($message): ?><p class="message"><?= $message ?></p><?php endif; ?>
    <h2>Add Product</h2>
    <form method="POST" enctype="multipart/form-data">
        <input type="text" name="name" placeholder="Product Name" required>
        <input type="number" step="0.01" name="price" placeholder="Price" required>
        <input type="file" name="image" required>
        <button type="submit" name="add_product">Add Product</button>
    </form>

    <!-- Filter + PDF -->
    <div class="filter-form">
        <form method="GET">
            <label>Start Date: <input type="date" name="date_start" value="<?= htmlspecialchars($_GET['date_start'] ?? '') ?>"></label>
            <label>End Date: <input type="date" name="date_end" value="<?= htmlspecialchars($_GET['date_end'] ?? '') ?>"></label>
            <button type="submit">Filter</button>
        </form>
        <a href="generate_pdf.php?date_start=<?= urlencode($date_start) ?>&date_end=<?= urlencode($date_end) ?>" target="_blank">Download PDF</a>
    </div>

    <!-- Product Table -->
    <h2>Products List</h2>
    <table>
        <tr><th>ID</th><th>Name</th><th>Price</th><th>Image</th><th>Added By</th><th>Date Added</th></tr>
        <?php foreach ($products as $p): ?>
            <tr>
                <td><?= $p['id'] ?></td>
                <td><?= htmlspecialchars($p['name']) ?></td>
                <td><?= number_format($p['price'], 2) ?></td>
                <td><img src="../uploads/<?= htmlspecialchars($p['image']) ?>" alt="<?= htmlspecialchars($p['name']) ?>"></td>
                <td><?= htmlspecialchars($p['added_by_user']) ?></td>
                <td><?= $p['date_added'] ?></td>
            </tr>
        <?php endforeach; ?>
    </table>

    <!-- Orders Table -->
    <h2>Order History</h2>
    <table>
        <tr><th>ID</th><th>Product</th><th>Quantity</th><th>Total Price</th><th>Cashier</th><th>Date Added</th></tr>
        <?php foreach ($orders as $o): ?>
            <tr>
                <td><?= $o['id'] ?></td>
                <td><?= htmlspecialchars($o['product_name']) ?></td>
                <td><?= $o['quantity'] ?></td>
                <td><?= number_format($o['total_price'], 2) ?></td>
                <td><?= htmlspecialchars($o['cashier_name']) ?></td>
                <td><?= $o['date_added'] ?></td>
            </tr>
        <?php endforeach; ?>
        <tr style="font-weight:bold; background:#edf2f7;">
            <td colspan="3">Total Sales:</td>
            <td colspan="3"><?= number_format($totalSales, 2) ?></td>
        </tr>
    </table>
</div>
</body>
</html>
