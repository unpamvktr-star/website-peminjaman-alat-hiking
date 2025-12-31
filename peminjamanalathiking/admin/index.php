<?php
require __DIR__ . '/../config.php';
if (!is_admin()) redirect('../index.php');

$c_users = $mysqli->query("SELECT COUNT(*) FROM users")->fetch_row()[0] ?? 0;
$c_eq = $mysqli->query("SELECT COUNT(*) FROM equipment")->fetch_row()[0] ?? 0;
$c_orders = $mysqli->query("SELECT COUNT(*) FROM orders")->fetch_row()[0] ?? 0;
$c_pending = $mysqli->query("SELECT COUNT(*) FROM orders WHERE status='pending'")->fetch_row()[0] ?? 0;
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Admin - Dashboard</title>
  <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
  <div class="nav">
    <div class="container flex">
      <a class="brand" href="../index.php">HikeRent</a>
      <div class="navlinks right">
        <a href="equipment.php">Kelola Alat</a>
        <a href="loans.php">Peminjaman</a>
        <a href="rekap.php">Rekap/Statistik</a>
        <a class="btn secondary" href="../logout.php">Logout</a>
      </div>
    </div>
  </div>
  <div class="section">
    <div class="container">
      <h2>Dashboard Admin</h2>
      <div class="grid">
        <div class="card"><div class="body"><strong>Total User</strong><div><?php echo $c_users; ?></div></div></div>
        <div class="card"><div class="body"><strong>Total Alat</strong><div><?php echo $c_eq; ?></div></div></div>
        <div class="card"><div class="body"><strong>Total Pesanan</strong><div><?php echo $c_orders; ?></div></div></div>
        <div class="card"><div class="body"><strong>Pending Approval</strong><div><?php echo $c_pending; ?></div></div></div>
      </div>
    </div>
  </div>
</body>
</html>
