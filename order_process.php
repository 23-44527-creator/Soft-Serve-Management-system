<?php
session_start();
require_once __DIR__ . '/db.php';

// ✅ Login check
if (!isset($_SESSION['user_id'])) {
    header('Location: auth/login.php');
    exit;
}

$user_id = $_SESSION['user_id'];

// ✅ Get POST data
$cart = json_decode($_POST['cart_data'], true);
$payment_method = $_POST['payment_method'] ?? 'qr';

// ✅ Validate cart
if (!$cart || !is_array($cart) || count($cart) === 0) {
    die("Cart is empty or invalid.");
}

// ✅ Calculate total
$total = 0;
foreach ($cart as $item) {
    if (!isset($item['id'], $item['qty'], $item['price'])) {
        die("Cart item is missing required fields.");
    }

    $qty = (int)$item['qty'];
    $price = (float)$item['price'];
    $total += $price * $qty;
}

// ✅ Optional: debug
// error_log("Calculated total: $total");

$created_at = date('Y-m-d H:i:s');

try {
    $mysqli->begin_transaction();

    // ✅ Insert order
    $stmt = $mysqli->prepare("INSERT INTO orders (user_id, total, payment_method, created_at) VALUES (?, ?, ?, ?)");
    if (!$stmt) throw new Exception($mysqli->error);
    $stmt->bind_param("idss", $user_id, $total, $payment_method, $created_at);
    $stmt->execute();
    $order_id = $stmt->insert_id;
    $stmt->close();

    // ✅ Insert order items
    $stmtItem = $mysqli->prepare("INSERT INTO order_items (order_id, menu_item_id, quantity, price) VALUES (?, ?, ?, ?)");
    if (!$stmtItem) throw new Exception($mysqli->error);

    foreach ($cart as $item) {
        $menu_id = (int)$item['id'];
        $quantity = (int)$item['qty'];
        $price = (float)$item['price'];
        $stmtItem->bind_param("iiid", $order_id, $menu_id, $quantity, $price);
        $stmtItem->execute();
    }
    $stmtItem->close();

    $mysqli->commit();

    // ✅ Redirect to orders page
    header("Location: customer/orders.php?order_success=1&order_id=" . $order_id);
    exit;

} catch (Exception $e) {
    $mysqli->rollback();
    die("Order failed: " . $e->getMessage());
}

$mysqli->close();
?>
