<?php

session_start();
if (empty($_SESSION['admin_logged_in'])) {
    header("location:login.php?pesan=belum_login");
    exit();
}

include '../koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("location:produk.php");
    exit();
}

$id = (int) $_POST['id'];


$res = mysqli_query($konek, "SELECT gambar FROM produk WHERE id_produk = '$id'");
if ($row = mysqli_fetch_assoc($res)) {

    if (!empty($row['gambar']) && strpos($row['gambar'], 'produk_') === 0) {
        $path = '../images/' . $row['gambar'];
        if (file_exists($path)) unlink($path);
    }
}

$stmt = $konek->prepare("DELETE FROM produk WHERE id_produk = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    header("location:produk.php?msg=hapus_ok");
} else {
    header("location:produk.php?msg=hapus_gagal");
}
exit();
?>
