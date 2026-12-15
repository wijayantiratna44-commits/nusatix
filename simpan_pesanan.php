<?php
include 'koneksi.php';

if(isset($_POST['pesan'])) {
    $destinasi_id = $_POST['destinasi_id'];
    $nama = $_POST['nama_pemesan'];
    $email = $_POST['email'];
    $no_hp = $_POST['no_hp'];
    $jumlah = $_POST['jumlah'];

    // 1. Ambil data destinasi untuk cek harga & kuota
    $d = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM destinasi WHERE id='$destinasi_id'"));
    if($jumlah > $d['kuota']) {
        die("Jumlah melebihi kuota! <a href='pesan.php?id=$destinasi_id'>Kembali</a>");
    }
    $total = $d['harga'] * $jumlah;

    // 2. VALIDASI UPLOAD - WAJIB SESUAI SOAL
    $file = $_FILES['bukti_bayar'];

    if($file['error'] != 0) {
        die("Gagal upload file! <a href='pesan.php?id=$destinasi_id'>Kembali</a>");
    }

    // A. Cek Ekstensi - Hanya JPG, JPEG, PNG
    $allowed = ['jpg', 'jpeg', 'png'];
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

    if(!in_array($ext, $allowed)) {
        die("Format file harus JPG, JPEG, atau PNG! <a href='pesan.php?id=$destinasi_id'>Kembali</a>");
    }

    // B. Cek Ukuran - Maks 2 MB (2 * 1024 * 1024 = 2097152 byte)
    if($file['size'] > 2097152) {
        die("Ukuran file maksimal 2 MB! <a href='pesan.php?id=$destinasi_id'>Kembali</a>");
    }

    // C. Rename Unik - Biar tidak menimpa file lain
    // Contoh hasil: bukti_1715678900_65f2a1b.jpg
    $nama_baru = "bukti_" . time() . "_" . uniqid() . "." . $ext;
    $tujuan = "uploads/" . $nama_baru;

    if(!is_dir("uploads")) mkdir("uploads");
    move_uploaded_file($file['tmp_name'], $tujuan);

    // 3. Simpan ke database, status awal Menunggu Verifikasi
    $kode = "NTX-" . date("YmdHis");
    mysqli_query($koneksi, "INSERT INTO pesanan 
        (kode_pesanan, nama_pemesan, email, no_hp, destinasi_id, jumlah, total_bayar, bukti_bayar, status, tanggal_pesan)
        VALUES ('$kode','$nama','$email','$no_hp','$destinasi_id','$jumlah','$total','$tujuan','Menunggu Verifikasi', NOW())");

    echo "<h2>Pesanan Berhasil!</h2>";
    echo "Kode Pesanan: <b>$kode</b><br>";
    echo "Total Bayar: Rp " . number_format($total, 0, ',', '.') . "<br>";
    echo "Status: Menunggu Verifikasi<br><br>";
    echo "<a href='index.php'>Kembali ke Katalog</a>";
}
?>