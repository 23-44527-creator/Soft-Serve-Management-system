<?php
session_start();
require_once '../db.php';

// ✅ Access control
if (!isset($_SESSION['user_id'])) { 
  header('Location: ../auth/login.php'); 
  exit; 
}

// ✅ Fetch staff info
$stmt = $mysqli->prepare("SELECT role, name FROM users WHERE id = ?");
$stmt->bind_param('i', $_SESSION['user_id']);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

if (!$user || !in_array($user['role'], ['staff', 'admin'])) {
  die('Access denied');
}

// ✅ Handle status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {

    if ($_POST['action'] === 'update' && isset($_POST['order_id'], $_POST['status'])) {
        $oid = (int) $_POST['order_id'];
        $status = trim($_POST['status']);
        $valid_statuses = ['pending','preparing','completed','cancelled','ready','out for delivery','delivered'];
        if (in_array(strtolower($status), $valid_statuses)) {
            $u = $mysqli->prepare("UPDATE orders SET order_status = ? WHERE id = ?");
            $u->bind_param('si', $status, $oid);
            $u->execute();
        }
    }

    if ($_POST['action'] === 'delete' && isset($_POST['order_id'])) {
        $oid = (int) $_POST['order_id'];

        // First delete order items (foreign key constraint)
        $del_items = $mysqli->prepare("DELETE FROM order_items WHERE order_id = ?");
        $del_items->bind_param('i', $oid);
        $del_items->execute();

        // Then delete the order
        $del_order = $mysqli->prepare("DELETE FROM orders WHERE id = ?");
        $del_order->bind_param('i', $oid);
        $del_order->execute();
    }

    header('Location: orders.php');
    exit;
}

