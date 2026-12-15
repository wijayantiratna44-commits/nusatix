<?php
include 'koneksi.php';

$id = $_GET['id'];
$aksi = $_GET['aksi']; // lunas atau tolak

$p = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM pesanan WHERE id='$id'"));

// Cegah verifikasi 2x - hanya yang masih Menunggu yang bisa diubah
if($p['status'] != 'Menunggu Verifikasi') {
    die("Pesanan ini sudah diverifikasi! <a href='admin.php'>Kembali</a>");
}

if($aksi == 'lunas') {
    // 1. Ubah status jadi Lunas
    mysqli_query($koneksi, "UPDATE pesanan SET status='Lunas' WHERE id='$id'");
    // 2. Kuota otomatis berkurang sesuai jumlah yang dibeli
    mysqli_query($koneksi, "UPDATE destinasi SET kuota = kuota - $p[jumlah] WHERE id='$p[destinasi_id]'");
    echo "Pesanan LUNAS, kuota berkurang $p[jumlah] tiket.";
} elseif($aksi == 'tolak') {
    mysqli_query($koneksi, "UPDATE pesanan SET status='Ditolak' WHERE id='$id'");
    // Kalau ditolak, kuota TIDAK berkurang
    echo "Pesanan DITOLAK.";
}

echo "<br><a href='admin.php'>Kembali ke Admin</a>";
?>