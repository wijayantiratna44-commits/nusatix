<?php
$koneksi = mysqli_connect("localhost", "root", "", "db_nusatix");
if (!$koneksi) {
    die("Koneksi Gagal: " . mysqli_connect_error());
}
?>