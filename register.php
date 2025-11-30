<?php
session_start();
require_once '../db.php';

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $role = $_POST['role'];

    if (!$name || !$email || !$password || !$role) {
        $msg = 'All fields are required.';
    } else {
        $stmt = $mysqli->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->bind_param('s', $email);
        $stmt->execute();
        if ($stmt->get_result()->fetch_assoc()) {
            $msg = 'Email already in use.';
        } else {
            $hash = password_hash($password, PASSWORD_BCRYPT);
            $ins = $mysqli->prepare("INSERT INTO users (name,email,password,role) VALUES (?,?,?,?)");
            $ins->bind_param('ssss', $name, $email, $hash, $role);
            if ($ins->execute()) {
                header('Location: login.php');
                exit;
            } else {
                $msg = 'Registration failed.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Register - SSMS</title>
  <link rel="stylesheet" href="../assets/auth.css">
</head>
<body>
  <div class="auth-container">
    <div class="auth-card">
      <h1 class="brand">🍦 SSMS</h1>
      <p class="subtitle">Create your SSMS account</p>

      <?php if($msg): ?><div class="error"><?=$msg?></div><?php endif; ?>

      <form method="POST">
        <input type="text" name="name" placeholder="Full Name" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <select name="role" required>
          <option value="" disabled selected>Select Role</option>
          <option value="customer">Customer</option>
          <option value="staff">Staff</option>
          <option value="admin">Admin</option>
        </select>
        <button type="submit">Register</button>
        <p class="switch">Already have an account? <a href="login.php">Login</a></p>
      </form>
    </div>
  </div>
</body>
</html>
