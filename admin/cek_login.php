<?php

session_start();
include '../koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("location:login.php");
    exit();
}

$username = trim($_POST['username']);
$password = trim($_POST['password']);

$stmt = $konek->prepare("SELECT * FROM admin WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $admin = $result->fetch_assoc();
    $stored = $admin['password'];
    $ok = false;

 
    if (password_verify($password, $stored)) {
   
        $ok = true;
    } elseif ($password === $stored) {

        $ok = true;
        $newHash = password_hash($password, PASSWORD_DEFAULT);
        $upd = $konek->prepare("UPDATE admin SET password = ? WHERE id = ?");
        $upd->bind_param("si", $newHash, $admin['id']);
        $upd->execute();
    }

    if ($ok) {
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_username']  = $username;
        header("location:dashboard.php");
        exit();
    }
}

header("location:login.php?pesan=gagal");
exit();
?>
