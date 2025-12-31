<?php
require __DIR__ . '/config.php';

// Tambah ke keranjang
if (isset($_POST['add_to_cart'])) {
    $id = (int)($_POST['equipment_id'] ?? 0);
    $qty = max(1, (int)($_POST['qty'] ?? 1));
    $res = $mysqli->prepare("SELECT id, name, price_per_day, stock FROM equipment WHERE id=?");
    $res->bind_param('i', $id);
    $res->execute();
    $item = $res->get_result()->fetch_assoc();
    if ($item) {
        if (!isset($_SESSION['cart'][$id])) {
            $_SESSION['cart'][$id] = ['id'=>$item['id'], 'name'=>$item['name'], 'price'=>$item['price_per_day'], 'qty'=>0, 'stock'=>$item['stock']];
        }
        $_SESSION['cart'][$id]['qty'] += $qty;
        if ($_SESSION['cart'][$id]['qty'] > $item['stock']) {
            $_SESSION['cart'][$id]['qty'] = $item['stock'];
            $_SESSION['flash'] = 'Jumlah melebihi stok. Disesuaikan ke stok tersedia.';
        } else {
            $_SESSION['flash'] = 'Ditambahkan ke keranjang.';
        }
    }
    redirect('cart.php');
}

// Update qty
if (isset($_POST['update_qty'])) {
    foreach ($_POST['qty'] as $id => $q) {
        $id = (int)$id;
        $q = max(0, (int)$q);
        if (isset($_SESSION['cart'][$id])) {
            // cek stok terkini
            $res = $mysqli->prepare("SELECT stock FROM equipment WHERE id=?");
            $res->bind_param('i', $id);
            $res->execute();
            $stock = $res->get_result()->fetch_row()[0] ?? 0;
            $_SESSION['cart'][$id]['qty'] = min($q, $stock);
            if ($_SESSION['cart'][$id]['qty'] <= 0) unset($_SESSION['cart'][$id]);
        }
    }
    $_SESSION['flash'] = 'Keranjang diperbarui.';
    redirect('cart.php');
}

// Hapus item
if (isset($_GET['remove'])) {
    $rid = (int)$_GET['remove'];
    unset($_SESSION['cart'][$rid]);
    $_SESSION['flash'] = 'Item dihapus.';
    redirect('cart.php');
}

$items = array_values($_SESSION['cart']);
$subtotal = 0;
foreach ($items as $i) { $subtotal += $i['price'] * $i['qty']; }
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Keranjang - HikeRent</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
  <div class="nav">
    <div class="container flex">
      <a class="brand" href="index.php">HikeRent</a>
      <div class="navlinks right">
        <a href="index.php">Home</a>
        <a href="logout.php" class="btn secondary">Logout</a>
      </div>
    </div>
  </div>
  <div class="section">
    <div class="container">
      <h2>Keranjang</h2>
      <?php echo flash_message(); ?>
      <?php if (!$items): ?>
        <p>Keranjang kosong.</p>
      <?php else: ?>
        <form method="post">
          <table class="table">
            <thead><tr><th>Alat</th><th>Harga/hari</th><th>Qty</th><th>Subtotal</th><th></th></tr></thead>
            <tbody>
              <?php foreach ($items as $it): ?>
              <tr>
                <td><?php echo htmlspecialchars($it['name']); ?></td>
                <td><?php echo rupiah($it['price']); ?></td>
                <td><input class="input" style="max-width:90px" type="number" name="qty[<?php echo $it['id']; ?>]" min="0" value="<?php echo (int)$it['qty']; ?>"></td>
                <td><?php echo rupiah($it['price'] * $it['qty']); ?></td>
                <td><a class="btn danger" href="cart.php?remove=<?php echo $it['id']; ?>">Hapus</a></td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
          <div class="flex">
            <button class="btn secondary" name="update_qty" type="submit">Update Keranjang</button>
            <div class="right total">Total per hari: <?php echo rupiah($subtotal); ?></div>
          </div>
        </form>
        <div class="section">
          <h3>Lanjut Checkout</h3>
          <form method="post" action="checkout.php" enctype="multipart/form-data" class="form">
            <div class="flex" style="gap:12px">
              <div>
                <label>Mulai Sewa</label>
                <input class="input" type="date" name="start_date" required>
              </div>
              <div>
                <label>Selesai Sewa</label>
                <input class="input" type="date" name="end_date" required>
              </div>
            </div>
            <div>
              <label>Upload Bukti Transfer</label>
              <input class="input" type="file" name="payment_proof" accept="image/*" required>
            </div>
            <button class="btn" type="submit" name="checkout">Checkout</button>
          </form>
        </div>
      <?php endif; ?>
    </div>
  </div>
</body>
</html>