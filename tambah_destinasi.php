<?php include 'koneksi.php'; ?>
<?php
if(isset($_POST['simpan'])) {
    $nama = $_POST['nama_destinasi'];
    $harga = $_POST['harga'];
    $kuota = $_POST['kuota'];
    $deskripsi = $_POST['deskripsi'];

    $gambar = "";
    if($_FILES['gambar']['name'] != "") {
        $ext = strtolower(pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION));
        if(!in_array($ext, ['jpg','jpeg','png'])) die("Poster harus JPG/JPEG/PNG!");
        if($_FILES['gambar']['size'] > 2097152) die("Poster maks 2 MB!");

        $gambar = "images/poster_" . time() . "_" . uniqid() . "." . $ext;
        if(!is_dir("images")) mkdir("images");
        move_uploaded_file($_FILES['gambar']['tmp_name'], $gambar);
    }
    mysqli_query($koneksi, "INSERT INTO destinasi (nama_destinasi, harga, kuota, gambar, deskripsi) VALUES ('$nama','$harga','$kuota','$gambar','$deskripsi')");
    header("Location: index.php");
}
?>
<h2>Tambah Destinasi Baru</h2>
<form method="POST" enctype="multipart/form-data">
    Nama Destinasi: <input type="text" name="nama_destinasi" required><br><br>
    Harga: <input type="number" name="harga" required><br><br>
    Kuota: <input type="number" name="kuota" required><br><br>
    Deskripsi: <textarea name="deskripsi"></textarea><br><br>
    Poster/Gambar: <input type="file" name="gambar" accept=".jpg,.jpeg,.png"><br><br>
    <button name="simpan">Simpan</button>
</form>
<a href="admin.php">Kembali</a>