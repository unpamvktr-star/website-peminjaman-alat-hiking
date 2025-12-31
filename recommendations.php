<?php
require __DIR__ . '/config.php';
ensure_login();

$uid = $_SESSION['user']['id'];

// Top popular overall
$top = $mysqli->query("SELECT e.*, COALESCE(SUM(oi.quantity),0) as rented FROM equipment e LEFT JOIN order_items oi ON e.id=oi.equipment_id GROUP BY e.id ORDER BY rented DESC LIMIT 12");

// User history based suggestions
$stmt = $mysqli->prepare("SELECT e.*, COALESCE(SUM(oi.quantity),0) as qty
                          FROM orders o
                          JOIN order_items oi ON oi.order_id=o.id
                          JOIN equipment e ON e.id=oi.equipment_id
                          WHERE o.user_id=?
                          GROUP BY e.id
                          ORDER BY qty DESC
                          LIMIT 8");
$stmt->bind_param('i', $uid);
$stmt->execute();
$userFav = $stmt->get_result();
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Rekomendasi - HikeRent</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
  <div class="nav">
    <div class="container flex">
      <a class="brand" href="index.php">HikeRent</a>
      <div class="navlinks right">
        <a href="cart.php">Keranjang (<?php echo array_sum(array_map(fn($c)=>$c['qty'], $_SESSION['cart'])); ?>)</a>
        <?php if(is_admin()): ?><a href="admin/">Admin</a><?php endif; ?>
        <a class="btn secondary" href="logout.php">Logout</a>
      </div>
    </div>
  </div>
  <div class="section">
    <div class="container">
      <h2>Rekomendasi Untuk Anda</h2>

      <h3>Berdasarkan Riwayat Anda</h3>
      <div class="grid">
        <?php if ($userFav->num_rows === 0): ?>
          <p>Belum ada riwayat. Berikut rekomendasi populer.</p>
        <?php else: ?>
          <?php while($e = $userFav->fetch_assoc()): ?>
          <div class="card">
            <img src="<?php echo $e['image'] ? 'uploads/equipment/' . htmlspecialchars($e['image']) : ''; ?>">
            <div class="body">
              <div><strong><?php echo htmlspecialchars($e['name']); ?></strong></div>
              <div><?php echo rupiah($e['price_per_day']); ?>/hari</div>
              <form method="post" action="cart.php">
                <input type="hidden" name="equipment_id" value="<?php echo $e['id']; ?>">
                <input class="input" type="number" name="qty" min="1" value="1">
                <button class="btn" type="submit" name="add_to_cart">Pinjam</button>
              </form>
            </div>
          </div>
          <?php endwhile; ?>
        <?php endif; ?>
      </div>

      <div class="section">
        <h3>Paling Populer</h3>
        <div class="grid">
          <?php while($t = $top->fetch_assoc()): ?>
          <div class="card">
            <img src="<?php echo $t['image'] ? 'uploads/equipment/' . htmlspecialchars($t['image']) : ''; ?>">
            <div class="body">
              <div class="badge"><?php echo (int)$t['rented']; ?> dipinjam</div>
              <div><strong><?php echo htmlspecialchars($t['name']); ?></strong></div>
              <div><?php echo rupiah($t['price_per_day']); ?>/hari</div>
              <form method="post" action="cart.php">
                <input type="hidden" name="equipment_id" value="<?php echo $t['id']; ?>">
                <input class="input" type="number" name="qty" min="1" value="1">
                <button class="btn" type="submit" name="add_to_cart">Pinjam</button>
              </form>
            </div>
          </div>
          <?php endwhile; ?>
        </div>
      </div>

    </div>
  </div>
</body>
</html>
