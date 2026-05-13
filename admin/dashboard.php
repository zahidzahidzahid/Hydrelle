<?php

session_start();


if (empty($_SESSION['admin_logged_in'])) {
    header("location:login.php?pesan=belum_login");
    exit();
}

include '../koneksi.php';


$query_pesanan = mysqli_query($konek,
    "SELECT p.*, pr.nama AS nama_produk, pr.harga_min, pr.harga_max
     FROM pesanan p
     JOIN produk pr ON p.id_produk = pr.id_produk
     ORDER BY p.tgl_pesan DESC"
);


$total_pesanan = mysqli_num_rows($query_pesanan);
$pending = mysqli_fetch_array(mysqli_query($konek, "SELECT COUNT(*) as n FROM pesanan WHERE status='pending'"));
$confirmed = mysqli_fetch_array(mysqli_query($konek, "SELECT COUNT(*) as n FROM pesanan WHERE status='confirmed'"));
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard Admin — Hydrelle</title>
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
    .admin-info a {
      color: var(--gold-light); text-decoration: none;
      margin-left: 16px; font-size: 12px;
    }
    .dashboard { padding: 40px 5%; }
    .page-title { font-family: 'Cormorant Garamond', serif; font-size: 36px;
                  font-weight: 300; margin-bottom: 8px; }
    .page-sub { font-size: 13px; color: var(--text-muted); margin-bottom: 36px; }
    .stats-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px; margin-bottom: 36px; }
    .stat-card { background: var(--white); border: 1px solid var(--border);
                 padding: 20px 24px; }
    .stat-label { font-size: 11px; letter-spacing: 0.1em; text-transform: uppercase;
                  color: var(--text-muted); margin-bottom: 8px; }
    .stat-value { font-family: 'Cormorant Garamond', serif; font-size: 40px;
                  font-weight: 300; color: var(--charcoal); line-height: 1; }
    .table-card { background: var(--white); border: 1px solid var(--border); overflow: auto; }
    .table-header { padding: 20px 24px; border-bottom: 1px solid var(--border);
                    display: flex; justify-content: space-between; align-items: center; }
    .table-header h3 { font-family: 'Cormorant Garamond', serif; font-size: 22px; font-weight: 400; }
    table { width: 100%; border-collapse: collapse; min-width: 750px; }
    th { background: var(--cream); padding: 12px 16px; text-align: left;
         font-size: 11px; letter-spacing: 0.08em; text-transform: uppercase;
         color: var(--charcoal-light); font-weight: 400; border-bottom: 1px solid var(--border); }
    td { padding: 14px 16px; border-bottom: 1px solid var(--border);
         font-size: 13px; vertical-align: top; }
    tr:last-child td { border-bottom: none; }
    tr:hover td { background: var(--cream); }
    .status-badge {
      font-size: 10px; letter-spacing: 0.08em; text-transform: uppercase;
      padding: 4px 10px; font-weight: 400;
    }
    .status-pending  { background: #FAEEDA; color: #854F0B; }
    .status-confirmed { background: #EAF3DE; color: #3B6D11; }
    .status-cancelled { background: #FCEBEB; color: #A32D2D; }
    .action-links a {
      font-size: 11px; color: var(--gold); text-decoration: none;
      margin-right: 10px; letter-spacing: 0.04em;
    }
    .action-links a.del { color: #A32D2D; }
    .action-links a:hover { text-decoration: underline; }
    .empty-state { text-align: center; padding: 60px 24px; color: var(--text-muted); }
    .alert { margin: 0 24px 0; }
    @media (max-width: 768px) { .stats-grid { grid-template-columns: 1fr; } }
  </style>
</head>
<body>


<nav class="admin-nav">
  <a href="../index.php" class="nav-logo">Hyd<span>re</span>lle</a>
  <div class="admin-info">
    Login sebagai <strong><?php echo htmlspecialchars($_SESSION['admin_username']); ?></strong>
    <a href="produk.php">Kelola Produk</a>
    <a href="logout.php">Logout</a>
    <a href="../index.php">Lihat Website</a>
  </div>
</nav>

<div class="dashboard">
  <h1 class="page-title">Dashboard</h1>
  <p class="page-sub">Manajemen pesanan Hydrelle</p>


  <?php if (isset($_GET['msg'])): ?>
    <?php if ($_GET['msg'] == 'hapus_ok'): ?>
      <div class="alert alert-success" style="margin-bottom:24px;">✓ Pesanan berhasil dihapus.</div>
    <?php elseif ($_GET['msg'] == 'update_ok'): ?>
      <div class="alert alert-success" style="margin-bottom:24px;">✓ Status pesanan berhasil diperbarui.</div>
    <?php endif; ?>
  <?php endif; ?>


  <div class="stats-grid">
    <div class="stat-card">
      <p class="stat-label">Total Pesanan</p>
      <p class="stat-value"><?php echo $total_pesanan; ?></p>
    </div>
    <div class="stat-card">
      <p class="stat-label">Menunggu Konfirmasi</p>
      <p class="stat-value"><?php echo $pending['n']; ?></p>
    </div>
    <div class="stat-card">
      <p class="stat-label">Terkonfirmasi</p>
      <p class="stat-value"><?php echo $confirmed['n']; ?></p>
    </div>
  </div>


  <div class="table-card">
    <div class="table-header">
      <h3>Daftar Pesanan</h3>
    </div>

    <?php if ($total_pesanan == 0): ?>
      <div class="empty-state">
        <p>Belum ada pesanan masuk.</p>
      </div>
    <?php else: ?>
    <table>
      <thead>
        <tr>
          <th>#</th>
          <th>Nama</th>
          <th>Kontak</th>
          <th>Produk</th>
          <th>Jml</th>
          <th>Status</th>
          <th>Tanggal</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php while ($row = mysqli_fetch_array($query_pesanan)): ?>
        <tr>
          <td><?php echo $row['id_pesanan']; ?></td>
          <td><?php echo htmlspecialchars($row['nama']); ?></td>
          <td>
            <?php echo htmlspecialchars($row['email']); ?><br>
            <span style="color:var(--text-muted);"><?php echo htmlspecialchars($row['telepon']); ?></span>
          </td>
          <td><?php echo htmlspecialchars($row['nama_produk']); ?></td>
          <td><?php echo $row['jumlah']; ?></td>
          <td>
            <span class="status-badge status-<?php echo $row['status']; ?>">
              <?php echo ucfirst($row['status']); ?>
            </span>
          </td>
          <td><?php echo date('d/m/Y H:i', strtotime($row['tgl_pesan'])); ?></td>
          <td class="action-links">
            <a href="edit_pesanan.php?id=<?php echo $row['id_pesanan']; ?>">Edit</a>
            <form method="POST" action="hapus_pesanan.php" style="display:inline;" onsubmit="return confirm('Yakin hapus pesanan ini?')">
              <input type="hidden" name="id" value="<?php echo $row['id_pesanan']; ?>">
              <button type="submit" class="del" style="background:none;border:none;cursor:pointer;font-size:11px;color:#A32D2D;letter-spacing:0.04em;padding:0;font-family:inherit;">Hapus</button>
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
