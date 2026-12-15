<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin - NusaTix</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="navbar">
    <div><b>🌴 NusaTix - Admin</b></div>
    <div><a href="index.php">← Lihat Katalog</a></div>
</div>

<div class="container">

<h2 style="margin-bottom:12px;">📋 Daftar Pesanan</h2>
<p style="margin-bottom:16px;"><a href="tambah_destinasi.php" style="background:#0f766e; color:white; padding:10px 16px; border-radius:10px; text-decoration:none; font-weight:bold;">+ Tambah Destinasi</a></p>

<table>
<tr>
    <th>Kode</th>
    <th>Pemesan</th>
    <th>Destinasi</th>
    <th>Jumlah</th>
    <th>Total</th>
    <th>Bukti Bayar</th>
    <th>Status</th>
    <th>Aksi Verifikasi</th>
</tr>

<?php
$q = mysqli_query($koneksi, "SELECT p.*, d.nama_destinasi FROM pesanan p JOIN destinasi d ON p.destinasi_id = d.id ORDER BY p.tanggal_pesan DESC");
while($p = mysqli_fetch_assoc($q)) {
?>
<tr>
    <td><b><?= $p['kode_pesanan'] ?></b><br><small><?= $p['tanggal_pesan'] ?></small></td>
    <td><?= $p['nama_pemesan'] ?><br><?= $p['email'] ?><br><?= $p['no_hp'] ?></td>
    <td><?= $p['nama_destinasi'] ?></td>
    <td><?= $p['jumlah'] ?></td>
    <td>Rp <?= number_format($p['total_bayar'], 0, ',', '.') ?></td>
    <td>
        <a href="<?= $p['bukti_bayar'] ?>" target="_blank">
            <img src="<?= $p['bukti_bayar'] ?>" width="100" style="border-radius:8px;"><br>Lihat Bukti
        </a>
    </td>
    <td><b><?= $p['status'] ?></b></td>
    <td>
        <?php if($p['status'] == 'Menunggu Verifikasi') { ?>
            <a href="verifikasi.php?id=<?= $p['id'] ?>&aksi=lunas" onclick="return confirm('Ubah jadi LUNAS? Kuota akan berkurang.')">✅ Lunas</a><br>
            <a href="verifikasi.php?id=<?= $p['id'] ?>&aksi=tolak" onclick="return confirm('Ubah jadi DITOLAK?')">❌ Tolak</a>
        <?php } else { echo "-"; } ?>
    </td>
</tr>
<?php } ?>
</table>

<br><br>
<h2 style="margin-bottom:12px;">🎟️ Stok Kuota Destinasi</h2>
<table>
<tr><th>Destinasi</th><th>Harga</th><th>Kuota Tersisa</th><th>Aksi</th></tr>
<?php
$q2 = mysqli_query($koneksi, "SELECT * FROM destinasi ORDER BY id ASC");
while($d = mysqli_fetch_assoc($q2)) {
?>
<tr>
    <td><?= $d['nama_destinasi'] ?></td>
    <td>Rp <?= number_format($d['harga'], 0, ',', '.') ?></td>
    <td><?= $d['kuota'] ?></td>
    <td><a href="edit_destinasi.php?id=<?= $d['id'] ?>">Edit / Tambah Gambar</a></td>
</tr>
<?php } ?>
</table>

</div>

</body>
</html>