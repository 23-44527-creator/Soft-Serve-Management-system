<?php
session_start();
require_once 'db.php';

// validate input
if (!isset($_GET['order'])) die('Missing order');
$order = (int)$_GET['order'];

// fetch order
$stmt = $mysqli->prepare("SELECT o.*, u.name as customer_name, u.email as customer_email FROM orders o JOIN users u ON u.id = o.user_id WHERE o.id = ?");
$stmt->bind_param('i', $order);
$stmt->execute();
$orderRow = $stmt->get_result()->fetch_assoc();
if (!$orderRow) die('Order not found');

// verify ownership or admin
$viewerId = $_SESSION['user_id'] ?? null;
if (!$viewerId) die('Access denied');
$viewerStmt = $mysqli->prepare("SELECT role FROM users WHERE id = ?");
$viewerStmt->bind_param('i', $viewerId);
$viewerStmt->execute();
$viewer = $viewerStmt->get_result()->fetch_assoc();
$viewerRole = $viewer['role'] ?? '';

if ($orderRow['user_id'] != $viewerId && $viewerRole !== 'admin') {
    die('Access denied');
}

// fetch order items
$itemsStmt = $mysqli->prepare("
  SELECT oi.qty, oi.price, mi.name
  FROM order_items oi
  JOIN menu_items mi ON mi.id = oi.menu_item_id
  WHERE oi.order_id = ?
");
$itemsStmt->bind_param('i', $order);
$itemsStmt->execute();
$itemsRes = $itemsStmt->get_result();
$items = [];
$calc_total = 0.0;
while ($row = $itemsRes->fetch_assoc()) {
    $items[] = $row;
    $calc_total += ((float)$row['price']) * ((int)$row['qty']);
}

// mark payment (if not already marked)
if ((int)$orderRow['paid'] === 0) {
    $ins = $mysqli->prepare("INSERT INTO payments (order_id, amount, method) VALUES (?, ?, ?)");
    $method = 'Stub';
    $ins->bind_param('dds', $order, $calc_total, $method);
    $ins->execute();

    // update orders.total, paid, and status
    $upd = $mysqli->prepare("UPDATE orders SET total = ?, paid = 1, status = 'Preparing' WHERE id = ?");
    $upd->bind_param('di', $calc_total, $order);
    $upd->execute();

    // refresh orderRow with the updated total and paid status
    $stmt = $mysqli->prepare("SELECT o.*, u.name as customer_name, u.email as customer_email FROM orders o JOIN users u ON u.id = o.user_id WHERE o.id = ?");
    $stmt->bind_param('i', $order);
    $stmt->execute();
    $orderRow = $stmt->get_result()->fetch_assoc();
}

// helper: format currency
function money($n) { return '₱' . number_format($n, 2); }
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Receipt — Order #<?=htmlspecialchars($orderRow['id'])?> | SSMS</title>
  <link rel="stylesheet" href="assets/style.css">
  <style>
    body { background: linear-gradient(135deg,#ff66b2,#ff1493); color:#fff; font-family: Inter, system-ui, -apple-system, "Poppins", Arial, sans-serif; }
    .receipt-wrap { max-width: 820px; margin: 28px auto; padding: 22px; background: rgba(255,255,255,0.06); border-radius: 12px; box-shadow: 0 8px 30px rgba(0,0,0,0.18); color: #fff; }
    .receipt-head { display:flex; justify-content:space-between; align-items:center; gap:12px; flex-wrap:wrap; }
    .brand { font-weight:800; font-size:22px; color:#fff; display:flex; align-items:center; gap:10px; }
    .brand .logo { font-size:26px; }
    .store-details { text-align:right; color:#ffe6f0; }
    .receipt-body { margin-top:20px; background: rgba(255,255,255,0.03); padding:16px; border-radius:10px; color:#fff; }
    table.receipt-table { width:100%; border-collapse:collapse; }
    table.receipt-table th, table.receipt-table td { padding:10px 8px; text-align:left; border-bottom:1px dashed rgba(255,255,255,0.06); }
    table.receipt-table th { color:#ffddec; font-weight:600; }
    .line-right { text-align:right; }
    .totals { margin-top:12px; display:flex; justify-content:flex-end; gap:18px; align-items:center; flex-wrap:wrap; }
    .totals .label { color:#ffe6f0; margin-right:8px; }
    .meta { margin-top:10px; color:#ffddec; font-size:0.95rem; display:flex; gap:16px; flex-wrap:wrap; }
    .actions { margin-top:18px; display:flex; gap:12px; justify-content:flex-end; flex-wrap:wrap; }
    .btn-print, .btn-back, .btn-dashboard { padding:10px 14px; border-radius:10px; border:none; cursor:pointer; font-weight:600; transition:0.3s ease; }
    .btn-print { background:#fff; color:#ff1493; }
    .btn-print:hover { background:#ffe6f0; }
    .btn-back { background: rgba(255,255,255,0.12); color:#fff; }
    .btn-back:hover { background: rgba(255,255,255,0.25); }
    .btn-dashboard { background:#fff; color:#ff1493; }
    .btn-dashboard:hover { background:#ffe6f0; }
    .small-muted { color:#ffddec; font-size:0.92rem; }
    @media print {
      body { background: #fff !important; color:#000 !important; }
      .receipt-wrap { box-shadow: none; background: #fff; color: #000; }
      .btn-print, .btn-back, .btn-dashboard { display:none; }
      a[href]:after { content: ""; }
    }
  </style>
</head>
<body>
  <div class="receipt-wrap">
    <div class="receipt-head">
      <div class="brand"><span class="logo">🍦</span> <div>SSMS<span style="font-weight:600;color:#ffe6f0;margin-left:8px;font-size:14px;">Soft Serve Management</span></div></div>
      <div class="store-details">
        <div><strong>Order #<?=htmlspecialchars($orderRow['id'])?></strong></div>
        <div class="small-muted">Placed: <?=htmlspecialchars($orderRow['created_at'])?></div>
      </div>
    </div>

    <div class="receipt-body">
      <div style="display:flex;justify-content:space-between;gap:12px;flex-wrap:wrap">
        <div>
          <h4 style="margin:0 0 8px 0">Customer</h4>
          <div><?=htmlspecialchars($orderRow['customer_name'])?></div>
          <div class="small-muted"><?=htmlspecialchars($orderRow['customer_email'])?></div>
        </div>

        <div style="text-align:right">
          <h4 style="margin:0 0 8px 0">Payment</h4>
          <div class="small-muted">Method: Stub</div>
          <div style="margin-top:6px"><strong>Status:</strong> <?=htmlspecialchars($orderRow['status'])?></div>
        </div>
      </div>

      <hr style="border:none;border-top:1px dashed rgba(255,255,255,0.06);margin:14px 0">

      <table class="receipt-table" role="table" aria-label="Order items">
        <thead>
          <tr>
            <th>Item</th>
            <th class="line-right">Qty</th>
            <th class="line-right">Price</th>
            <th class="line-right">Subtotal</th>
          </tr>
        </thead>
        <tbody>
        <?php
          $sum = 0.0;
          foreach ($items as $it):
            $sub = ((float)$it['price']) * ((int)$it['qty']);
            $sum += $sub;
        ?>
          <tr>
            <td><?=htmlspecialchars($it['name'])?></td>
            <td class="line-right"><?=intval($it['qty'])?></td>
            <td class="line-right"><?=money($it['price'])?></td>
            <td class="line-right"><?=money($sub)?></td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>

      <div class="totals">
        <div>
          <div class="small-muted">Subtotal</div>
          <div style="font-size:1.05rem"><?=money($sum)?></div>
        </div>
        <div>
          <div class="small-muted">Total</div>
          <div style="font-size:1.2rem;font-weight:700"><?=money($orderRow['total'])?></div>
        </div>
      </div>

      <div class="meta">
        <div>Order ID: <strong>#<?=htmlspecialchars($orderRow['id'])?></strong></div>
        <div>Paid: <strong><?= $orderRow['paid'] ? 'Yes' : 'No' ?></strong></div>
      </div>

      <div class="actions">
        <button class="btn-back" onclick="window.location.href='customer/orders.php'">Back to Orders</button>
        <button class="btn-dashboard" onclick="window.location.href='index.php'">🏠 Back to Dashboard</button>
        <button class="btn-print" onclick="window.print()">🖨️ Print Receipt</button>
      </div>
    </div>
  </div>

  <script>
    try { localStorage.removeItem('ssms_cart'); } catch(e) {}
  </script>
</body>
</html>
