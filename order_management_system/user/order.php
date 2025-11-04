<?php
session_start();
require_once '../db.php';
require_once '../auth.php';

require_login();

// Only user role can place orders
if ($_SESSION['user']['role'] !== 'user') {
    die("Access denied. Only users can place orders.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $product_id = intval($_POST['product_id']);
    $quantity = intval($_POST['quantity']);
    $user_id = $_SESSION['user']['id'];

    // Fetch product price
    $stmt = $pdo->prepare("SELECT price FROM products WHERE id = ?");
    $stmt->execute([$product_id]);
    $product = $stmt->fetch();

    if ($product && $quantity > 0) {
        $total_price = $product['price'] * $quantity;

        // Insert order
        $insert = $pdo->prepare("INSERT INTO orders (product_id, quantity, total_price, cashier_id) VALUES (?, ?, ?, ?)");
        $insert->execute([$product_id, $quantity, $total_price, $user_id]);

        $_SESSION['message'] = "Order placed successfully!";
    } else {
        $_SESSION['message'] = "Invalid product or quantity.";
    }
}

// Redirect back to dashboard
header("Location: dashboard.php");
exit;
