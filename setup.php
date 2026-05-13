<?php

include 'koneksi.php';

$username = 'admin1234';
$password = 'admin1234';
$hash     = password_hash($password, PASSWORD_DEFAULT);

mysqli_query($konek, "DELETE FROM admin WHERE username = 'admin1234'");

$stmt = $konek->prepare("INSERT INTO admin (username, password) VALUES (?, ?)");
$stmt->bind_param("ss", $username, $hash);

if ($stmt->execute()) {
    echo "
    <div style='font-family:sans-serif;max-width:480px;margin:60px auto;padding:32px;
                border:1px solid #ccc;border-radius:8px;'>
        <h2 style='color:green;margin-top:0;'>✓ Setup berhasil!</h2>
        <p><strong>Username:</strong> admin1234<br>
           <strong>Password:</strong> admin1234</p>
        <p style='color:red;font-weight:bold;'>⚠ Sekarang hapus file setup.php dari folder htdocs/hydrelle2/</p>
        <a href='admin/login.php' style='display:inline-block;margin-top:12px;padding:10px 20px;
           background:#1a1a1a;color:#c9a96e;text-decoration:none;border-radius:4px;'>
           → Ke Halaman Login Admin
        </a>
    </div>";
} else {
    echo "
    <div style='font-family:sans-serif;max-width:480px;margin:60px auto;padding:32px;
                border:1px solid #ccc;border-radius:8px;'>
        <h2 style='color:red;margin-top:0;'>✗ Setup gagal</h2>
        <p>Error: " . htmlspecialchars($stmt->error) . "</p>
        <p>Pastikan database sudah diimport dan tabel <code>admin</code> sudah ada.</p>
    </div>";
}
?>
