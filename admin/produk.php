<?php

session_start();
if (empty($_SESSION['admin_logged_in'])) {
    header("location:login.php?pesan=belum_login");
    exit();
}

include '../koneksi.php';

$query_produk = mysqli_query($konek, "SELECT * FROM produk ORDER BY id_produk ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Manajemen Produk — Hydrelle Admin</title>
  <link rel="stylesheet" href="../css/style.css">
  <style>
    body { background: var(--cream-dark); }
    .admin-nav {
      background: var(--charcoal); padding: 0 5%;
      display: flex; align-items: center; justify-content: space-between;
      height: 60px; position: sticky; top: 0; z-index: 100;
    }
    .admin-nav .nav-logo { color: var(--cream); font-size: 20px; }
    .admin-nav .nav-logo span { color: var(--gold); }
    .admin-info { font-size: 12px; color: rgba(253,252,249,0.6); }
    .admin-info a { color: var(--gold-light); text-decoration: none; margin-left: 16px; font-size: 12px; }
    .dashboard { padding: 40px 5%; }
    .page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 36px; }
    .page-title { font-family: 'Cormorant Garamond', serif; font-size: 36px; font-weight: 300; }
    .table-card { background: var(--white); border: 1px solid var(--border); overflow: auto; }
    .table-header { padding: 20px 24px; border-bottom: 1px solid var(--border);
                    display: flex; justify-content: space-between; align-items: center; }
    .table-header h3 { font-family: 'Cormorant Garamond', serif; font-size: 22px; font-weight: 400; }
    table { width: 100%; border-collapse: collapse; min-width: 700px; }
    th { background: var(--cream); padding: 12px 16px; text-align: left;
         font-size: 11px; letter-spacing: 0.08em; text-transform: uppercase;
         color: var(--charcoal-light); font-weight: 400; border-bottom: 1px solid var(--border); }
    td { padding: 14px 16px; border-bottom: 1px solid var(--border); font-size: 13px; vertical-align: middle; }
    tr:last-child td { border-bottom: none; }
    tr:hover td { background: var(--cream); }
    .product-thumb { width: 56px; height: 56px; object-fit: cover; display: block; }
    .product-thumb-placeholder { width: 56px; height: 56px; background: var(--cream-dark);
      display: flex; align-items: center; justify-content: center; font-size: 24px; }
    .action-links a { font-size: 11px; color: var(--gold); text-decoration: none; margin-right: 10px; letter-spacing: 0.04em; }
    .action-links a.del { color: #A32D2D; }
    .action-links a:hover { text-decoration: underline; }
    .empty-state { text-align: center; padding: 60px 24px; color: var(--text-muted); }
    .alert { margin-bottom: 24px; }
    @media (max-width: 768px) { .page-header { flex-direction: column; gap: 16px; align-items: flex-start; } }
  </style>
</head>
<body>

<nav class="admin-nav">
  <a href="../index.php" class="nav-logo">Hyd<span>re</span>lle</a>
  <div class="admin-info">
    Login sebagai <strong><?php echo htmlspecialchars($_SESSION['admin_username']); ?></strong>
    <a href="dashboard.php">Pesanan</a>
    <a href="logout.php">Logout</a>
    <a href="../index.php">Lihat Website</a>
  </div>
</nav>

<div class="dashboard">

  <?php if (isset($_GET['msg'])): ?>
    <?php if ($_GET['msg'] == 'tambah_ok'): ?>
      <div class="alert alert-success">✓ Produk berhasil ditambahkan.</div>
    <?php elseif ($_GET['msg'] == 'edit_ok'): ?>
      <div class="alert alert-success">✓ Produk berhasil diperbarui.</div>
    <?php elseif ($_GET['msg'] == 'hapus_ok'): ?>
      <div class="alert alert-success">✓ Produk berhasil dihapus.</div>
    <?php endif; ?>
  <?php endif; ?>

  <div class="page-header">
    <h1 class="page-title">Manajemen Produk</h1>
    <a href="tambah_produk.php" class="btn-primary" style="font-size:12px;">+ Tambah Produk</a>
  </div>

  <div class="table-card">
    <div class="table-header">
      <h3>Daftar Produk</h3>
    </div>

    <?php if (mysqli_num_rows($query_produk) == 0): ?>
      <div class="empty-state"><p>Belum ada produk. Tambahkan produk pertama Anda.</p></div>
    <?php else: ?>
    <table>
      <thead>
        <tr>
          <th>Foto</th>
          <th>Nama Produk</th>
          <th>Tagline</th>
          <th>Harga</th>
          <th>Badge</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php while ($p = mysqli_fetch_array($query_produk)): ?>
        <tr>
          <td>
            <?php if (!empty($p['gambar'])): ?>
              <img src="../images/<?php echo htmlspecialchars($p['gambar']); ?>" class="product-thumb" alt="">
            <?php else: ?>
              <div class="product-thumb-placeholder"><?php echo $p['emoji']; ?></div>
            <?php endif; ?>
          </td>
          <td><strong><?php echo htmlspecialchars($p['nama']); ?></strong></td>
          <td style="color:var(--text-muted);"><?php echo htmlspecialchars($p['tagline']); ?></td>
          <td>
            Rp <?php echo number_format($p['harga_min'],0,',','.'); ?><br>
            <span style="color:var(--text-muted);">— Rp <?php echo number_format($p['harga_max'],0,',','.'); ?></span>
          </td>
          <td><?php echo $p['badge'] ? htmlspecialchars($p['badge']) : '—'; ?></td>
          <td class="action-links">
            <a href="edit_produk.php?id=<?php echo $p['id_produk']; ?>">Edit</a>
            <form method="POST" action="hapus_produk.php" style="display:inline;"
                  onsubmit="return confirm('Yakin hapus produk ini? Semua pesanan terkait bisa terpengaruh.')">
              <input type="hidden" name="id" value="<?php echo $p['id_produk']; ?>">
              <button type="submit" class="del"
                style="background:none;border:none;cursor:pointer;font-size:11px;color:#A32D2D;
                       letter-spacing:0.04em;padding:0;font-family:inherit;">Hapus</button>
            </form>
          </td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
    <?php endif; ?>
  </div>
</div>

</body>
</html>
