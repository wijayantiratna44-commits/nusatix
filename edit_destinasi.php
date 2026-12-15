<?php include 'koneksi.php'; ?>
<?php
$id = $_GET['id'];
$d = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM destinasi WHERE id='$id'"));
if(isset($_POST['update'])){
    $nama = $_POST['nama_destinasi'];
    $harga = $_POST['harga'];
    $kuota = $_POST['kuota'];
    $deskripsi = $_POST['deskripsi'];
    $gambar = $d['gambar'];
    if($_FILES['gambar']['name'] != ""){
        $ext = strtolower(pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION));
        $gambar = "images/poster_".time()."_".uniqid().".".$ext;
        if(!is_dir("images")) mkdir("images");
        move_uploaded_file($_FILES['gambar']['tmp_name'], $gambar);
    }
    mysqli_query($koneksi, "UPDATE destinasi SET nama_destinasi='$nama', harga='$harga', kuota='$kuota', deskripsi='$deskripsi', gambar='$gambar' WHERE id='$id'");
    header("Location: index.php");
}
?>
<h2>Edit Destinasi</h2>
<form method="POST" enctype="multipart/form-data">
    Nama: <input type="text" name="nama_destinasi" value="<?= $d['nama_destinasi'] ?>"><br><br>
    Harga: <input type="number" name="harga" value="<?= $d['harga'] ?>"><br><br>
    Kuota: <input type="number" name="kuota" value="<?= $d['kuota'] ?>"><br><br>
    Deskripsi: <textarea name="deskripsi"><?= $d['deskripsi'] ?></textarea><br><br>
    Poster Lama: <?php if($d['gambar']) echo "<img src='$d[gambar]' width='150'>"; else echo "Belum ada"; ?><br>
    Ganti Poster: <input type="file" name="gambar"><br><br>
    <button name="update">Update</button>
</form>