<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>NusaTix - Tiket Wisata</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="navbar">
    <div><b>🌴 NusaTix</b></div>
    <div><a href="admin.php">Halaman Admin →</a></div>
</div>

<div class="hero">
    <h1>Jelajahi Keindahan Nusantara</h1>
    <p>Pesan tiket wisata favoritmu, upload bukti bayar, langsung terverifikasi.</p>
</div>

<div class="container">
    <h2 style="margin-bottom:16px;">✨ Katalog Tiket</h2>
    <div class="grid">
    <?php
    $q = mysqli_query($koneksi, "SELECT * FROM destinasi ORDER BY id ASC");
    while($d = mysqli_fetch_assoc($q)) {
    ?>
        <div class="card">
            <?php if(!empty($d['gambar'])) { ?>
                <img src="<?= $d['gambar'] ?>">
            <?php } else { ?>
                <img src="https://via.placeholder.com/400x200?text=Belum+Ada+Poster">
            <?php } ?>
            <div class="card-body">
                <h3><?= $d['nama_destinasi'] ?></h3>
                <p><?= $d['deskripsi'] ?></p>
                <div class="price">Rp <?= number_format($d['harga'], 0, ',', '.') ?> <span style="font-size:12px; color:#64748b; font-weight:normal;">/ tiket</span></div>
                <span class="kuota">🎟️ Sisa <?= $d['kuota'] ?> tiket</span>
                <?php if($d['kuota'] > 0) { ?>
                    <a class="btn" href="pesan.php?id=<?= $d['id'] ?>">Pesan Sekarang</a>
                <?php } else { ?>
                    <div class="btn-disabled">HABIS</div>
                <?php } ?>
            </div>
        </div>
    <?php } ?>
    </div>
</div>

</body>
</html>