// ✅ Fetch all orders including customer address and contact number
$orders = $mysqli->query("
  SELECT o.*, u.name AS customer, u.address, u.contact_number
  FROM orders o 
  JOIN users u ON u.id = o.user_id 
  ORDER BY o.created_at DESC
");
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Staff Orders - SSMS</title>
  <link rel="stylesheet" href="/assets/style.css">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(135deg, #ff66b2, #ff1493);
      margin: 0;
      color: #fff;
    }
    header {
      background: rgba(255,255,255,0.1);
      backdrop-filter: blur(8px);
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 16px 30px;
      box-shadow: 0 4px 20px rgba(0,0,0,0.2);
      position: sticky;
      top: 0;
      z-index: 100;
    }
    header h1 {
      font-size: 1.8rem;
      display: flex;
      align-items: center;
      gap: 10px;
    }
    nav a {
      color: #fff;
      text-decoration: none;
      margin-left: 16px;
      font-weight: 500;
      padding: 8px 14px;
      border-radius: 8px;
      transition: 0.3s;
    }
    nav a:hover {
      background: rgba(255,255,255,0.2);
    }
    main.container {
      max-width: 1000px;
      margin: 40px auto;
      padding: 20px;
    }
    .card {
      background: rgba(255,255,255,0.15);
      backdrop-filter: blur(10px);
      border-radius: 14px;
      padding: 20px;
      margin-bottom: 20px;
      box-shadow: 0 4px 16px rgba(0,0,0,0.1);
      transition: transform 0.2s ease-in-out;
    }
    .card:hover {
      transform: translateY(-3px);
    }
    .order-header {
      font-weight: 600;
      font-size: 1.1rem;
      margin-bottom: 10px;
    }
    .status {
      padding: 4px 10px;
      border-radius: 8px;
      background: rgba(255,255,255,0.25);
      font-size: 0.9rem;
      display: inline-block;
      margin-left: 8px;
      text-transform: capitalize;
    }
    form {
      display: flex;
      align-items: center;
      gap: 10px;
      margin-top: 12px;
      flex-wrap: wrap;
    }
    select {
      background: rgba(255,255,255,0.2);
      border: none;
      padding: 8px 12px;
      border-radius: 8px;
      color: #fff;
      font-weight: 500;
      cursor: pointer;
    }
    option {
      color: #000;
    }
    .btn {
      background: #fff;
      color: #ff1493;
      border: none;
      padding: 8px 14px;
      border-radius: 8px;
      cursor: pointer;
      font-weight: 600;
      transition: 0.3s;
    }
    .btn:hover {
      background: #ffe6f3;
    }
    .btn-delete {
      background: #ff4d4d;
      color: #fff;
    }
    .btn-delete:hover {
      background: #ff1a1a;
    }
    ul {
      margin-top: 10px;
      list-style: none;
      padding: 0;
    }
    li {
      background: rgba(255,255,255,0.1);
      margin-bottom: 6px;
      padding: 6px 10px;
      border-radius: 6px;
    }
    .customer-info {
      font-size: 0.95rem;
      margin-top: 6px;
      color: #fff;
      background: rgba(255,255,255,0.1);
      padding: 6px 10px;
      border-radius: 6px;
    }
    .btn-print {
      background: #00bfff;
      color: #fff;
    }
    .btn-print:hover {
      background: #0099cc;
    }
  </style>
</head>
<body>
  <header>
    <h1>🍦 SSMS Staff Orders</h1>
    <nav>
      <a href="../staff/dashboard.php">Dashboard</a>
      <a href="../index.php">Home</a>
      <a href="../auth/logout.php">Logout</a>
    </nav>
  </header>

  <main class="container">
    <h2>Manage Customer Orders</h2>

    <?php if ($orders->num_rows === 0): ?>
      <p style="text-align:center;margin-top:40px;">No orders found.</p>
    <?php endif; ?>

    <?php while ($o = $orders->fetch_assoc()): ?>
      <div class="card">
        <div class="order-header">
          <strong>Order #<?= htmlspecialchars($o['id']) ?></strong> — 
          <?= htmlspecialchars($o['customer']) ?> — 

          <?php
          // ✅ Calculate total for this order dynamically
          $it_total = $mysqli->prepare("
            SELECT SUM(oi.quantity * mi.price) AS total
            FROM order_items oi
            JOIN menu_items mi ON mi.id = oi.menu_item_id
            WHERE oi.order_id = ?
          ");
          $it_total->bind_param('i', $o['id']);
          $it_total->execute();
          $total = $it_total->get_result()->fetch_assoc()['total'] ?? 0;
          ?>
          ₱<?= number_format((float)$total, 2) ?>

          <span class="status"><?= htmlspecialchars($o['order_status']) ?></span>
        </div>

        <!-- Display customer's address and contact -->
        <div class="customer-info">
          <strong>Address:</strong> <?= htmlspecialchars($o['address'] ?? '-') ?><br>
          <strong>Contact:</strong> <?= htmlspecialchars($o['contact_number'] ?? '-') ?>
        </div>

        <form method="post" onsubmit="return confirm('Are you sure?');">
          <input type="hidden" name="order_id" value="<?= (int)$o['id'] ?>">

          <select name="status">
            <?php 
              $opts = ['pending','preparing','ready','out for delivery','completed','delivered','cancelled'];
              foreach ($opts as $s): ?>
                <option value="<?= htmlspecialchars($s) ?>" <?= strtolower($s) === strtolower($o['order_status']) ? 'selected' : '' ?>>
                  <?= ucfirst(htmlspecialchars($s)) ?>
                </option>
            <?php endforeach; ?>
          </select>
          <button class="btn" type="submit" name="action" value="update">Update</button>
          <button class="btn btn-delete" type="submit" name="action" value="delete">Delete</button>

          <!-- ✅ Print Receipt Button -->
          <button type="button" class="btn btn-print" 
                  onclick="window.open('print_receipt.php?order_id=<?= $o['id'] ?>', '_blank')">
            Print Receipt
          </button>
        </form>

        <ul>
          <?php
            $it = $mysqli->prepare("
              SELECT oi.quantity, mi.name 
              FROM order_items oi 
              JOIN menu_items mi ON mi.id = oi.menu_item_id 
              WHERE oi.order_id = ?
            ");
            $it->bind_param('i', $o['id']);
            $it->execute();
            $items = $it->get_result();
            while ($row = $items->fetch_assoc()):
          ?>
            <li><?= htmlspecialchars($row['name']) ?> × <?= (int)$row['quantity'] ?></li>
          <?php endwhile; ?>
        </ul>
      </div>
    <?php endwhile; ?>
  </main>
</body>
</html>
