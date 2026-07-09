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
// Cek Parameter
// ==========================

if (!isset($_GET['kode'])) {

    header("Location: kategori.php");
    exit;

}

$kode = mysqli_real_escape_string($koneksi, $_GET['kode']);

// ==========================
// Cek Data
// ==========================

$cek = mysqli_query($koneksi, "SELECT * FROM kategori_barang WHERE kode_kategori='$kode'");

if (mysqli_num_rows($cek) == 0) {

    echo "<script>

            alert('Data tidak ditemukan!');

            window.location='kategori.php';

          </script>";

    exit;

}

// ==========================
// Hapus Data
// ==========================

$hapus = mysqli_query($koneksi, "DELETE FROM kategori_barang WHERE kode_kategori='$kode'");

if ($hapus) {

    echo "<script>

            alert('Kategori berhasil dihapus');

            window.location='kategori.php';

          </script>";

} else {

    echo "<script>

            alert('Kategori gagal dihapus');

            window.location='kategori.php';

          </script>";

}

?>