<?php
require __DIR__ . '/config.php';

$eq = $mysqli->query("SELECT * FROM equipment ORDER BY id DESC");
$top = $mysqli->query("SELECT e.*, COALESCE(SUM(oi.quantity),0) as rented FROM equipment e LEFT JOIN order_items oi ON e.id=oi.equipment_id GROUP BY e.id ORDER BY rented DESC LIMIT 5");
$cart_count = 0;
foreach ($_SESSION['cart'] as $c) { $cart_count += (int)$c['qty']; }
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Peminjaman Alat Hiking</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
  <div class="nav">
    <div class="container flex">
      <a class="brand" href="index.php">BoolanRent</a>
      <div class="navlinks right">
        <a href="cart.php">Keranjang (<?php echo $cart_count; ?>)</a>
        <?php if(is_logged_in()): ?>
          <?php if(is_admin()): ?><a href="admin/">Admin</a><?php endif; ?>
          <?php if(!is_admin()): ?><a href="recommendations.php">Rekomendasi</a><?php endif; ?>
          <a class="btn secondary" href="logout.php">Logout</a>
        <?php else: ?>
          <a class="btn secondary" href="login.php">Login</a>
          <a class="btn" href="register.php">Register</a>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <div class="hero">
    <div class="container">
      <h1 class="title">Sewa Peralatan Mendaki</h1>
      <p class="subtitle">Tenda, carrier, sleeping bag, dan lainnya untuk perjalananmu.</p>
      <a class="btn" href="#catalog">Lihat Katalog</a>
    </div>
  </div>

  <div class="container">
    <?php echo flash_message(); ?>
  </div>

  <div class="section">
    <div class="container">
      <h2>Top Peminjaman</h2>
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

  <div class="section" id="catalog">
    <div class="container">
      <h2>Katalog</h2>
      <div class="grid">
        <?php while($e = $eq->fetch_assoc()): ?>
          <div class="card">
            <img src="<?php echo $e['image'] ? 'uploads/equipment/' . htmlspecialchars($e['image']) : ''; ?>">
            <div class="body">
              <div><strong><?php echo htmlspecialchars($e['name']); ?></strong></div>
              <div class="badge">Stok: <?php echo (int)$e['stock']; ?></div>
              <div><?php echo rupiah($e['price_per_day']); ?>/hari</div>
              <form method="post" action="cart.php">
                <input type="hidden" name="equipment_id" value="<?php echo $e['id']; ?>">
                <input class="input" type="number" name="qty" min="1" value="1">
                <button class="btn" type="submit" name="add_to_cart">Pinjam</button>
              </form>
            </div>
          </div>
        <?php endwhile; ?>
      </div>
    </div>
  </div>

  <div class="footer">
    <div class="container">© <?php echo date('Y'); ?> BoolanRent</div>
  </div>
</body>
</html>