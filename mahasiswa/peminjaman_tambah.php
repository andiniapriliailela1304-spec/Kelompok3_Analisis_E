<?php

session_start();
require '../koneksi.php';

// ===========================
// Cek Login
// ===========================

if (!isset($_SESSION['login']) || $_SESSION['role'] != "mahasiswa") {

    header("Location: mahasiswa/peminjaman.php");
    exit;

}

$nim = $_SESSION['nim'];
$nama = $_SESSION['nama'];

// ===========================
// Ambil Kode Barang
// ===========================

if(!isset($_GET['kode'])){

    header("Location: barang.php");
    exit;

}

$kode_barang = $_GET['kode'];

// ===========================
// Ambil Data Barang
// ===========================

$queryBarang = mysqli_query($koneksi,"
SELECT
barang.*,
kategori_barang.nama_kategori
FROM barang
JOIN kategori_barang
ON barang.kode_kategori = kategori_barang.kode_kategori
WHERE barang.kode_barang='$kode_barang'
");

$dataBarang = mysqli_fetch_assoc($queryBarang);
if(!$dataBarang){

    echo "<script>
    alert('Data barang tidak ditemukan!');
    window.location='barang.php';
    </script>";

    exit;

}

// ===========================
// Ambil Data Mahasiswa
// ===========================

$queryMahasiswa = mysqli_query($koneksi,"
SELECT *
FROM mahasiswa
WHERE nim='$nim'
");

$dataMahasiswa = mysqli_fetch_assoc($queryMahasiswa);
if(!$dataMahasiswa){

    echo "<script>
    alert('Data mahasiswa tidak ditemukan!');
    window.location='dashboard.php';
    </script>";

    exit;

}

?>
<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Dashboard Mahasiswa</title>

<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<link
rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<link
href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
rel="stylesheet">

<link
rel="stylesheet"
href="../assets/css/dashboard.css">

</head>

<body>

<div class="wrapper">

<!-- ==========================
SIDEBAR
========================== -->

<aside class="sidebar">

<div class="logo-area">

<img src="../assets/logo UIN.png"
class="logo">

<h4>SI ASET</h4>

<small>Jurusan Sistem Informasi</small>

</div>

<ul class="menu">

    <li>
    <a href="dashboard.php">
        <i class="bi bi-grid-fill"></i>
        <span>Dashboard</span>
    </a>
</li>

<li>
    <a href="barang.php">
        <i class="bi bi-box-seam-fill"></i>
        <span>Data Barang</span>
    </a>
</li>

<li class="active">
    <a href="peminjaman.php">
        <i class="bi bi-arrow-left-right"></i>
        <span>Ajukan Peminjaman</span>
    </a>
</li>

</ul>

</aside>

<!-- ==========================
MAIN CONTENT
========================== -->

<div class="main-content">

<!-- NAVBAR -->

<nav class="navbar navbar-expand-lg">

<div class="container-fluid">

<div>

<h3 class="mb-0">
Pengajuan Peminjaman
</h3>

<small class="text-muted">

Selamat Datang,

<b><?= $nama ?></b>

</small>

</div>

<div class="dropdown">

<button
class="btn btn-light dropdown-toggle"
data-bs-toggle="dropdown">

<i class="bi bi-person-circle"></i>

<?= $nama ?>

</button>

<ul class="dropdown-menu dropdown-menu-end">

<li>

<a class="dropdown-item"
href="../logout.php">

<i class="bi bi-box-arrow-right"></i>

Logout

</a>

</li>

</ul>

</div>

</div>

</nav>

<!-- CONTENT -->

<div class="content">
<div class="card-dashboard">

<h4 class="mb-4">

<i class="bi bi-pencil-square"></i>

Form Pengajuan Peminjaman

</h4>

<form action="peminjaman_simpan.php" method="POST">

<input
type="hidden"
name="kode_barang"
value="<?= $dataBarang['kode_barang']; ?>">

<div class="row">

<div class="col-md-6 mb-3">

<label>Kode Barang</label>

<input
type="text"
class="form-control"
value="<?= $dataBarang['kode_barang']; ?>"
readonly>

</div>

<div class="col-md-6 mb-3">

<label>Nama Barang</label>

<input
type="text"
class="form-control"
value="<?= $dataBarang['nama_barang']; ?>"
readonly>

</div>

<div class="col-md-6 mb-3">

<label>Kategori</label>

<input
type="text"
class="form-control"
value="<?= $dataBarang['nama_kategori']; ?>"
readonly>

</div>

<div class="col-md-6 mb-3">

<label>Merk</label>

<input
type="text"
class="form-control"
value="<?= $dataBarang['merk']; ?>"
readonly>

</div>

<div class="col-md-6 mb-3">

<label>Lokasi</label>

<input
type="text"
class="form-control"
value="<?= $dataBarang['lokasi']; ?>"
readonly>

</div>

<div class="col-md-6 mb-3">

<label>Stok Tersedia</label>

<input
type="text"
class="form-control"
value="<?= $dataBarang['jumlah']; ?>"
readonly>

</div>

<hr>

<div class="col-md-6 mb-3">

<label>NIM</label>

<input
type="text"
name="nim"
class="form-control"
value="<?= $dataMahasiswa['nim']; ?>"
readonly>

</div>

<div class="col-md-6 mb-3">

<label>Nama Mahasiswa</label>

<input
type="text"
class="form-control"
value="<?= $dataMahasiswa['nama']; ?>"
readonly>

</div>

<div class="col-md-6 mb-3">

<label>Kelas</label>

<input
type="text"
class="form-control"
value="<?= $dataMahasiswa['kelas']; ?>"
readonly>

</div>

<div class="col-md-6 mb-3">

<label>Jumlah Pinjam</label>

<input
type="number"
name="jumlah_pinjam"
min="1"
max="<?= $dataBarang['jumlah']; ?>"
class="form-control"
required>

</div>

<div class="col-md-6 mb-3">

<label>Tujuan</label>

<input
type="text"
name="tujuan"
class="form-control"
required>

</div>

<div class="col-md-6 mb-3">

<label>Penanggung Jawab</label>

<input
type="text"
name="penanggung_jawab"
class="form-control"
required>

</div>

</div>

<button
class="btn btn-primary">

<i class="bi bi-send"></i>

Ajukan Peminjaman

</button>

<a
href="barang.php"
class="btn btn-secondary">

Kembali

</a>

</form>

</div>