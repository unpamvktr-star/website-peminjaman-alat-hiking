<?php
require __DIR__ . '/config.php';
if (is_logged_in()) redirect('index.php');

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $pass = $_POST['password'] ?? '';
    if ($name && $email && $pass) {
        $stmt = $mysqli->prepare("INSERT INTO users (name, email, password_hash, role) VALUES (?, ?, ?, 'user')");
        $stmt->bind_param('sss', $name, $email, $pass);
        if ($stmt->execute()) {
            $_SESSION['flash'] = 'Registrasi berhasil. Silakan login.';
            redirect('login.php');
        } else {
            $error = 'Email sudah terdaftar atau data tidak valid.';
        }
    } else {
        $error = 'Lengkapi semua field.';
    }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Register - HikeRent</title>
  <link rel="stylesheet" href="assets/style.css">
  <link rel="stylesheet" href="assets/auth.css">
</head>
<body>
  <div class="nav">
    <div class="container flex">
      <a class="brand" href="index.php">HikeRent</a>
      <div class="navlinks right">
        <a href="login.php" class="btn">Login</a>
      </div>
    </div>
  </div>
  <div class="auth">
    <div class="container">
      <div class="panel">
        <h2>Registrasi</h2>
        <?php if ($error): ?><div class="alert"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>
        <form method="post" class="form">
          <input class="input" type="text" name="name" placeholder="Nama" required>
          <input class="input" type="email" name="email" placeholder="Email" required>
          <input class="input" type="password" name="password" placeholder="Password" required>
          <button class="btn" type="submit">Daftar</button>
        </form>
      </div>
      <div class="auth-illustration"></div>
    </div>
  </div>
</body>
</html>