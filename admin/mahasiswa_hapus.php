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
// Cek Parameter NIM
// ==========================

if (!isset($_GET['nim'])) {

    header("Location: mahasiswa.php");
    exit;

}

$nim = mysqli_real_escape_string($koneksi, $_GET['nim']);

// ==========================
// Hapus Data
// ==========================

$hapus = mysqli_query($koneksi, "DELETE FROM mahasiswa WHERE nim='$nim'");

if ($hapus) {

    echo "<script>

    alert('Data mahasiswa berhasil dihapus.');

    window.location='mahasiswa.php';

    </script>";

} else {

    echo "<script>

    alert('Data mahasiswa gagal dihapus.');

    window.location='mahasiswa.php';

    </script>";

}

?>