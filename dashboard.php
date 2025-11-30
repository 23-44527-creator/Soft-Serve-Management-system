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

// ✅ Fetch order stats
$total_orders = $mysqli->query("SELECT COUNT(*) AS cnt FROM orders")->fetch_assoc()['cnt'];
$pending_orders = $mysqli->query("SELECT COUNT(*) AS cnt FROM orders WHERE order_status='pending'")->fetch_assoc()['cnt'];
$completed_orders = $mysqli->query("SELECT COUNT(*) AS cnt FROM orders WHERE order_status='completed'")->fetch_assoc()['cnt'];
$cancelled_orders = $mysqli->query("SELECT COUNT(*) AS cnt FROM orders WHERE order_status='cancelled'")->fetch_assoc()['cnt'];

// ✅ Fetch payment method stats
$payment_methods = ['gcash','paymaya','card','cod','credit_debit'];
$payment_stats = [];
foreach($payment_methods as $method) {
    $count = $mysqli->query("SELECT COUNT(*) AS cnt FROM orders WHERE payment_method='$method'")->fetch_assoc()['cnt'] ?? 0;
    $payment_stats[$method] = $count;
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Staff Dashboard - SSMS</title>
<link rel="stylesheet" href="/assets/style.css">
<style>
body { font-family: 'Poppins', sans-serif; background: linear-gradient(135deg, #ff66b2, #ff1493); color: #fff; margin:0; }
header { background: rgba(255,255,255,0.1); backdrop-filter: blur(8px); display:flex; justify-content: space-between; align-items:center; padding:16px 30px; box-shadow: 0 4px 20px rgba(0,0,0,0.2); position: sticky; top:0; z-index:100; }
header h1 { font-size: 1.8rem; display:flex; align-items:center; gap:10px; }
nav a { color: #fff; text-decoration: none; margin-left:16px; font-weight:500; padding:8px 14px; border-radius:8px; transition:0.3s; }
nav a:hover { background: rgba(255,255,255,0.2); }
main.container { max-width:1000px; margin:40px auto; padding:20px; }
.stats { display:flex; gap:20px; flex-wrap:wrap; }
.stat-card { background: rgba(255,255,255,0.15); backdrop-filter: blur(10px); border-radius:14px; padding:20px; flex:1; text-align:center; box-shadow:0 4px 16px rgba(0,0,0,0.1); transition: transform 0.2s ease-in-out; }
.stat-card:hover { transform: translateY(-3px); }
.stat-card h2 { font-size:2rem; margin:0; }
.stat-card p { margin:5px 0 0; font-weight:500; }
</style>
</head>
<body>
<header>
<h1>🍦 SSMS Staff Dashboard</h1>
<nav>
  <a href="orders.php">Orders</a>
  <a href="../index.php">Home</a>
  <a href="../auth/logout.php">Logout</a>
</nav>
</header>

<main class="container">
  <h2>Order Overview</h2>
  <div class="stats">
    <div class="stat-card">
      <h2><?= $total_orders ?></h2>
      <p>Total Orders</p>
    </div>
    <div class="stat-card">
      <h2><?= $pending_orders ?></h2>
      <p>Pending Orders</p>
    </div>
    <div class="stat-card">
      <h2><?= $completed_orders ?></h2>
      <p>Completed Orders</p>
    </div>
    <div class="stat-card">
      <h2><?= $cancelled_orders ?></h2>
      <p>Cancelled Orders</p>
    </div>
  </div>

  <h2 style="margin-top:40px;">Payment Method Breakdown</h2>
  <div class="stats">
    <div class="stat-card">
      <h2><?= $payment_stats['gcash'] ?></h2>
      <p>GCash Orders</p>
    </div>
    <div class="stat-card">
      <h2><?= $payment_stats['paymaya'] ?></h2>
      <p>PayMaya Orders</p>
    </div>
    <div class="stat-card">
      <h2><?= $payment_stats['card'] ?></h2>
      <p>Card Orders</p>
    </div>
    <div class="stat-card">
      <h2><?= $payment_stats['cod'] ?></h2>
      <p>Cash on Delivery</p>
    </div>
    <div class="stat-card">
      <h2><?= $payment_stats['credit_debit'] ?></h2>
      <p>Credit/Debit Orders</p>
    </div>
  </div>
</main>
</body>
</html>
