<?php
require __DIR__ . '/config.php';
ensure_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_SESSION['cart'])) {
    $_SESSION['flash'] = 'Keranjang kosong atau proses tidak valid.';
    redirect('cart.php');
}

$start = $_POST['start_date'] ?? '';
$end = $_POST['end_date'] ?? '';
if (!$start || !$end || $start > $end) {
    $_SESSION['flash'] = 'Tanggal sewa tidak valid.';
    redirect('cart.php');
}

// Upload bukti transfer
$proofName = null;
if (!empty($_FILES['payment_proof']['name'])) {
    $ext = strtolower(pathinfo($_FILES['payment_proof']['name'], PATHINFO_EXTENSION));
    $allowed = ['jpg','jpeg','png','webp','gif'];
    if (!in_array($ext, $allowed)) {
        $_SESSION['flash'] = 'Format bukti transfer tidak didukung.';
        redirect('cart.php');
    }
    $proofName = 'proof_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
    move_uploaded_file($_FILES['payment_proof']['tmp_name'], UPLOADS_PAYMENTS . '/' . $proofName);
} else {
    $_SESSION['flash'] = 'Harap unggah bukti transfer.';
    redirect('cart.php');
}

// Hitung total (berdasarkan jumlah hari)
$items = $_SESSION['cart'];
$days = (new DateTime($start))->diff(new DateTime($end))->days + 1;
if ($days <= 0) $days = 1;

$total_per_day = 0;
foreach ($items as $it) $total_per_day += $it['price'] * $it['qty'];
$total = $total_per_day * $days;

// Simpan order
$mysqli->begin_transaction();
try {
    $stmt = $mysqli->prepare("INSERT INTO orders (user_id, total_price, start_date, end_date, status, payment_proof) VALUES (?, ?, ?, ?, 'pending', ?)");
    $uid = $_SESSION['user']['id'];
    $stmt->bind_param('iisss', $uid, $total, $start, $end, $proofName);
    $stmt->execute();
    $order_id = $stmt->insert_id;

    // Simpan item + kurangi stok
    foreach ($items as $it) {
        // cek stok terbaru
        $q = $mysqli->prepare("SELECT stock, price_per_day FROM equipment WHERE id=?");
        $q->bind_param('i', $it['id']);
        $q->execute();
        $row = $q->get_result()->fetch_assoc();
        if (!$row || $row['stock'] < $it['qty']) {
            throw new Exception('Stok tidak mencukupi untuk ' . $it['name']);
        }
        $stmt2 = $mysqli->prepare("INSERT INTO order_items (order_id, equipment_id, quantity, price_per_day) VALUES (?, ?, ?, ?)");
        $stmt2->bind_param('iiii', $order_id, $it['id'], $it['qty'], $row['price_per_day']);
        $stmt2->execute();

        $newStock = $row['stock'] - $it['qty'];
        $u = $mysqli->prepare("UPDATE equipment SET stock=? WHERE id=?");
        $u->bind_param('ii', $newStock, $it['id']);
        $u->execute();
    }

    $mysqli->commit();
    $_SESSION['cart'] = [];
    $_SESSION['flash'] = 'Checkout berhasil. Pesanan menunggu approval admin.';
    redirect('index.php');
} catch (Exception $e) {
    $mysqli->rollback();
    $_SESSION['flash'] = 'Gagal checkout: ' . $e->getMessage();
    redirect('cart.php');
}