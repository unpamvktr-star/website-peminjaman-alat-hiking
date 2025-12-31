<?php
require __DIR__ . '/../config.php';
if (!is_admin()) redirect('../index.php');

// Filters
$start = $_GET['start'] ?? '';
$end = $_GET['end'] ?? '';
$status = $_GET['status'] ?? '';

$where = [];
$params = [];
$types = '';
if ($start) { $where[] = 'o.start_date >= ?'; $params[] = $start; $types .= 's'; }
if ($end)   { $where[] = 'o.end_date <= ?';   $params[] = $end;   $types .= 's'; }
if ($status && in_array($status, ['pending','approved','rejected'])) { $where[] = 'o.status = ?'; $params[] = $status; $types .= 's'; }
$wsql = $where ? ('WHERE ' . implode(' AND ', $where)) : '';

// Summary numbers
$total_orders = 0; $total_amount = 0;
$sqlSum = "SELECT COUNT(*), COALESCE(SUM(total_price),0) FROM orders o $wsql";
$stmt = $mysqli->prepare($sqlSum);
if ($params) $stmt->bind_param($types, ...$params);
$stmt->execute();
list($total_orders, $total_amount) = $stmt->get_result()->fetch_row();

// Orders list
$sqlList = "SELECT o.*, u.name as user_name FROM orders o JOIN users u ON u.id=o.user_id $wsql ORDER BY o.id DESC";
$stmtL = $mysqli->prepare($sqlList);
if ($params) $stmtL->bind_param($types, ...$params);
$stmtL->execute();
$orders = $stmtL->get_result();

// Top equipment
$sqlTop = "SELECT e.id, e.name, COALESCE(SUM(oi.quantity),0) as qty
           FROM order_items oi
           JOIN orders o ON o.id=oi.order_id
           JOIN equipment e ON e.id=oi.equipment_id
           $wsql
           GROUP BY e.id
           ORDER BY qty DESC
           LIMIT 10";
$stmtT = $mysqli->prepare($sqlTop);
if ($params) $stmtT->bind_param($types, ...$params);
$stmtT->execute();
$top = $stmtT->get_result();

// Export CSV
if (isset($_GET['export']) && $_GET['export'] === '1') {
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="rekap_peminjaman.csv"');
    $out = fopen('php://output', 'w');
    fputcsv($out, ['OrderID','User','Start','End','Total','Status']);
    // re-run list for export
    $stmtE = $mysqli->prepare($sqlList);
    if ($params) $stmtE->bind_param($types, ...$params);
    $stmtE->execute();
    $resE = $stmtE->get_result();
    while($o = $resE->fetch_assoc()){
        fputcsv($out, [$o['id'],$o['user_name'],$o['start_date'],$o['end_date'],$o['total_price'],$o['status']]);
    }
    fclose($out);
    exit;
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Rekap & Statistik - Admin</title>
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
      <h2>Rekap Peminjaman</h2>
      <form method="get" class="form" style="margin-bottom:16px">
        <div class="flex" style="gap:12px; flex-wrap:wrap">
          <div>
            <label>Dari</label>
            <input class="input" type="date" name="start" value="<?php echo htmlspecialchars($start); ?>">
          </div>
          <div>
            <label>Sampai</label>
            <input class="input" type="date" name="end" value="<?php echo htmlspecialchars($end); ?>">
          </div>
          <div>
            <label>Status</label>
            <select class="input" name="status">
              <option value="">Semua</option>
              <option value="pending" <?php echo $status==='pending'?'selected':''; ?>>Pending</option>
              <option value="approved" <?php echo $status==='approved'?'selected':''; ?>>Approved</option>
              <option value="rejected" <?php echo $status==='rejected'?'selected':''; ?>>Rejected</option>
            </select>
          </div>
        </div>
        <div class="flex" style="gap:12px; margin-top:8px">
          <button class="btn" type="submit">Terapkan</button>
          <a class="btn secondary" href="rekap.php?<?php echo http_build_query(array_filter(['start'=>$start,'end'=>$end,'status'=>$status])); ?>&export=1">Export CSV</a>
        </div>
      </form>

      <div class="grid">
        <div class="card"><div class="body"><strong>Total Pesanan</strong><div><?php echo (int)$total_orders; ?></div></div></div>
        <div class="card"><div class="body"><strong>Total Nilai</strong><div><?php echo rupiah($total_amount); ?></div></div></div>
      </div>

      <div class="section">
        <h3>Daftar Pesanan</h3>
        <table class="table">
          <thead>
            <tr><th>ID</th><th>User</th><th>Tanggal</th><th>Total</th><th>Status</th><th>Item</th></tr>
          </thead>
          <tbody>
            <?php while($o = $orders->fetch_assoc()): ?>
            <tr>
              <td>#<?php echo $o['id']; ?></td>
              <td><?php echo htmlspecialchars($o['user_name']); ?></td>
              <td><?php echo htmlspecialchars($o['start_date']); ?> - <?php echo htmlspecialchars($o['end_date']); ?></td>
              <td><?php echo rupiah($o['total_price']); ?></td>
              <td><?php echo htmlspecialchars($o['status']); ?></td>
              <td>
                <?php
                  $it = $mysqli->prepare("SELECT e.name, oi.quantity FROM order_items oi JOIN equipment e ON e.id=oi.equipment_id WHERE oi.order_id=?");
                  $it->bind_param('i', $o['id']);
                  $it->execute();
                  $rit = $it->get_result();
                  while($i = $rit->fetch_assoc()){
                    echo htmlspecialchars($i['name']).' x '.(int)$i['quantity'].'<br>';
                  }
                ?>
              </td>
            </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>

      <div class="section">
        <h3>Alat Paling Sering Dipinjam</h3>
        <table class="table">
          <thead><tr><th>Alat</th><th>Total Dipinjam</th></tr></thead>
          <tbody>
            <?php while($t = $top->fetch_assoc()): ?>
            <tr>
              <td><?php echo htmlspecialchars($t['name']); ?></td>
              <td><?php echo (int)$t['qty']; ?></td>
            </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>

    </div>
  </div>
</body>
</html>
