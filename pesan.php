<?php include 'koneksi.php'; ?>
<?php
$id = $_GET['id'];
$d = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM destinasi WHERE id='$id'"));
if(!$d) die("Destinasi tidak ditemukan!");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Pesan - <?= $d['nama_destinasi'] ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="navbar">
    <div><b>🌴 NusaTix</b></div>
    <div><a href="index.php">← Katalog</a></div>
</div>

<div class="container">
<div class="form-box">
    <h2>Form Pemesanan</h2>
    <p style="margin: 8px 0 18px; color:#64748b;">
        <?= $d['nama_destinasi'] ?> - <b>Rp <?= number_format($d['harga'], 0, ',', '.') ?> / tiket</b><br>
        Kuota Tersisa: <?= $d['kuota'] ?>
    </p>

    <form method="POST" action="simpan_pesanan.php" enctype="multipart/form-data">
        <input type="hidden" name="destinasi_id" value="<?= $d['id'] ?>">

        Nama Lengkap:
        <input type="text" name="nama_pemesan" required>

        Email:
        <input type="email" name="email" required>

        No HP:
        <input type="text" name="no_hp" required>

        Jumlah Tiket:
        <input type="number" name="jumlah" min="1" max="<?= $d['kuota'] ?>" value="1" required>

        Bukti Transfer (JPG/JPEG/PNG, Maks 2 MB):
        <input type="file" name="bukti_bayar" accept=".jpg,.jpeg,.png" required>

        <button type="submit" name="pesan">Pesan & Upload Bukti</button>
    </form>
    <br>
    <a href="index.php">← Kembali ke Katalog</a>
</div>
</div>

</body>
</html>