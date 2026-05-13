<?php

$db_host = "localhost";
$db_user = "root";
$db_pass = "";
$db_name = "hydrelle_db";

$konek = new mysqli($db_host, $db_user, $db_pass, $db_name);

if ($konek->connect_error) {
    die("Koneksi gagal: " . $konek->connect_error);
}

$konek->set_charset("utf8");
?>
