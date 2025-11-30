<?php
session_start();
require_once '../db.php';

// Fetch available menu items
$items = [];
$res = $mysqli->query("SELECT * FROM menu_items WHERE available = 1 ORDER BY created_at DESC");
while ($r = $res->fetch_assoc()) {
    $items[] = $r;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Menu - SSMS</title>
  <link rel="stylesheet" href="../assets/style.css">
  <style>
    body {
      background: linear-gradient(135deg, #ff66b2, #ff1493);
      color: #fff;
      font-family: 'Poppins', sans-serif;
      margin: 0;
    }

    /* Header */
    .site-header {
      background: rgba(255,255,255,0.1);
      padding: 15px 30px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      backdrop-filter: blur(10px);
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }
    .brand { font-size: 1.5rem; font-weight: 700; display: flex; align-items: center; gap: 8px; }
    .main-nav a {
      color: #fff;
      text-decoration: none;
      margin-left: 15px;
      font-weight: 500;
      padding: 8px 14px;
      border-radius: 6px;
      transition: background 0.3s;
    }
    .main-nav a:hover { background: rgba(255,255,255,0.2); }

    /* Container */
    .container { max-width: 1200px; margin: 40px auto; padding: 0 20px; }

    .hero {
      text-align: center;
      background: rgba(255,255,255,0.15);
      padding: 30px;
      border-radius: 15px;
      box-shadow: 0 6px 20px rgba(0,0,0,0.15);
      margin-bottom: 40px;
    }

    /* Menu Grid */
    .menu-grid {
      display: grid;
      grid-template-columns: repeat(5, 1fr);
      column-gap: 25px; /* horizontal spacing */
      row-gap: 40px;    /* vertical spacing between rows */
    }
    @media (max-width: 1200px) { .menu-grid { grid-template-columns: repeat(4, 1fr); } }
    @media (max-width: 992px)  { .menu-grid { grid-template-columns: repeat(3, 1fr); } }
    @media (max-width: 768px)  { .menu-grid { grid-template-columns: repeat(2, 1fr); } }
    @media (max-width: 500px)  { .menu-grid { grid-template-columns: 1fr; } }

    /* Menu Card */
    .menu-card {
      background: rgba(255,255,255,0.12);
      border-radius: 15px;
      padding: 15px;
      box-shadow: 0 5px 15px rgba(0,0,0,0.2);
      backdrop-filter: blur(8px);
      transition: transform 0.3s, box-shadow 0.3s;
      text-align: center;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      height: 100%;
    }
    .menu-card:hover { transform: translateY(-5px); box-shadow: 0 8px 20px rgba(0,0,0,0.3); }
    .menu-card img { width: 100%; height: 160px; object-fit: cover; border-radius: 12px; margin-bottom: 12px; }
    .menu-card h3 { margin: 8px 0 5px; font-size: 1.1rem; color: #fff; }
    .menu-card p { color: #ffe6f5; font-size: 0.9rem; margin-bottom: 10px; min-height: 40px; }

    .menu-footer { display: flex; justify-content: space-between; align-items: center; margin-top: auto; }
    .menu-footer strong { font-size: 1rem; color: #fff; }
    .btn {
      background: #fff;
      color: #ff1493;
      border: none;
      padding: 8px 12px;
      border-radius: 8px;
      font-weight: 600;
      cursor: pointer;
      transition: background 0.3s, transform 0.2s;
    }
    .btn:hover { background: #ffe6f5; transform: scale(1.05); }

    .site-footer {
      text-align: center;
      padding: 20px;
      color: #fff;
      font-size: 0.9rem;
      opacity: 0.9;
    }

    .center { text-align: center; padding: 20px; }
  </style>
</head>
<body>
  <header class="site-header">
    <div class="brand">🍦 SSMS</div>
    <nav class="main-nav">
      <a href="../index.php">🏠 Home</a>
      <a href="cart.php">🛒 Cart</a>
      <?php if (isset($_SESSION['user_id'])): ?>
        <a href="../auth/logout.php">Logout</a>
      <?php else: ?>
        <a href="../auth/login.php">Login</a>
      <?php endif; ?>
    </nav>
  </header>

  <main class="container">
    <section class="hero">
      <h1>🍨 Soft Serve Menu</h1>
      <p class="lead">Choose your favorite flavor and make your day a little sweeter!</p>
    </section>

    <div class="menu-grid">
      <?php if (!empty($items)): ?>
        <?php foreach ($items as $it): ?>
          <div class="menu-card">
            <img src="../<?= htmlspecialchars($it['image'] ?: 'assets/no-image.png') ?>" alt="<?= htmlspecialchars($it['name']) ?>">
            <h3><?= htmlspecialchars($it['name']) ?></h3>
            <p><?= htmlspecialchars($it['description']) ?></p>
            <div class="menu-footer">
              <strong>₱<?= number_format($it['price'], 2) ?></strong>
              <button class="btn add-to-cart"
                      data-id="<?= $it['id'] ?>"
                      data-name="<?= htmlspecialchars($it['name'], ENT_QUOTES) ?>"
                      data-price="<?= $it['price'] ?>">Add</button>
            </div>
          </div>
        <?php endforeach; ?>
      <?php else: ?>
        <div class="center"><p>No menu items available right now 🍦</p></div>
      <?php endif; ?>
    </div>
  </main>

  <footer class="site-footer">
    © <?= date('Y') ?> Soft Serve Management System
  </footer>

  <script src="../assets/app.js"></script>
</body>
</html>
