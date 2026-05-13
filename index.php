<?php
session_start();
include 'koneksi.php';

$is_admin = isset($_SESSION['admin_logged_in']);

$query_produk = mysqli_query($konek, "SELECT * FROM produk ORDER BY id_produk ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Hydrelle — Premium Hydration Skincare</title>
  <link rel="stylesheet" href="css/style.css">
  <?php if ($is_admin): ?>
  <style>
    #admin-bar {
      position: fixed; bottom: 0; left: 0; right: 0; z-index: 9999;
      background: #1a1a1a; color: #fff;
      display: flex; align-items: center; gap: 12px;
      padding: 0 24px; height: 52px;
      font-family: 'Inter', sans-serif; font-size: 12px;
      box-shadow: 0 -2px 16px rgba(0,0,0,0.3);
    }
    #admin-bar .ab-logo { color: #c9a96e; font-weight: 600; letter-spacing: 0.08em; margin-right: 8px; }
    #admin-bar .ab-sep  { color: #444; }
    #admin-bar a {
      color: #c9a96e; text-decoration: none; padding: 6px 12px;
      border: 1px solid #333; border-radius: 4px; font-size: 11px;
      letter-spacing: 0.06em; transition: all 0.2s;
    }
    #admin-bar a:hover { background: #c9a96e; color: #1a1a1a; border-color: #c9a96e; }
    #admin-bar a.ab-danger { color: #e57373; border-color: #4a2222; }
    #admin-bar a.ab-danger:hover { background: #e57373; color: #fff; border-color: #e57373; }
    #admin-bar .ab-spacer { flex: 1; }
    #admin-bar .ab-mode { font-size: 10px; color: #666; letter-spacing: 0.1em; }

    body { padding-bottom: 52px; } /* make room for toolbar */
    .admin-editing .product-card { position: relative; outline: 2px dashed transparent; transition: outline 0.2s; }
    .admin-editing .product-card:hover { outline: 2px dashed #c9a96e; }
    .product-edit-btn {
      display: none;
      position: absolute; top: 10px; right: 10px; z-index: 10;
      background: #1a1a1a; color: #c9a96e;
      border: 1px solid #c9a96e; border-radius: 4px;
      padding: 5px 10px; font-size: 11px; letter-spacing: 0.06em;
      text-decoration: none; cursor: pointer;
    }
    .admin-editing .product-card:hover .product-edit-btn { display: block; }
    .product-add-btn {
      display: block; margin: 32px auto 0; padding: 12px 28px;
      background: transparent; color: #c9a96e;
      border: 1.5px dashed #c9a96e; border-radius: 4px;
      font-size: 12px; letter-spacing: 0.08em; cursor: pointer;
      text-decoration: none; text-align: center; width: fit-content;
    }
    .product-add-btn:hover { background: rgba(201,169,110,0.08); }
  </style>
  <?php endif; ?>
</head>
<body <?php if ($is_admin) echo 'class="admin-editing"'; ?>>

<nav>
  <a href="index.php" class="nav-logo">Hyd<span>re</span>lle</a>
  <ul class="nav-links">
    <li><a href="#catalog">Produk</a></li>
    <li><a href="#values">Tentang</a></li>
    <li><a href="#order">Pesan</a></li>
    <?php if (isset($_SESSION['admin_logged_in'])): ?>
      <li><a href="admin/dashboard.php">Admin</a></li>
      <li><a href="logout.php">Logout</a></li>
    <?php else: ?>
      <li><a href="admin/login.php">Admin</a></li>
    <?php endif; ?>
  </ul>
</nav>

<section class="hero">
  <div class="hero-content">
    <p class="hero-eyebrow">Premium Hydration Skincare</p>
    <h1>Kulit<br><em>lembap</em><br>sepanjang hari.</h1>
    <p class="hero-sub">
      Hydrelle menghadirkan satu janji yang ditepati setiap hari — kelembapan optimal dari pagi hingga malam, untuk semua jenis kulit.
    </p>
    <a href="#catalog" class="btn-primary">Lihat Produk</a>
    <a href="#order" class="btn-outline">Pesan Sekarang</a>
  </div>
</section>

<section class="catalog" id="catalog">
  <div class="section-header fade-up">
    <p class="section-eyebrow">Koleksi Kami</p>
    <h2 class="section-title">Ritual <em>kelembapan</em><br>yang lengkap</h2>
    <p class="section-desc">Tiga produk yang dirancang untuk bekerja bersama — atau mandiri — dalam rutinitas perawatan kulit harian Anda.</p>
  </div>

  <div class="products-grid">
    <?php while ($produk = mysqli_fetch_array($query_produk)): ?>
    <div class="product-card fade-up">
      <div class="product-image">
        <?php if (!empty($produk['gambar'])): ?>
          <img src="images/<?php echo htmlspecialchars($produk['gambar']); ?>" alt="<?php echo htmlspecialchars($produk['nama']); ?>">
        <?php else: ?>
          <?php echo $produk['emoji']; ?>
        <?php endif; ?>
        <?php if ($produk['badge'] == 'anchor'): ?>
          <span class="product-badge anchor">Hero Product</span>
        <?php elseif ($produk['badge'] == 'premium'): ?>
          <span class="product-badge premium">Premium</span>
        <?php elseif ($produk['badge'] == 'funnel'): ?>
          <span class="product-badge">Best Starter</span>
        <?php endif; ?>
      </div>
      <?php if ($is_admin): ?>
        <a href="admin/edit_produk.php?id=<?php echo $produk['id_produk']; ?>" class="product-edit-btn">✎ Edit Produk</a>
      <?php endif; ?>
      <div class="product-info">
        <h3 class="product-name"><?php echo $produk['nama']; ?></h3>
        <p class="product-tagline"><?php echo $produk['tagline']; ?></p>
        <p class="product-desc"><?php echo $produk['deskripsi']; ?></p>
        <p class="product-price">
          Rp <?php echo number_format($produk['harga_min'], 0, ',', '.'); ?>
          <span>— Rp <?php echo number_format($produk['harga_max'], 0, ',', '.'); ?></span>
        </p>
        <a href="#order?produk=<?php echo $produk['id_produk']; ?>" class="btn-order">Pesan Produk Ini</a>
      </div>
    </div>
    <?php endwhile; ?>
  </div>
  <?php if ($is_admin): ?>
    <a href="admin/tambah_produk.php" class="product-add-btn">+ Tambah Produk Baru</a>
  <?php endif; ?>
</section>

<section class="values" id="values">
  <div class="section-header fade-up">
    <p class="section-eyebrow">Filosofi Kami</p>
    <h2 class="section-title" style="color: var(--cream);">Kenapa <em>Hydrelle?</em></h2>
  </div>
  <div class="values-grid">
    <div class="value-item fade-up">
      <span class="value-icon">💧</span>
      <h3 class="value-title">Deep Hydration</h3>
      <p class="value-desc">Formula kami menembus lapisan kulit terdalam untuk kelembapan yang bertahan, bukan sekadar di permukaan.</p>
    </div>
    <div class="value-item fade-up">
      <span class="value-icon">🌿</span>
      <h3 class="value-title">Clean Formula</h3>
      <p class="value-desc">Bebas dari bahan-bahan yang tidak perlu. Setiap bahan dipilih dengan tujuan yang jelas.</p>
    </div>
    <div class="value-item fade-up">
      <span class="value-icon">⚧</span>
      <h3 class="value-title">For Everyone</h3>
      <p class="value-desc">Dirancang untuk semua gender. Kulit yang sehat tidak mengenal batasan.</p>
    </div>
    <div class="value-item fade-up">
      <span class="value-icon">✦</span>
      <h3 class="value-title">Luxury Feel</h3>
      <p class="value-desc">Pengalaman premium dari tekstur, aroma, hingga kemasan — detail yang Anda rasakan setiap harinya.</p>
    </div>
  </div>
</section>

<section class="order-section" id="order">
  <div class="section-header fade-up">
    <p class="section-eyebrow">Pemesanan</p>
    <h2 class="section-title">Mulai <em>ritual</em> Anda</h2>
    <p class="section-desc">Isi form di bawah dan tim kami akan menghubungi Anda dalam 1x24 jam untuk konfirmasi pesanan.</p>
  </div>

  <div class="order-container">
    <div class="form-card fade-up">
      <h3 class="form-title">Form Pemesanan</h3>
      <p class="form-subtitle">Semua field bertanda * wajib diisi</p>

      <?php if (isset($_GET['status']) && $_GET['status'] == 'sukses'): ?>
        <div class="alert alert-success">
          ✓ Pesanan berhasil dikirim! Tim Hydrelle akan menghubungi Anda segera.
        </div>
      <?php elseif (isset($_GET['status']) && $_GET['status'] == 'gagal'): ?>
        <div class="alert alert-error">
          ✗ Terjadi kesalahan. Silakan coba lagi atau hubungi kami langsung.
        </div>
      <?php endif; ?>

      <form method="POST" action="proses_order.php">
        <div class="form-row">
          <div class="form-group">
            <label for="nama">Nama Lengkap *</label>
            <input type="text" id="nama" name="nama" placeholder="Nama Anda" required>
          </div>
          <div class="form-group">
            <label for="telepon">Nomor WhatsApp *</label>
            <input type="tel" id="telepon" name="telepon" placeholder="08xxxxxxxxxx" required>
          </div>
        </div>

        <div class="form-group">
          <label for="email">Alamat Email *</label>
          <input type="email" id="email" name="email" placeholder="email@anda.com" required>
        </div>

        <div class="form-row">
          <div class="form-group">
            <label for="id_produk">Pilih Produk *</label>
            <select id="id_produk" name="id_produk" required>
              <option value="">-- Pilih Produk --</option>
              <?php
              // Query ulang karena pointer sudah habis
              $query_select = mysqli_query($konek, "SELECT id_produk, nama, harga_min, harga_max FROM produk ORDER BY id_produk ASC");
              while ($p = mysqli_fetch_array($query_select)):
              ?>
              <option value="<?php echo $p['id_produk']; ?>">
                <?php echo $p['nama']; ?> (Rp <?php echo number_format($p['harga_min'],0,',','.'); ?>+)
              </option>
              <?php endwhile; ?>
            </select>
          </div>
          <div class="form-group">
            <label for="jumlah">Jumlah *</label>
            <input type="number" id="jumlah" name="jumlah" placeholder="1" value="1" min="1" required>
            <p class="form-note">Minimum order 1 pcs</p>
          </div>
        </div>

        <div class="form-group">
          <label for="catatan">Catatan Tambahan</label>
          <textarea id="catatan" name="catatan" placeholder="Varian, alamat pengiriman, atau pertanyaan lainnya..."></textarea>
        </div>

        <button type="submit" class="btn-submit">Kirim Pesanan →</button>
      </form>
    </div>
  </div>
</section>

<footer>
  <div class="footer-inner">
    <div class="footer-brand">
      <a href="index.php" class="nav-logo">Hyd<span>re</span>lle</a>
      <p>Premium hydration skincare untuk semua. Satu ritual, satu janji — kulit lembap sepanjang hari.</p>
    </div>
    <div class="footer-links">
      <h4>Produk</h4>
      <ul>
        <li><a href="#catalog">Body Lotion</a></li>
        <li><a href="#catalog">Body Oil</a></li>
        <li><a href="#catalog">Shower Soap</a></li>
        <li><a href="#catalog">Gift Set</a></li>
      </ul>
    </div>
    <div class="footer-links">
      <h4>Kontak</h4>
      <ul>
        <li><a href="#">WhatsApp: 08xx-xxxx-xxxx</a></li>
        <li><a href="#">Instagram: @hydrelle.id</a></li>
        <li><a href="#">Email: hello@hydrelle.id</a></li>
      </ul>
    </div>
  </div>
  <div class="footer-bottom">
    <span>© 2025 Hydrelle. All rights reserved.</span>
    <a href="admin/login.php" <?php if (!isset($_SESSION['admin_logged_in'])) echo 'style="display:none;"'; ?>>Admin Panel</a>
  </div>
</footer>

<?php if ($is_admin): ?>
<div id="admin-bar">
  <span class="ab-logo">HYDRELLE ADMIN</span>
  <span class="ab-sep">|</span>
  <a href="admin/produk.php">🗂 Kelola Produk</a>
  <a href="admin/tambah_produk.php">＋ Tambah Produk</a>
  <a href="admin/dashboard.php">📋 Pesanan Masuk</a>
  <span class="ab-spacer"></span>
  <span class="ab-mode">Mode Admin Aktif — hover produk untuk edit</span>
  <span class="ab-sep">|</span>
  <span style="color:#aaa;">Login sebagai <strong style="color:#fff;"><?php echo htmlspecialchars($_SESSION['admin_username']); ?></strong></span>
  <a href="admin/logout.php" class="ab-danger">Logout</a>
</div>
<?php endif; ?>

<script>

const observer = new IntersectionObserver((entries) => {
  entries.forEach((entry, i) => {
    if (entry.isIntersecting) {
      setTimeout(() => entry.target.classList.add('visible'), i * 80);
    }
  });
}, { threshold: 0.1 });

document.querySelectorAll('.fade-up').forEach(el => observer.observe(el));

const hash = window.location.hash;
if (hash.includes('produk=')) {
  const produkId = hash.split('produk=')[1];
  const select = document.getElementById('id_produk');
  if (select) select.value = produkId;
}
</script>

</body>
</html>
