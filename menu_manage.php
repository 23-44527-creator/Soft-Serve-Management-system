<?php
session_start();
require_once '../db.php';

// ✅ Access control
if (!isset($_SESSION['user_id'])) {
  header('Location: ../auth/login.php');
  exit;
}

$stmt = $mysqli->prepare("SELECT role FROM users WHERE id = ?");
$stmt->bind_param('i', $_SESSION['user_id']);
$stmt->execute();
$role = $stmt->get_result()->fetch_assoc()['role'];

if ($role !== 'admin') {
  die('Access denied');
}

// ✅ Handle add / delete
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // --- Add Menu Item ---
    if (isset($_POST['add'])) {
        $name = trim($_POST['name']);
        $description = trim($_POST['description']);
        $price = (float)$_POST['price'];
        $imagePath = null;

        // ✅ Handle image upload
        if (!empty($_FILES['image']['name'])) {
            $uploadDir = '../uploads/';
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

            $fileName = time() . '_' . basename($_FILES['image']['name']);
            $targetFile = $uploadDir . $fileName;

            $allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];
            if (in_array($_FILES['image']['type'], $allowedTypes)) {
                if (move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)) {
                    $imagePath = 'uploads/' . $fileName;
                }
            }
        }

        $stmt = $mysqli->prepare("INSERT INTO menu_items (name, description, price, image) VALUES (?, ?, ?, ?)");
        $stmt->bind_param('ssds', $name, $description, $price, $imagePath);
        $stmt->execute();

        header('Location: menu_manage.php');
        exit;
    }

    // --- Delete Menu Item ---
    if (isset($_POST['delete'])) {
        $id = (int)$_POST['delete'];

        // Delete image file too
        $imgRes = $mysqli->prepare("SELECT image FROM menu_items WHERE id=?");
        $imgRes->bind_param('i', $id);
        $imgRes->execute();
        $imgRow = $imgRes->get_result()->fetch_assoc();
        if (!empty($imgRow['image']) && file_exists('../' . $imgRow['image'])) {
            unlink('../' . $imgRow['image']);
        }

        $stmt = $mysqli->prepare("DELETE FROM menu_items WHERE id=?");
        $stmt->bind_param('i', $id);
        $stmt->execute();

        header('Location: menu_manage.php');
        exit;
    }
}

// ✅ Fetch menu items
$items = $mysqli->query("SELECT * FROM menu_items ORDER BY created_at DESC");
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Manage Menu - SSMS</title>
  <link rel="stylesheet" href="../assets/style.css">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(135deg, #ff66b2, #ff1493);
      margin: 0;
      color: #fff;
    }

    header {
      background: rgba(255,255,255,0.1);
      padding: 16px 24px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      box-shadow: 0 4px 20px rgba(0,0,0,0.2);
    }

    header a {
      color: #fff;
      text-decoration: none;
      margin-left: 10px;
      font-weight: 500;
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
    }

    input, textarea, select {
      width: 100%;
      padding: 10px;
      border-radius: 8px;
      border: none;
      margin-bottom: 10px;
    }

    .btn {
      background: #fff;
      color: #ff1493;
      padding: 10px 18px;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      font-weight: 600;
      transition: 0.3s ease;
    }

    .btn:hover {
      background: #ffe6f3;
      transform: scale(1.03);
    }

    .menu-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 20px;
      margin-top: 20px;
    }

    .menu-item {
      background: rgba(255,255,255,0.1);
      border-radius: 14px;
      padding: 16px;
      text-align: center;
      transition: transform 0.2s ease, box-shadow 0.3s ease;
    }

    .menu-item:hover {
      transform: translateY(-6px);
      box-shadow: 0 8px 18px rgba(0,0,0,0.25);
    }

    /* ✅ Improved image display */
    .menu-item img {
      width: 100%;
      height: 220px;
      object-fit: cover;
      border-radius: 12px;
      margin-bottom: 12px;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .menu-item img:hover {
      transform: scale(1.05);
      box-shadow: 0 6px 20px rgba(0,0,0,0.25);
    }

    .img-preview {
      width: 100%;
      max-height: 200px;
      object-fit: cover;
      display: none;
      border-radius: 10px;
      margin-bottom: 10px;
    }
  </style>
</head>
<body>
  <header>
    <h2>🍦 SSMS Admin Menu Management</h2>
    <nav>
      <a href="../admin/dashboard.php">Dashboard</a>
      <a href="../auth/logout.php">Logout</a>
    </nav>
  </header>

  <main class="container">
    <section class="card">
      <h2>Add New Menu Item</h2>
      <form method="post" enctype="multipart/form-data">
        <label>Name</label>
        <input name="name" required>
        <label>Description</label>
        <textarea name="description"></textarea>
        <label>Price (₱)</label>
        <input name="price" type="number" step="0.01" required>
        <label>Image</label>
        <input type="file" name="image" accept="image/*" onchange="previewImage(event)">
        <img id="imgPreview" class="img-preview" alt="Preview">

        <button class="btn" name="add" type="submit">Add Item</button>
      </form>
    </section>

    <section>
      <h2>Existing Menu Items</h2>
      <div class="menu-grid">
        <?php while($it = $items->fetch_assoc()): ?>
          <div class="menu-item">
            <?php if (!empty($it['image'])): ?>
              <img src="../<?= htmlspecialchars($it['image']) ?>" alt="<?= htmlspecialchars($it['name']) ?>">
            <?php else: ?>
              <img src="../assets/no-image.png" alt="No image">
            <?php endif; ?>
            <h3><?= htmlspecialchars($it['name']) ?></h3>
            <p><?= htmlspecialchars($it['description']) ?></p>
            <strong>₱<?= number_format($it['price'], 2) ?></strong>
            <form method="post" onsubmit="return confirmDelete('<?= htmlspecialchars($it['name']) ?>')" style="margin-top:10px;">
              <button class="btn" name="delete" value="<?= $it['id'] ?>">Delete</button>
            </form>
          </div>
        <?php endwhile; ?>
      </div>
    </section>
  </main>

  <script>
    // ✅ Preview image before uploading
    function previewImage(event) {
      const img = document.getElementById('imgPreview');
      img.src = URL.createObjectURL(event.target.files[0]);
      img.style.display = 'block';
    }

    // ✅ Ask for confirmation before deleting
    function confirmDelete(itemName) {
      return confirm(`Are you sure you want to delete "${itemName}" from the menu?`);
    }
  </script>
</body>
</html>
