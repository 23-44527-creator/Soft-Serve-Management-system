<?php
session_start();
require_once 'db.php';

$user = null;
if (isset($_SESSION['user_id'])) {
    $stmt = $mysqli->prepare("SELECT id,name,role FROM users WHERE id = ?");
    $stmt->bind_param('i', $_SESSION['user_id']);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($res) $user = $res->fetch_assoc();
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>SSMS - Soft Serve Management System</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
  <header class="site-header">
    <div class="brand">🍦 SSMS</div>
    <div class="auth-actions">
      <?php if($user): ?>
        <span class="greet">Hi, <?=htmlspecialchars($user['name'])?></span>
        <a class="btn small" href="auth/logout.php">Logout</a>
      <?php else: ?>
        <a class="btn small" href="auth/login.php">Login</a>
        <a class="btn small" href="auth/register.php">Register</a>
      <?php endif; ?>
    </div>
  </header>

  <main class="container">
    <section class="hero card center">
      <h1>Welcome to Soft Serve Management System</h1>
      <p class="lead">Manage soft serve orders, customers, and menu items in one sweet place.</p>
    </section>

    <section class="grid-menu">
      <?php if(!$user): ?>
        <div class="menu-card" onclick="window.location='auth/login.php'">
          <h2>🧁 Browse Menu</h2>
          <p>View available flavors and soft serve specials.</p>
        </div>
      <?php elseif($user['role'] === 'customer'): ?>
        <div class="menu-card" onclick="window.location='customer/menu.php'">
          <h2>🍨 Order Menu</h2>
          <p>Browse and order your favorite soft serves.</p>
        </div>
        <div class="menu-card" onclick="window.location='customer/orders.php'">
          <h2>📦 My Orders</h2>
          <p>Track your current and past orders.</p>
        </div>
      <?php elseif($user['role'] === 'staff'): ?>
        <div class="menu-card" onclick="window.location='staff/orders.php'">
          <h2>🧾 Manage Orders</h2>
          <p>View and update orders from customers.</p>
        </div>
      <?php elseif($user['role'] === 'admin'): ?>
        <div class="menu-card" onclick="window.location='admin/menu_manage.php'">
          <h2>🍧 Manage Menu</h2>
          <p>Add or edit soft serve items.</p>
        </div>
        <div class="menu-card" onclick="window.location='admin/users_manage.php'">
          <h2>👥 Manage Users</h2>
          <p>Control staff and customer accounts.</p>
        </div>
      <?php endif; ?>
    </section>

    <section class="mission-vision">
      <div class="card mv">
        <h2>Our Mission</h2>
        <p>To deliver happiness through soft serve ice cream — made simple, fast, and delicious with modern technology.</p>
      </div>
      <div class="card mv">
        <h2>Our Vision</h2>
        <p>To become the top local soft serve platform known for its quality, speed, and sweet experience.</p>
      </div>
    </section>
  </main>

  <footer class="site-footer">
    © <?=date('Y')?> Soft Serve Management System
  </footer>
</body>
</html>
