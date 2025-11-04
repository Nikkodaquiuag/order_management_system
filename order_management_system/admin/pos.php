<?php
require_once '../db.php';
require_once '../auth.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $product_id = $_POST['product_id'];
    $quantity = $_POST['quantity'];

    $stmt = $pdo->prepare("SELECT price FROM products WHERE id = ?");
    $stmt->execute([$product_id]);
    $price = $stmt->fetchColumn();
    $total_price = $price * $quantity;

    $stmt = $pdo->prepare("INSERT INTO orders (product_id, quantity, total_price, cashier_id) VALUES (?, ?, ?, ?)");
    $stmt->execute([$product_id, $quantity, $total_price, $_SESSION['user']['id']]);

    echo "Order processed successfully.";
}

// Fetch all products for selection
$products = $pdo->query("SELECT * FROM products")->fetchAll();
?>
<form method="POST">
    <select name="product_id" required>
        <?php foreach ($products as $p): ?>
        <option value="<?= $p['id'] ?>"><?= $p['name'] ?> (₱<?= $p['price'] ?>)</option>
        <?php endforeach; ?>
    </select>
    <input type="number" name="quantity" placeholder="Quantity" required>
    <button type="submit">Submit Order</button>
</form>
