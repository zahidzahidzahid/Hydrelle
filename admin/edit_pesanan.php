<?php
// admin/edit_pesanan.php - Edit Status Pesanan
// Modul 5: UPDATE record ke MySQL

session_start();
if (empty($_SESSION['admin_logged_in'])) {
    header("location:login.php?pesan=belum_login");
    exit();
}

include '../koneksi.php';

$id = (int) $_GET['id'];


$query = mysqli_query($konek,
    "SELECT p.*, pr.nama AS nama_produk
     FROM pesanan p
     JOIN produk pr ON p.id_produk = pr.id_produk
     WHERE p.id_pesanan = '$id'"
);

if (mysqli_num_rows($query) == 0) {
    header("location:dashboard.php");
    exit();
}

$data = mysqli_fetch_array($query);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $status_baru = mysqli_real_escape_string($konek, $_POST['status']);
    $catatan_baru = mysqli_real_escape_string($konek, trim($_POST['catatan']));

    $update = mysqli_query($konek,
        "UPDATE pesanan SET status='$status_baru', catatan='$catatan_baru'
         WHERE id_pesanan='$id'"
    );

    if ($update) {
        header("location:dashboard.php?msg=update_ok");
    } else {
        header("location:dashboard.php?msg=update_gagal");
    }
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Pesanan — Hydrelle Admin</title>
  <link rel="stylesheet" href="../css/style.css">
  <style>
    body { background: var(--cream-dark); display: flex; align-items: center; justify-content: center; min-height: 100vh; padding: 40px 24px; }
    .edit-wrap { width: 100%; max-width: 520px; }
    .back-link { font-size: 12px; color: var(--text-muted); text-decoration: none; display: inline-block; margin-bottom: 20px; }
    .back-link:hover { color: var(--gold); }
    .detail-row { display: flex; justify-content: space-between; padding: 10px 0; border-bottom: 1px solid var(--border); font-size: 13px; }
    .detail-row:last-child { border-bottom: none; }
    .detail-key { color: var(--text-muted); }
    .detail-section { margin-bottom: 28px; }
  </style>
</head>
<body>
<div class="edit-wrap">
  <a href="dashboard.php" class="back-link">← Kembali ke Dashboard</a>

  <div class="form-card">
    <h2 class="form-title">Edit Pesanan #<?php echo $id; ?></h2>
    <p class="form-subtitle">Perbarui status atau catatan pesanan</p>

  
    <div class="detail-section">
      <div class="detail-row">
        <span class="detail-key">Nama</span>
        <span><?php echo htmlspecialchars($data['nama']); ?></span>
      </div>
      <div class="detail-row">
        <span class="detail-key">Email</span>
        <span><?php echo htmlspecialchars($data['email']); ?></span>
      </div>
      <div class="detail-row">
        <span class="detail-key">Telepon</span>
        <span><?php echo htmlspecialchars($data['telepon']); ?></span>
      </div>
      <div class="detail-row">
        <span class="detail-key">Produk</span>
        <span><?php echo htmlspecialchars($data['nama_produk']); ?></span>
      </div>
      <div class="detail-row">
        <span class="detail-key">Jumlah</span>
        <span><?php echo $data['jumlah']; ?> pcs</span>
      </div>
    </div>


    <form method="POST">
      <div class="form-group">
        <label for="status">Status Pesanan</label>
        <select id="status" name="status" required>
          <option value="pending"   <?php if($data['status']=='pending')   echo 'selected'; ?>>Pending</option>
          <option value="confirmed" <?php if($data['status']=='confirmed') echo 'selected'; ?>>Confirmed</option>
          <option value="cancelled" <?php if($data['status']=='cancelled') echo 'selected'; ?>>Cancelled</option>
        </select>
      </div>
      <div class="form-group">
        <label for="catatan">Catatan</label>
        <textarea id="catatan" name="catatan"><?php echo htmlspecialchars($data['catatan']); ?></textarea>
      </div>
      <button type="submit" class="btn-submit">Simpan Perubahan</button>
    </form>
  </div>
</div>
</body>
</html>
