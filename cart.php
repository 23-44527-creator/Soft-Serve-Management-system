<?php
session_start();
if (!isset($_SESSION['user_id'])) {
  header('Location: ../auth/login.php');
  exit;
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Cart - SSMS</title>
<link rel="stylesheet" href="../assets/style.css">
<style>
/* Payment Buttons */
.payment-methods { 
    margin: 20px 0; 
    display: flex; 
    gap: 20px; 
    flex-wrap: wrap; 
}
.payment-method { 
    padding: 12px 20px; 
    border-radius: 12px; 
    cursor: pointer; 
    transition: transform 0.2s, box-shadow 0.3s; 
    flex: 1; 
    display: flex; 
    align-items: center; 
    justify-content: center; 
    font-weight: 600;
    color: #fff;
    gap: 12px;
    box-shadow: 0 2px 6px rgba(0,0,0,0.2);
}
.payment-method img.pay-logo {
    width: 36px;       
    height: 36px;
    background: #fff;  
    border-radius: 8px;
    padding: 4px;
    transition: transform 0.2s;
}
.payment-method:hover img.pay-logo {
    transform: scale(1.1);
}

/* Brand Colors */
.payment-method[data-method="gcash"] { background: #00b140; }
.payment-method[data-method="paymaya"] { background: #0076d6; }
.payment-method[data-method="card"] { background: #444; }
.payment-method[data-method="credit_debit"] { background: #ff6600; }
.payment-method[data-method="cod"] { background: #ff1493; }

.payment-method.selected { 
    transform: scale(1.05); 
    box-shadow: 0 4px 12px rgba(0,0,0,0.35);
}

.qr-container { margin-top: 20px; text-align: center; }
.checkout-btn { 
    margin-top: 20px; 
    width: 100%; 
    font-size: 1.1rem; 
    background:#ff1493; 
    color:#fff; 
    border:none; 
    border-radius:12px; 
    padding:12px; 
    cursor:pointer; 
    font-weight:600; 
    transition:0.3s;
}
.checkout-btn:hover { background:#ff66b2; }
.muted { opacity: 0.7; text-align:center; }
</style>
</head>
<body>
<header class="site-header">
  <div class="brand">🍦 SSMS</div>
  <nav class="main-nav">
    <a href="menu.php" class="nav-btn">🍨 Menu</a>
    <a href="../index.php" class="nav-btn">🏠 Home</a>
    <a href="../auth/logout.php" class="nav-btn">Logout</a>
  </nav>
</header>

<main class="container">
  <section class="hero card center">
    <h1>Your Cart</h1>
    <p class="lead">Review your soft serve selection before placing your order!</p>
  </section>

  <section class="cart-section">
    <div id="cart-root" class="cart-card card"></div>

    <div class="payment-methods">
      <div class="payment-method selected" data-method="gcash">
        <img src="../assets/payments/gcash.png" class="pay-logo" alt="GCash"> GCash
      </div>
      <div class="payment-method" data-method="card">
        <img src="../assets/payments/card.png" class="pay-logo" alt="Card"> Card
      </div>
      <div class="payment-method" data-method="cod">
        <img src="../assets/payments/cod.png" class="pay-logo" alt="Cash on Delivery"> COD
      </div>
      <div class="payment-method" data-method="paymaya">
        <img src="../assets/payments/maya.png" class="pay-logo" alt="PayMaya"> PayMaya
      </div>
      <div class="payment-method" data-method="credit_debit">
        <img src="../assets/payments/credit.png" class="pay-logo" alt="Credit/Debit"> Credit/Debit
      </div>
    </div>

    <div class="qr-container" id="qr-container"></div>

    <form id="checkout-form" method="post" action="../order_process.php" class="checkout-form">
      <input type="hidden" name="cart_data" id="cart_data">
      <input type="hidden" name="payment_method" id="payment_method" value="gcash">
      <input type="hidden" name="temp_order_id" id="temp_order_id">
      <button class="checkout-btn" type="submit">Place Order 🍦</button>
    </form>
  </section>
</main>

<footer class="site-footer">© <?= date('Y') ?> Soft Serve Management System</footer>

<script src="https://cdn.jsdelivr.net/npm/qrcode/build/qrcode.min.js"></script>
<script>
const cartRoot = document.getElementById('cart-root');
const cartDataInput = document.getElementById('cart_data');
const paymentInput = document.getElementById('payment_method');
const qrContainer = document.getElementById('qr-container');
const tempOrderInput = document.getElementById('temp_order_id');
const methods = document.querySelectorAll('.payment-method');

// Generate temporary order ID
const tempOrderId = 'ORD-' + Date.now() + '-' + Math.floor(Math.random()*1000);
tempOrderInput.value = tempOrderId;

function renderCart() {
  const cart = JSON.parse(localStorage.getItem('ssms_cart') || '[]');
  if (cart.length === 0) {
    cartRoot.innerHTML = '<p class="muted">🛒 Your cart is empty.</p>';
    qrContainer.innerHTML = '';
    return;
  }

  let total = 0;
  let html = `<table class="cart-table"><thead><tr><th>Item</th><th>Qty</th><th>Price</th><th>Subtotal</th></tr></thead><tbody>`;
  cart.forEach(it => {
    const sub = it.price * it.qty;
    total += sub;
    html += `<tr><td>${it.name}</td><td>${it.qty}</td><td>₱${it.price.toFixed(2)}</td><td>₱${sub.toFixed(2)}</td></tr>`;
  });
  html += `</tbody></table><div class="cart-total"><strong>Total: ₱${total.toFixed(2)}</strong></div>`;
  cartRoot.innerHTML = html;
  cartDataInput.value = JSON.stringify(cart);

  renderQR(total);
}

function renderQR(total) {
  const method = paymentInput.value;
  qrContainer.innerHTML = '';
  if (method === 'gcash' || method === 'paymaya') {
    const qrText = `SSMS Payment\nOrderID: ${tempOrderId}\nAmount: ₱${total.toFixed(2)}\nCustomer ID: <?= $_SESSION['user_id'] ?>`;
    QRCode.toCanvas(qrContainer, qrText, { width: 200 }, function (error) {
      if (error) console.error(error);
    });
  }
}

methods.forEach(m => {
  m.addEventListener('click', () => {
    methods.forEach(x => x.classList.remove('selected'));
    m.classList.add('selected');
    paymentInput.value = m.dataset.method;
    const cart = JSON.parse(localStorage.getItem('ssms_cart') || '[]');
    let total = cart.reduce((a,b) => a + b.price*b.qty, 0);
    renderQR(total);
  });
});

document.getElementById('checkout-form').addEventListener('submit', function() {
    const cart = JSON.parse(localStorage.getItem('ssms_cart') || '[]');
    if(cart.length > 0){
        cartDataInput.value = JSON.stringify(cart);
        localStorage.removeItem('ssms_cart');
        renderCart();
    }
});

renderCart();
</script>
</body>
</html>
