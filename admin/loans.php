<?php
require __DIR__ . '/../config.php';
if (!is_admin()) redirect('../index.php');

if (isset($_GET['approve'])) {
    $id = (int)$_GET['approve'];
    $mysqli->query("UPDATE orders SET status='approved' WHERE id=".$id);
    $_SESSION['flash'] = 'Pesanan disetujui.';
    redirect('loans.php');
}
if (isset($_GET['reject'])) {
    $id = (int)$_GET['reject'];
    $mysqli->query("UPDATE orders SET status='rejected' WHERE id=".$id);
    $_SESSION['flash'] = 'Pesanan ditolak.';
    redirect('loans.php');
}

$q = $mysqli->query("SELECT o.*, u.name as user_name FROM orders o JOIN users u ON u.id=o.user_id ORDER BY o.id DESC");
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Peminjaman - Admin</title>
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
      <h2>Daftar Peminjaman</h2>
      <?php echo flash_message(); ?>
      <table class="table">
        <thead>
          <tr>
            <th>ID</th><th>User</th><th>Tanggal</th><th>Total</th><th>Status</th><th>Bukti</th><th>Item</th><th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php while($o = $q->fetch_assoc()): ?>
          <tr>
            <td>#<?php echo $o['id']; ?></td>
            <td><?php echo htmlspecialchars($o['user_name']); ?></td>
            <td><?php echo htmlspecialchars($o['start_date']); ?> - <?php echo htmlspecialchars($o['end_date']); ?></td>
            <td><?php echo rupiah($o['total_price']); ?></td>
            <td><?php echo htmlspecialchars($o['status']); ?></td>
            <td>
              <?php if ($o['payment_proof']): ?>
                <a class="btn secondary" target="_blank" href="../uploads/payments/<?php echo htmlspecialchars($o['payment_proof']); ?>">Lihat</a>
              <?php else: ?>-<?php endif; ?>
            </td>
            <td>
              <?php
                $it = $mysqli->query("SELECT oi.quantity, e.name FROM order_items oi JOIN equipment e ON e.id=oi.equipment_id WHERE oi.order_id=".$o['id']);
                while($i = $it->fetch_assoc()){
                  echo htmlspecialchars($i['name']).' x '.(int)$i['quantity'].'<br>';
                }
              ?>
            </td>
            <td class="flex">
              <?php if ($o['status']==='pending'): ?>
                <a class="btn" href="loans.php?approve=<?php echo $o['id']; ?>">Approve</a>
                <a class="btn danger" href="loans.php?reject=<?php echo $o['id']; ?>">Reject</a>
              <?php else: ?>-<?php endif; ?>
            </td>
          </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>
</body>
</html>
