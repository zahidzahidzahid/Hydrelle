<?php

session_start();
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("location:index.php");
    exit();
}

$nama      = trim($_POST['nama']);
$email     = trim($_POST['email']);
$telepon   = trim($_POST['telepon']);
$id_produk = (int) $_POST['id_produk'];
$jumlah    = (int) $_POST['jumlah'];
$catatan   = trim($_POST['catatan']);

if (empty($nama) || empty($email) || empty($telepon) || $id_produk == 0 || $jumlah < 1) {
    header("location:index.php?status=gagal");
    exit();
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header("location:index.php?status=gagal");
    exit();
}

$stmt = $konek->prepare(
    "INSERT INTO pesanan (nama, email, telepon, id_produk, jumlah, catatan, status, tgl_pesan)
     VALUES (?, ?, ?, ?, ?, ?, 'pending', NOW())"
);
$stmt->bind_param("sssiss", $nama, $email, $telepon, $id_produk, $jumlah, $catatan);

if ($stmt->execute()) {

    header("location:index.php?status=sukses");
} else {

    header("location:index.php?status=gagal");
}

exit();
?>
