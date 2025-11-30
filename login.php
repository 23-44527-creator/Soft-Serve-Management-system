<?php
session_start();
require_once '../db.php';

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $role = $_POST['role'];
    $address = isset($_POST['address']) ? trim($_POST['address']) : null;
    $contact_number = isset($_POST['contact_number']) ? trim($_POST['contact_number']) : null;

    // Enforce address and contact number for customers
    if ($role === 'customer' && (empty($address) || empty($contact_number))) {
        $msg = 'Please enter your address and contact number for Customer role.';
    } else {
        $stmt = $mysqli->prepare("SELECT id, name, password, role, address, contact_number FROM users WHERE email = ? AND role = ?");
        $stmt->bind_param('ss', $email, $role);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();

        if ($user && password_verify($password, $user['password'])) {

            // Update address and contact number for customers
            if ($role === 'customer') {
                $upd = $mysqli->prepare("UPDATE users SET address = ?, contact_number = ? WHERE id = ?");
                $upd->bind_param('ssi', $address, $contact_number, $user['id']);
                $upd->execute();
            }

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['name'] = $user['name'];

            if ($user['role'] === 'admin') header('Location: ../admin/dashboard.php');
            elseif ($user['role'] === 'staff') header('Location: ../staff/orders.php');
            else header('Location: ../index.php');
            exit;
        } else {
            $msg = 'Invalid credentials or role.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Login - SSMS</title>
  <link rel="stylesheet" href="../assets/auth.css">
</head>
<body>
  <div class="auth-container">
    <div class="auth-card">
      <h1 class="brand">🍦 SSMS</h1>
      <p class="subtitle">Manage your soft serve business</p>

      <?php if($msg): ?><div class="error"><?=$msg?></div><?php endif; ?>

      <form method="POST" id="loginForm">
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <select name="role" id="roleSelect" required>
          <option value="" disabled selected>Select Role</option>
          <option value="customer">Customer</option>
          <option value="staff">Staff</option>
          <option value="admin">Admin</option>
        </select>

        <!-- Address field for customer, hidden by default -->
        <div id="addressField" style="display:none; margin-top:10px;">
          <input type="text" name="address" placeholder="Address" id="addressInput">
        </div>

        <!-- Contact Number field for customer, hidden by default -->
        <div id="contactField" style="display:none; margin-top:10px;">
          <input type="text" name="contact_number" placeholder="Contact Number" id="contactInput">
        </div>

        <div class="extras">
          <label><input type="checkbox" name="remember"> Remember me</label>
          <a href="#">Forgot?</a>
        </div>
        <button type="submit">Login</button>
        <p class="switch">Don't have an account? <a href="register.php">Register</a></p>
      </form>
    </div>
  </div>

  <script>
    const roleSelect = document.getElementById('roleSelect');
    const addressField = document.getElementById('addressField');
    const addressInput = document.getElementById('addressInput');
    const contactField = document.getElementById('contactField');
    const contactInput = document.getElementById('contactInput');

    roleSelect.addEventListener('change', function() {
        if(this.value === 'customer') {
            addressField.style.display = 'block';
            addressInput.required = true;

            contactField.style.display = 'block';
            contactInput.required = true;
        } else {
            addressField.style.display = 'none';
            addressInput.required = false;

            contactField.style.display = 'none';
            contactInput.required = false;
        }
    });
  </script>
</body>
</html>
