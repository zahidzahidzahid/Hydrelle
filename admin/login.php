<?php

session_start();

if (isset($_SESSION['admin_logged_in'])) {
    header("location:dashboard.php");
    exit();
}

include '../koneksi.php';
$cek_admin = mysqli_fetch_array(mysqli_query($konek, "SELECT COUNT(*) as n FROM admin"));
$setup_needed = ($cek_admin['n'] == 0);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Login — Hydrelle</title>
  <link rel="stylesheet" href="../css/style.css">
  <style>
    body { display: flex; align-items: center; justify-content: center; min-height: 100vh; }
    .login-wrap { width: 100%; max-width: 420px; padding: 24px; }
    .login-logo {
      font-family: 'Cormorant Garamond', serif;
      font-size: 32px; font-weight: 400;
      text-align: center; margin-bottom: 8px;
    }
    .login-logo span { color: var(--gold); }
    .login-sub { text-align: center; font-size: 12px; color: var(--text-muted);
                 letter-spacing: 0.1em; text-transform: uppercase; margin-bottom: 36px; }
    .form-card { padding: 40px 36px; }
    .back-link { text-align: center; margin-top: 20px; }
    .back-link a { font-size: 12px; color: var(--text-muted); text-decoration: none; }
    .back-link a:hover { color: var(--gold); }
  </style>
</head>
<body>
<div class="login-wrap">
  <div class="login-logo">Hyd<span>re</span>lle</div>
  <p class="login-sub">Admin Panel</p>

  <div class="form-card">

    <?php if ($setup_needed): ?>
      <div class="alert alert-error" style="text-align:center;">
        ⚠ <strong>Setup belum dijalankan!</strong><br>
        <span style="font-size:12px;">Buka dulu: <a href="../setup.php" style="color:var(--gold);font-weight:bold;">setup.php</a> — lalu kembali ke sini untuk login.</span>
      </div>
    <?php endif; ?>
    <?php if (isset($_GET['pesan'])): ?>
      <?php if ($_GET['pesan'] == 'gagal'): ?>
        <div class="alert alert-error">Username atau password salah.</div>
      <?php elseif ($_GET['pesan'] == 'logout'): ?>
        <div class="alert alert-success">Anda telah berhasil logout.</div>
      <?php elseif ($_GET['pesan'] == 'belum_login'): ?>
        <div class="alert alert-error">Silakan login terlebih dahulu.</div>
      <?php endif; ?>
    <?php endif; ?>

    <form method="POST" action="cek_login.php">
      <div class="form-group">
        <label for="username">Username</label>
        <input type="text" id="username" name="username" placeholder="Masukkan username" required>
      </div>
      <div class="form-group">
        <label for="password">Password</label>
        <input type="password" id="password" name="password" placeholder="Masukkan password" required>
      </div>
      <button type="submit" class="btn-submit">Masuk ke Admin Panel</button>
    </form>
  </div>

  <div class="back-link">
    <a href="../index.php">← Kembali ke Website</a>
  </div>
</div>
</body>
</html>
