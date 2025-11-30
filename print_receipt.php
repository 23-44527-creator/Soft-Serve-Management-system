<?php
session_start();
require_once '../db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: ../auth/login.php');
    exit;
}

if (!isset($_GET['order_id'])) {
    die('Order ID is required.');
}

$order_id = (int)$_GET['order_id'];

// Fetch order and customer info
$stmt = $mysqli->prepare("
    SELECT o.*, u.name AS customer_name, u.address, u.contact_number
    FROM orders o
    JOIN users u ON u.id = o.user_id
    WHERE o.id = ?
");
$stmt->bind_param('i', $order_id);
$stmt->execute();
$order = $stmt->get_result()->fetch_assoc();

if (!$order) die('Order not found.');

// Fetch order items
$it = $mysqli->prepare("
    SELECT mi.name, oi.quantity, mi.price
    FROM order_items oi
    JOIN menu_items mi ON mi.id = oi.menu_item_id
    WHERE oi.order_id = ?
");
$it->bind_param('i', $order_id);
$it->execute();
$items = $it->get_result();
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Receipt - Order #<?= $order['id'] ?></title>
<style>
body {
    font-family: 'Poppins', sans-serif;
    margin: 20px;
    color: #333;
    background: #f8f8f8;
}
.receipt {
    max-width: 450px;
    margin: auto;
    background: #fff;
    padding: 20px 25px;
    border-radius: 12px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.1);
}
.header {
    text-align: center;
    border-bottom: 2px dashed #ff1493;
    padding-bottom: 15px;
    margin-bottom: 15px;
}
.header h1 {
    font-size: 1.8rem;
    margin-bottom: 5px;
    color: #ff1493;
}
.header p {
    margin: 0;
    font-size: 0.9rem;
    color: #555;
}
.customer-info {
    font-size: 0.9rem;
    margin-bottom: 15px;
    line-height: 1.4;
}
table {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 15px;
}
th, td {
    padding: 8px 6px;
    text-align: left;
}
th {
    border-bottom: 2px solid #ff1493;
    color: #ff1493;
}
td {
    border-bottom: 1px dashed #ccc;
}
.total {
    text-align: right;
    font-size: 1.1rem;
    font-weight: bold;
    margin-top: 10px;
    border-top: 2px dashed #ff1493;
    padding-top: 5px;
}
.btn-print {
    display: block;
    width: 100%;
    padding: 10px 0;
    background: #ff1493;
    color: #fff;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    font-weight: 600;
    margin-top: 15px;
    transition: background 0.3s;
}
.btn-print:hover { background: #e6007e; }
.btn-back {
    display: block;
    width: 100%;
    padding: 10px 0;
    background: #4da6ff;
    color: #fff;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    font-weight: 600;
    margin-bottom: 15px;
    text-align: center;
    text-decoration: none;
    transition: background 0.3s;
}
.btn-back:hover { background: #1a8cff; }
@media print {
    .btn-print, .btn-back { display: none; }
    body { background: #fff; }
    .receipt { box-shadow: none; border-radius: 0; margin: 0; }
}
</style>
</head>
<body>
<div class="receipt">

    <!-- Back to Dashboard button -->
    <a href="../staff/dashboard.php" class="btn-back">← Back to Dashboard</a>

    <div class="header">
        <h1>🍦 SSMS</h1>
        <p>Soft Serve Management System</p>
        <p>Receipt - Order #<?= $order['id'] ?></p>
    </div>

    <div class="customer-info">
        <strong>Customer:</strong> <?= htmlspecialchars($order['customer_name']) ?><br>
        <strong>Address:</strong> <?= htmlspecialchars($order['address']) ?><br>
        <strong>Contact:</strong> <?= htmlspecialchars($order['contact_number']) ?><br>
        <strong>Payment:</strong> <?= ucfirst(htmlspecialchars($order['payment_method'])) ?><br>
        <strong>Status:</strong> <?= ucfirst(htmlspecialchars($order['order_status'])) ?>
    </div>

    <table>
        <thead>
            <tr>
                <th>Item</th>
                <th>Qty</th>
                <th>Price</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $total = 0;
            while($row = $items->fetch_assoc()):
                $subtotal = $row['quantity'] * $row['price'];
                $total += $subtotal;
            ?>
            <tr>
                <td><?= htmlspecialchars($row['name']) ?></td>
                <td><?= $row['quantity'] ?></td>
                <td>₱<?= number_format($row['price'],2) ?></td>
                <td>₱<?= number_format($subtotal,2) ?></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>

    <div class="total">
        Total: ₱<?= number_format($total,2) ?>
    </div>

    <button class="btn-print" onclick="window.print()">Print Receipt</button>
</div>
</body>
</html>
