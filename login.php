<?php
require __DIR__ . '/config.php';
if (is_logged_in()) redirect('index.php');

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $pass = $_POST['password'] ?? '';
    if ($email && $pass) {
        $stmt = $mysqli->prepare("SELECT id, name, email, password_hash, role FROM users WHERE email=? LIMIT 1");
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $res = $stmt->get_result()->fetch_assoc();
        if ($res && $pass === $res['password_hash']) {
            $_SESSION['user'] = ['id'=>$res['id'],'name'=>$res['name'],'email'=>$res['email'],'role'=>$res['role']];
            $_SESSION['flash'] = 'Berhasil login.';
            redirect('index.php');
        } else {
            $error = 'Email atau password salah.';
        }
    } else {
        $error = 'Isi email dan password.';
    }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Login - HikeRent</title>
  <link rel="stylesheet" href="assets/style.css">
  <link rel="stylesheet" href="assets/auth.css">
</head>
<body>
  <div class="nav">
    <div class="container flex">
      <a class="brand" href="index.php">HikeRent</a>
      <div class="navlinks right">
        <a href="register.php" class="btn">Register</a>
      </div>
    </div>
  </div>
  <div class="auth">
    <div class="container">
      <div class="panel">
        <h2>Login</h2>
        <?php if ($error): ?><div class="alert"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>
        <form method="post" class="form">
          <input class="input" type="email" name="email" placeholder="Email" required>
          <input class="input" type="password" name="password" placeholder="Password" required>
          <button class="btn" type="submit">Masuk</button>
        </form>
      </div>
      <div class="auth-illustration"></div>
    </div>
  </div>
</body>
</html>