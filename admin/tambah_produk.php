<?php

session_start();
if (empty($_SESSION['admin_logged_in'])) {
    header("location:login.php?pesan=belum_login");
    exit();
}

include '../koneksi.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama      = trim($_POST['nama']);
    $tagline   = trim($_POST['tagline']);
    $deskripsi = trim($_POST['deskripsi']);
    $harga_min = (int) $_POST['harga_min'];
    $harga_max = (int) $_POST['harga_max'];
    $kategori  = trim($_POST['kategori']);
    $badge     = trim($_POST['badge']);
    $emoji     = trim($_POST['emoji']);
    $gambar    = '';

   
    if (empty($nama) || empty($tagline) || empty($deskripsi) || $harga_min < 1 || $harga_max < 1 || empty($kategori)) {
        $error = 'Semua field wajib diisi dengan benar.';
    } else {
        // Upload gambar jika ada
        if (!empty($_FILES['gambar']['name'])) {
            $allowed = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp'];
            $ftype   = $_FILES['gambar']['type'];
            $fsize   = $_FILES['gambar']['size'];

            if (!in_array($ftype, $allowed)) {
                $error = 'Format foto harus JPG, PNG, atau WEBP.';
            } elseif ($fsize > 3 * 1024 * 1024) {
                $error = 'Ukuran foto maksimal 3MB.';
            } else {
                $ext    = pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION);
                $gambar = 'produk_' . time() . '.' . $ext;
                $dest   = '../images/' . $gambar;

                if (!move_uploaded_file($_FILES['gambar']['tmp_name'], $dest)) {
                    $error = 'Gagal mengupload foto. Pastikan folder images/ bisa ditulis.';
                    $gambar = '';
                }
            }
        }

        if (empty($error)) {
            $stmt = $konek->prepare(
                "INSERT INTO produk (nama, tagline, deskripsi, harga_min, harga_max, kategori, badge, emoji, gambar)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)"
            );
            $badgeVal = empty($badge) ? null : $badge;
            $stmt->bind_param("sssiiisss", $nama, $tagline, $deskripsi, $harga_min, $harga_max, $kategori, $badgeVal, $emoji, $gambar);

            if ($stmt->execute()) {
                header("location:produk.php?msg=tambah_ok");
                exit();
            } else {
                $error = 'Gagal menyimpan produk ke database.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tambah Produk — Hydrelle Admin</title>
  <link rel="stylesheet" href="../css/style.css">
  <style>
    body { background: var(--cream-dark); padding: 40px 5%; }
    .admin-nav {
      background: var(--charcoal); padding: 0 5%;
      display: flex; align-items: center; justify-content: space-between;
      height: 60px; position: fixed; top: 0; left: 0; right: 0; z-index: 100;
    }
    .admin-nav .nav-logo { color: var(--cream); font-size: 20px; }
    .admin-nav .nav-logo span { color: var(--gold); }
    .admin-info { font-size: 12px; color: rgba(253,252,249,0.6); }
    .admin-info a { color: var(--gold-light); text-decoration: none; margin-left: 16px; font-size: 12px; }
    .wrap { max-width: 640px; margin: 80px auto 0; }
    .back-link { font-size: 12px; color: var(--text-muted); text-decoration: none; display: inline-block; margin-bottom: 20px; }
    .back-link:hover { color: var(--gold); }
    .image-preview { width: 100%; height: 200px; object-fit: cover; display: none; margin-top: 12px; }
    .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
    @media (max-width: 600px) { .form-row { grid-template-columns: 1fr; } }
  </style>
</head>
<body>

<nav class="admin-nav">
  <a href="../index.php" class="nav-logo">Hyd<span>re</span>lle</a>
  <div class="admin-info">
    <a href="produk.php">← Produk</a>
    <a href="dashboard.php">Pesanan</a>
    <a href="logout.php">Logout</a>
  </div>
</nav>

<div class="wrap">
  <a href="produk.php" class="back-link">← Kembali ke Daftar Produk</a>

  <div class="form-card">
    <h2 class="form-title">Tambah Produk Baru</h2>
    <p class="form-subtitle">Semua field bertanda * wajib diisi</p>

    <?php if (!empty($error)): ?>
      <div class="alert alert-error">✗ <?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">

      <div class="form-group">
        <label for="nama">Nama Produk *</label>
        <input type="text" id="nama" name="nama" placeholder="Hydrelle Body Lotion"
               value="<?php echo isset($_POST['nama']) ? htmlspecialchars($_POST['nama']) : ''; ?>" required>
      </div>

      <div class="form-group">
        <label for="tagline">Tagline *</label>
        <input type="text" id="tagline" name="tagline" placeholder="24-hour moisture, all day comfort"
               value="<?php echo isset($_POST['tagline']) ? htmlspecialchars($_POST['tagline']) : ''; ?>" required>
      </div>

      <div class="form-group">
        <label for="deskripsi">Deskripsi *</label>
        <textarea id="deskripsi" name="deskripsi" placeholder="Deskripsi lengkap produk..." required><?php echo isset($_POST['deskripsi']) ? htmlspecialchars($_POST['deskripsi']) : ''; ?></textarea>
      </div>

      <div class="form-row">
        <div class="form-group">
          <label for="harga_min">Harga Minimum (Rp) *</label>
          <input type="number" id="harga_min" name="harga_min" placeholder="180000" min="1"
                 value="<?php echo isset($_POST['harga_min']) ? (int)$_POST['harga_min'] : ''; ?>" required>
        </div>
        <div class="form-group">
          <label for="harga_max">Harga Maksimum (Rp) *</label>
          <input type="number" id="harga_max" name="harga_max" placeholder="250000" min="1"
                 value="<?php echo isset($_POST['harga_max']) ? (int)$_POST['harga_max'] : ''; ?>" required>
        </div>
      </div>

      <div class="form-row">
        <div class="form-group">
          <label for="kategori">Kategori *</label>
          <input type="text" id="kategori" name="kategori" placeholder="Lotion / Oil / Soap / Gift Set"
                 value="<?php echo isset($_POST['kategori']) ? htmlspecialchars($_POST['kategori']) : ''; ?>" required>
        </div>
        <div class="form-group">
          <label for="badge">Badge <span style="color:var(--text-muted);font-weight:300;">(opsional)</span></label>
          <select id="badge" name="badge">
            <option value="">— Tidak ada —</option>
            <option value="anchor" <?php echo (isset($_POST['badge']) && $_POST['badge']=='anchor') ? 'selected' : ''; ?>>Hero Product</option>
            <option value="premium" <?php echo (isset($_POST['badge']) && $_POST['badge']=='premium') ? 'selected' : ''; ?>>Premium</option>
            <option value="funnel" <?php echo (isset($_POST['badge']) && $_POST['badge']=='funnel') ? 'selected' : ''; ?>>Best Starter</option>
          </select>
        </div>
      </div>

      <div class="form-group">
        <label for="emoji">Emoji Fallback <span style="color:var(--text-muted);font-weight:300;">(tampil jika tidak ada foto)</span></label>
        <input type="text" id="emoji" name="emoji" placeholder="🧴"
               value="<?php echo isset($_POST['emoji']) ? htmlspecialchars($_POST['emoji']) : '🧴'; ?>">
      </div>

      <div class="form-group">
        <label for="gambar">Foto Produk <span style="color:var(--text-muted);font-weight:300;">(JPG/PNG/WEBP, maks 3MB)</span></label>
        <input type="file" id="gambar" name="gambar" accept="image/jpeg,image/png,image/webp"
               onchange="previewImage(this)">
        <img id="preview" class="image-preview" alt="Preview foto">
      </div>

      <button type="submit" class="btn-submit">Simpan Produk →</button>
    </form>
  </div>
</div>

<script>
function previewImage(input) {
  const preview = document.getElementById('preview');
  if (input.files && input.files[0]) {
    const reader = new FileReader();
    reader.onload = e => { preview.src = e.target.result; preview.style.display = 'block'; };
    reader.readAsDataURL(input.files[0]);
  }
}
</script>

</body>
</html>
