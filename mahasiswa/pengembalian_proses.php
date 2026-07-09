<?php

session_start();
require '../koneksi.php';

// ==========================
// Cek Login
// ==========================

if (!isset($_SESSION['login']) || $_SESSION['role'] != "mahasiswa") {

    header("Location: ../index.php");
    exit;

}

// ==========================
// Ambil Data Form
// ==========================

$kode = mysqli_real_escape_string($koneksi,$_POST['kode_peminjaman']);

$catatan = mysqli_real_escape_string(
    $koneksi,
    $_POST['catatan_pengembalian']
);

// ==========================
// Upload Foto
// ==========================

$namaFile = $_FILES['foto_pengembalian']['name'];
$tmpFile  = $_FILES['foto_pengembalian']['tmp_name'];
$error    = $_FILES['foto_pengembalian']['error'];

if($error != 0){

    echo "<script>

    alert('Silakan upload foto terlebih dahulu.');

    window.location='pengembalian.php';

    </script>";

    exit;

}

// ==========================
// Validasi Ekstensi
// ==========================

$ekstensi = strtolower(pathinfo($namaFile,PATHINFO_EXTENSION));

$boleh = ['jpg','jpeg','png'];

if(!in_array($ekstensi,$boleh)){

    echo "<script>

    alert('Format foto harus JPG, JPEG atau PNG.');

    window.location='pengembalian.php';

    </script>";

    exit;

}

// ==========================
// Nama File Baru
// ==========================

$namaBaru = $kode."_".time().".".$ekstensi;

// ==========================
// Upload File
// ==========================

move_uploaded_file(

    $tmpFile,

    "../assets/upload/pengembalian/".$namaBaru

);

// ==========================
// Update Database
// ==========================

$update = mysqli_query($koneksi,"

UPDATE peminjaman

SET

status='Menunggu Verifikasi',

foto_pengembalian='$namaBaru',

catatan_pengembalian='$catatan'

WHERE kode_peminjaman='$kode'

");

// ==========================
// Berhasil
// ==========================

if($update){

    echo "<script>

    alert('Pengajuan pengembalian berhasil dikirim.');

    window.location='pengembalian.php';

    </script>";

}else{

    echo "<script>

    alert('Pengajuan gagal.');

    window.location='pengembalian.php';

    </script>";

}

?>