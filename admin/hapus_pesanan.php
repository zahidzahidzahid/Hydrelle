<?php

session_start();
if (empty($_SESSION['admin_logged_in'])) {
    header("location:login.php?pesan=belum_login");
    exit();
}

include '../koneksi.php';


if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("location:dashboard.php");
    exit();
}

$id = (int) $_POST['id'];

$stmt = $konek->prepare("DELETE FROM pesanan WHERE id_pesanan = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    header("location:dashboard.php?msg=hapus_ok");
} else {
    header("location:dashboard.php?msg=hapus_gagal");
}

exit();
?>
