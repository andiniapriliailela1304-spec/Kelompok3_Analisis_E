<?php

session_start();
require '../koneksi.php';

// ==========================
// Cek Login
// ==========================

if (!isset($_SESSION['login']) || $_SESSION['role'] != "admin") {

    header("Location: ../index.php");
    exit;

}

// ==========================
// Cek Kode
// ==========================

if(!isset($_GET['kode'])){

    header("Location: peminjaman.php");
    exit;

}

$kode = $_GET['kode'];

// ==========================
// Update Status
// ==========================

mysqli_query($koneksi,"
UPDATE peminjaman
SET status='Ditolak'
WHERE kode_peminjaman='$kode'
");

echo "<script>

alert('Peminjaman berhasil ditolak.');

window.location='peminjaman.php';

</script>";

?>