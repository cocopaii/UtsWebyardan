<?php
session_start();

// Jika sudah login, arahkan ke dashboard
if (isset($_SESSION['username'])) {
    header('Location: dashboard.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = isset($_POST['username']) ? trim($_POST['username']) : '';
    $pass = isset($_POST['password']) ? trim($_POST['password']) : '';

    // data login statis sesuai soal
    $valid_username = 'admin';
    $valid_password = '1234';

    if ($user === $valid_username && $pass === $valid_password) {
        // buat session dan redirect ke dashboard
        $_SESSION['username'] = $user;
        header('Location: dashboard.php');
        exit;
    } else {
        $error = 'Username atau password salah!';
    }
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>POLGAN MART - Login</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <style>
    body{font-family:Arial,Helvetica,sans-serif;background:#f5f6fb;display:flex;align-items:center;justify-content:center;height:100vh;margin:0}
    .card{background:#fff;padding:28px;border-radius:10px;box-shadow:0 6px 18px rgba(0,0,0,0.06);width:320px}
    h2{margin:0 0 12px;color:#2671e6;text-align:center}
    .input{width:100%;padding:10px;margin:8px 0;border:1px solid #ddd;border-radius:6px}
    .btn{width:100%;padding:10px;background:#1e63d6;color:#fff;border:0;border-radius:6px;cursor:pointer}
    .error{background:#ffd1d6;color:#a00000;padding:8px;border-radius:6px;margin-bottom:8px;text-align:center}
    .small{font-size:12px;color:#666;text-align:center;margin-top:8px}
  </style>
</head>
<body>
  <div class="card">
    <h2>POLGAN MART</h2>
    <?php if ($error): ?>
      <div class="error"><?=htmlspecialchars($error)?></div>
    <?php endif; ?>
    <form method="post" action="">
      <input class="input" type="text" name="username" placeholder="Username" required>
      <input class="input" type="password" name="password" placeholder="Password" required>
      <button class="btn" type="submit">Login</button>
    </form>
    <div class="small">Gunakan username: <b>admin</b> password: <b>1234</b></div>
  </div>
</body>
</html>