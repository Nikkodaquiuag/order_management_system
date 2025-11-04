<?php
require_once '../db.php';
require_once '../auth.php';
require_login();

$date_start = $_GET['date_start'] ?? '2000-01-01';
$date_end = $_GET['date_end'] ?? date('Y-m-d');

$stmt = $pdo->prepare("
    SELECT o.id, p.name AS product, o.quantity, o.total_price, u.username AS cashier, o.date_added
    FROM orders o
    JOIN products p ON o.product_id = p.id
    JOIN users u ON o.cashier_id = u.id
    WHERE DATE(o.date_added) BETWEEN ? AND ?
    ORDER BY o.date_added DESC
");
$stmt->execute([$date_start, $date_end]);
$orders = $stmt->fetchAll();

$total_sum = array_sum(array_column($orders, 'total_price'));
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Order History</title>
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
            max-width: 900px;
            margin: 0 auto;
        }
        h1 { text-align: center; margin-bottom: 25px; color: #333; }
        form {
            display: flex;
            gap: 15px;
            margin-bottom: 20px;
            flex-wrap: wrap;
            justify-content: center;
        }
        form input, form button {
            padding: 10px;
            border-radius: 8px;
            border: 1px solid #ccc;
            font-size: 14px;
        }
        form input:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 5px rgba(102,126,234,0.5);
        }
        form button {
            background: #667eea;
            color: #fff;
            border: none;
            cursor: pointer;
            font-weight: 600;
            transition: background 0.3s ease;
        }
        form button:hover { background: #5a67d8; }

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

        .total-row td {
            font-weight: 600;
            background: #f0f0f0;
        }

        .pdf-btn {
            display: inline-block;
            margin-top: 15px;
            padding: 10px 20px;
            background: #48bb78;
            color: #fff;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            transition: background 0.3s ease;
        }
        .pdf-btn:hover { background: #38a169; }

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
        <h1>Order History</h1>
        <a href="<?= $_SESSION['user']['role'] === 'admin' ? 'dashboard.php' : '../dashboard.php' ?>" class="back-btn">&larr; Back to Dashboard</a>

        <form method="GET">
            <input type="date" name="date_start" value="<?= htmlspecialchars($date_start) ?>">
            <input type="date" name="date_end" value="<?= htmlspecialchars($date_end) ?>">
            <button type="submit">Filter</button>
        </form>

        <table>
            <tr>
                <th>ID</th>
                <th>Product</th>
                <th>Quantity</th>
                <th>Total Price (₱)</th>
                <th>Cashier</th>
                <th>Date Added</th>
            </tr>
            <?php foreach ($orders as $o): ?>
            <tr>
                <td><?= $o['id'] ?></td>
                <td><?= htmlspecialchars($o['product']) ?></td>
                <td><?= $o['quantity'] ?></td>
                <td><?= number_format($o['total_price'], 2) ?></td>
                <td><?= htmlspecialchars($o['cashier']) ?></td>
                <td><?= $o['date_added'] ?></td>
            </tr>
            <?php endforeach; ?>
            <tr class="total-row">
                <td colspan="3">Total</td>
                <td><?= number_format($total_sum, 2) ?></td>
                <td colspan="2"></td>
            </tr>
        </table>

        <a href="generate_pdf.php?date_start=<?= $date_start ?>&date_end=<?= $date_end ?>" target="_blank" class="pdf-btn">Download PDF</a>
    </div>
</body>
</html>
