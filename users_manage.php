<?php
session_start();
require_once '../db.php';
if (!isset($_SESSION['user_id'])) { header('Location: ../auth/login.php'); exit; }

$stmt = $mysqli->prepare("SELECT role FROM users WHERE id = ?");
$stmt->bind_param('i', $_SESSION['user_id']); 
$stmt->execute(); 
$role = $stmt->get_result()->fetch_assoc()['role'];
if ($role !== 'admin') die('Access denied');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['setrole'])) {
        $uid = (int)$_POST['uid']; 
        $r = $_POST['role'];
        $u = $mysqli->prepare("UPDATE users SET role = ? WHERE id = ?");
        $u->bind_param('si', $r, $uid); 
        $u->execute();
    }
    if (isset($_POST['delete'])) {
        $uid = (int)$_POST['delete'];
        $d = $mysqli->prepare("DELETE FROM users WHERE id = ?");
        $d->bind_param('i', $uid); 
        $d->execute();
    }
    header('Location: /ssms/admin/users_manage.php'); 
    exit;
}

$users = $mysqli->query("SELECT id,name,email,role,created_at FROM users ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Manage Users - SSMS</title>
<link rel="stylesheet" href="../assets/style.css">
<style>
  body {
    margin: 0;
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(135deg, #ff66b2, #ff1493);
    color: #fff;
  }

  .site-header {
    background: rgba(255,255,255,0.1);
    padding: 15px 30px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    backdrop-filter: blur(10px);
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
  }

  .site-header .brand { font-size: 1.5rem; font-weight: 700; display: flex; align-items: center; gap: 8px; }
  .site-header nav a { color: #fff; text-decoration: none; margin-left: 15px; font-weight: 500; padding: 6px 12px; border-radius: 6px; transition: background 0.3s; }
  .site-header nav a:hover { background: rgba(255,255,255,0.2); }

  .container { max-width: 1200px; margin: 40px auto; padding: 0 20px; }

  h2 { text-align: center; margin-bottom: 30px; font-size: 2rem; }

  .user-table {
    width: 100%;
    border-collapse: collapse;
    backdrop-filter: blur(8px);
    background: rgba(255,255,255,0.12);
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 6px 20px rgba(0,0,0,0.15);
  }

  .user-table th, .user-table td {
    padding: 12px 15px;
    text-align: left;
    font-size: 0.95rem;
  }

  .user-table th {
    background: rgba(255,255,255,0.2);
    font-weight: 600;
  }

  .user-table tr {
    transition: transform 0.2s, box-shadow 0.2s;
  }

  .user-table tr:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(0,0,0,0.2);
  }

  .user-table td form {
    display: inline-block;
    margin: 0;
  }

  select {
    padding: 5px 8px;
    border-radius: 6px;
    border: none;
    outline: none;
    font-size: 0.9rem;
    margin-right: 5px;
  }

  .btn {
    background: #fff;
    color: #ff1493;
    border: none;
    padding: 6px 10px;
    border-radius: 6px;
    font-weight: 600;
    cursor: pointer;
    transition: background 0.3s, transform 0.2s;
  }

  .btn:hover { background: #ffe6f5; transform: scale(1.05); }

  /* Responsive for mobile */
  @media (max-width: 768px) {
    .user-table th, .user-table td { font-size: 0.85rem; padding: 8px; }
    h2 { font-size: 1.5rem; }
    select { font-size: 0.85rem; }
    .btn { padding: 5px 8px; font-size: 0.85rem; }
  }
</style>
</head>
<body>

<header class="site-header">
  <div class="brand">🍦 SSMS</div>
  <nav><a href="../index.php">Home</a></nav>
</header>

<main class="container">
  <h2>Manage Users</h2>
  <table class="user-table">
    <thead>
      <tr>
        <th>ID</th><th>Name</th><th>Email</th><th>Role</th><th>Actions</th>
      </tr>
    </thead>
    <tbody>
    <?php while($u = $users->fetch_assoc()): ?>
      <tr>
        <td><?=$u['id']?></td>
        <td><?=htmlspecialchars($u['name'])?></td>
        <td><?=htmlspecialchars($u['email'])?></td>
        <td><?=$u['role']?></td>
        <td>
          <form method="post">
            <input type="hidden" name="uid" value="<?=$u['id']?>">
            <select name="role">
              <?php foreach(['customer','staff','admin'] as $r) echo '<option '.($r==$u['role']?'selected':'').'>'.$r.'</option>'; ?>
            </select>
            <button class="btn" name="setrole" type="submit">Set</button>
          </form>
          <form method="post" style="display:inline;">
            <button class="btn" name="delete" value="<?=$u['id']?>">Delete</button>
          </form>
        </td>
      </tr>
    <?php endwhile; ?>
    </tbody>
  </table>
</main>

</body>
</html>
