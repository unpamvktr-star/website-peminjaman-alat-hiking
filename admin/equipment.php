<?php
require __DIR__ . '/../config.php';
if (!is_admin()) redirect('../index.php');

// Create / Update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $price = (int)($_POST['price'] ?? 0);
    $stock = (int)($_POST['stock'] ?? 0);
    $desc = trim($_POST['description'] ?? '');
    $id = (int)($_POST['id'] ?? 0);
    $imgName = null;

    if (!empty($_FILES['image']['name'])) {
        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg','jpeg','png','webp','gif'];
        if (in_array($ext, $allowed)) {
            $imgName = 'eq_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
            move_uploaded_file($_FILES['image']['tmp_name'], UPLOADS_EQUIPMENT . '/' . $imgName);
        }
    }

    if ($id > 0) {
        if ($imgName) {
            $stmt = $mysqli->prepare("UPDATE equipment SET name=?, description=?, price_per_day=?, stock=?, image=? WHERE id=?");
            $stmt->bind_param('ssdisi', $name, $desc, $price, $stock, $imgName, $id);
        } else {
            $stmt = $mysqli->prepare("UPDATE equipment SET name=?, description=?, price_per_day=?, stock=? WHERE id=?");
            $stmt->bind_param('ssdii', $name, $desc, $price, $stock, $id);
        }
        $stmt->execute();
        $_SESSION['flash'] = 'Alat diperbarui.';
    } else {
        $stmt = $mysqli->prepare("INSERT INTO equipment (name, description, price_per_day, stock, image) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param('ssdis', $name, $desc, $price, $stock, $imgName);
        $stmt->execute();
        $_SESSION['flash'] = 'Alat ditambahkan.';
    }
    redirect('equipment.php');
}

// Delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $mysqli->query("DELETE FROM equipment WHERE id=" . $id);
    $_SESSION['flash'] = 'Alat dihapus.';
    redirect('equipment.php');
}

$list = $mysqli->query("SELECT * FROM equipment ORDER BY id DESC");
$edit = null;
if (isset($_GET['edit'])) {
    $id = (int)$_GET['edit'];
    $r = $mysqli->query("SELECT * FROM equipment WHERE id=" . $id);
    $edit = $r->fetch_assoc();
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Kelola Alat - Admin</title>
  <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
  <div class="nav">
    <div class="container flex">
      <a class="brand" href="index.php">Admin</a>
      <div class="navlinks right">
        <a href="equipment.php">Kelola Alat</a>
        <a href="loans.php">Peminjaman</a>
                <a href="rekap.php">Rekap/Statistik</a>
<a class="btn secondary" href="../index.php">Web</a>
      </div>
    </div>
  </div>

  <div class="section">
    <div class="container">
      <h2>Kelola Alat</h2>
      <?php echo flash_message(); ?>
      <form method="post" class="form" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?php echo $edit['id'] ?? 0; ?>">
        <input class="input" type="text" name="name" placeholder="Nama alat" required value="<?php echo htmlspecialchars($edit['name'] ?? ''); ?>">
        <textarea class="input" name="description" placeholder="Deskripsi"><?php echo htmlspecialchars($edit['description'] ?? ''); ?></textarea>
        <input class="input" type="number" name="price" placeholder="Harga/hari" required value="<?php echo htmlspecialchars($edit['price_per_day'] ?? ''); ?>">
        <input class="input" type="number" name="stock" placeholder="Stok" required value="<?php echo htmlspecialchars($edit['stock'] ?? ''); ?>">
        <input class="input" type="file" name="image" accept="image/*">
        <button class="btn" type="submit"><?php echo $edit ? 'Update' : 'Tambah'; ?></button>
      </form>

      <div class="section">
        <table class="table">
          <thead><tr><th>Gambar</th><th>Nama</th><th>Harga/hari</th><th>Stok</th><th>Aksi</th></tr></thead>
          <tbody>
            <?php while($e = $list->fetch_assoc()): ?>
            <tr>
              <td>
                <?php if ($e['image']): ?>
                  <img src="../uploads/equipment/<?php echo htmlspecialchars($e['image']); ?>" style="width:70px;height:50px;object-fit:cover">
                <?php else: ?>
                  -
                <?php endif; ?>
              </td>
              <td><?php echo htmlspecialchars($e['name']); ?></td>
              <td><?php echo rupiah($e['price_per_day']); ?></td>
              <td><?php echo (int)$e['stock']; ?></td>
              <td class="flex">
                <a class="btn secondary" href="equipment.php?edit=<?php echo $e['id']; ?>">Edit</a>
                <a class="btn danger" href="equipment.php?delete=<?php echo $e['id']; ?>" onclick="return confirm('Hapus alat ini?')">Hapus</a>
              </td>
            </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>

    </div>
  </div>
</body>
</html>
