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
// Ambil Kode Barang
// ==========================

if (!isset($_GET['kode'])) {

    header("Location: barang.php");
    exit;

}

$kode = mysqli_real_escape_string($koneksi, $_GET['kode']);

// ==========================
// Ambil Data Barang
// ==========================

$query = mysqli_query($koneksi, "
SELECT foto
FROM barang
WHERE kode_barang='$kode'
");

$data = mysqli_fetch_assoc($query);

// ==========================
// Hapus Foto
// ==========================

if ($data && $data['foto'] != "") {

    $file = "../assets/img_barang/" . $data['foto'];

    if (file_exists($file)) {

        unlink($file);

    }

}

// ==========================
// Hapus Data Barang
// ==========================

$hapus = mysqli_query($koneksi, "
DELETE FROM barang
WHERE kode_barang='$kode'
");

// ==========================
// Redirect
// ==========================

if ($hapus) {

    echo "

    <script>

        alert('Data barang berhasil dihapus.');

        window.location='barang.php';

    </script>

    ";

} else {

    echo "

    <script>

        alert('Data barang gagal dihapus.');

        window.location='barang.php';

    </script>

    ";

}

?>