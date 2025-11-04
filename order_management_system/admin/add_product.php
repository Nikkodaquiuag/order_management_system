<?php
require_once '../db.php';
require_once '../auth.php';
require_login(); // works for both admin and superadmin

$message = '';

// Handle product addition
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $price = floatval($_POST['price']);
    $added_by = $_SESSION['user']['id'];

    if (isset($_FILES["image"]) && $_FILES["image"]["error"] === UPLOAD_ERR_OK) {
        $target_dir = "../uploads/";
        if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);

        $fileName = time() . '_' . basename($_FILES["image"]["name"]);
        $imagePath = $target_dir . $fileName;

        if (move_uploaded_file($_FILES["image"]["tmp_name"], $imagePath)) {
            $stmt = $pdo->prepare("INSERT INTO products (name, price, image, added_by) VALUES (?, ?, ?, ?)");
            if ($stmt->execute([$name, $price, $fileName, $added_by])) {
                $message = "Product added successfully.";
            } else {
                $message = "Failed to add product.";
            }
        } else {
            $message = "Failed to upload image.";
        }
    } else {
        $message = "Please select an image.";
    }
}

// Fetch all products
$products = $pdo->query("SELECT p.*, u.username AS added_by_user 
    FROM products p 
    LEFT JOIN users u ON p.added_by = u.id 
    ORDER BY p.date_added DESC")->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Product</title>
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
        h1 { text-align: center; margin-bottom: 20px; color: #333; }
        a.back-btn {
            display: inline-block;
            margin-bottom: 20px;
            color: #667eea;
            text-decoration: none;
        }
        a.back-btn:hover { text-decoration: underline; }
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
        form button:hover { background: #5a67d8; }
        .message { text-align: center; font-weight: 500; margin-bottom: 15px; color: green; }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 25px;
        }
        th, td {
            padding: 12px;
            border-bottom: 1px solid #ccc;
            text-align: left;
        }
        th { background: #f7f7f7; }
        tr:hover { background: #f9f9f9; }
        img { max-width: 80px; border-radius: 4px; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Add Product</h1>
        <a href="<?= $_SESSION['user']['role'] === 'admin' ? 'dashboard.php' : '../dashboard.php' ?>" class="back-btn">&larr; Back to Dashboard</a>

        <?php if ($message) echo "<div class='message'>$message</div>"; ?>

        <form method="POST" enctype="multipart/form-data">
            <input type="text" name="name" placeholder="Product name" required>
            <input type="number" step="0.01" name="price" placeholder="Price" required>
            <input type="file" name="image" required>
            <button type="submit">Add Product</button>
        </form>

        <h2>All Products</h2>
        <table>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Price</th>
                <th>Image</th>
                <th>Added By</th>
                <th>Date Added</th>
            </tr>
            <?php foreach ($products as $p): ?>
            <tr>
                <td><?= $p['id'] ?></td>
                <td><?= htmlspecialchars($p['name']) ?></td>
                <td><?= number_format($p['price'], 2) ?></td>
                <td><img src="../uploads/<?= $p['image'] ?>" alt="<?= htmlspecialchars($p['name']) ?>"></td>
                <td><?= htmlspecialchars($p['added_by_user']) ?></td>
                <td><?= $p['date_added'] ?></td>
            </tr>
            <?php endforeach; ?>
        </table>
    </div>
</body>
</html>
