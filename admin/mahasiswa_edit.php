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

$username = $_SESSION['username'];

// ==========================
// Ambil Data Mahasiswa
// ==========================

if(!isset($_GET['nim'])){

    header("Location: mahasiswa.php");
    exit;

}

$nim = mysqli_real_escape_string($koneksi,$_GET['nim']);

$query = mysqli_query($koneksi,"SELECT * FROM mahasiswa WHERE nim='$nim'");

$data = mysqli_fetch_assoc($query);

if(!$data){

    echo "<script>

    alert('Data mahasiswa tidak ditemukan!');

    window.location='mahasiswa.php';

    </script>";

    exit;

}

// ==========================
// Proses Update
// ==========================

if(isset($_POST['update'])){

    $username_baru = mysqli_real_escape_string($koneksi,$_POST['username']);
    $nama          = mysqli_real_escape_string($koneksi,$_POST['nama']);
    $kelas         = mysqli_real_escape_string($koneksi,$_POST['kelas']);
    $angkatan      = mysqli_real_escape_string($koneksi,$_POST['angkatan']);
    $email         = mysqli_real_escape_string($koneksi,$_POST['email']);
    $no_hp         = mysqli_real_escape_string($koneksi,$_POST['no_hp']);

    // Cek username sudah dipakai atau belum
    $cek = mysqli_query($koneksi,"
    SELECT *
    FROM mahasiswa
    WHERE username='$username_baru'
    AND nim != '$nim'
    ");

    if(mysqli_num_rows($cek)>0){

        echo "<script>

        alert('Username sudah digunakan!');

        window.location='mahasiswa_edit.php?nim=$nim';

        </script>";

        exit;

    }

    $update = mysqli_query($koneksi,"

    UPDATE mahasiswa SET

    username='$username_baru',

    nama='$nama',

    kelas='$kelas',

    angkatan='$angkatan',

    email='$email',

    no_hp='$no_hp'

    WHERE nim='$nim'

    ");

    if($update){

        echo "<script>

        alert('Data mahasiswa berhasil diubah');

        window.location='mahasiswa.php';

        </script>";

    }else{

        echo "<script>

        alert('Data gagal diubah');

        </script>";

    }

}

?>

<!DOCTYPE html>

<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Edit Mahasiswa</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<link rel="stylesheet" href="../assets/css/dashboard.css">

</head>

<body>

<div class="wrapper">
<!-- =========================================
                SIDEBAR
========================================= -->

<aside class="sidebar">

    <div class="logo-area">

        <img src="../assets/logo UIN.png" alt="Logo UIN" class="logo">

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

        <li class="menu-title">
            MASTER DATA
        </li>

        <li class="active">
            <a href="mahasiswa.php">
                <i class="bi bi-people-fill"></i>
                <span>Mahasiswa</span>
            </a>
        </li>

        <li>
            <a href="kategori.php">
                <i class="bi bi-tags-fill"></i>
                <span>Kategori Barang</span>
            </a>
        </li>

        <li>
            <a href="barang.php">
                <i class="bi bi-box-seam-fill"></i>
                <span>Data Barang</span>
            </a>
        </li>

        <li class="menu-title">
            TRANSAKSI
        </li>

        <li>
            <a href="peminjaman.php">
                <i class="bi bi-arrow-left-right"></i>
                <span>Peminjaman</span>
            </a>
        </li>

        <li>
            <a href="pengembalian.php">
                <i class="bi bi-arrow-repeat"></i>
                <span>Pengembalian</span>
            </a>
        </li>

        <li>
            <a href="maintenance.php">
                <i class="bi bi-tools"></i>
                <span>Maintenance</span>
            </a>
        </li>

        <li class="menu-title">
            LAPORAN
        </li>

        <li>
            <a href="laporan.php">
                <i class="bi bi-bar-chart-fill"></i>
                <span>Laporan</span>
            </a>
        </li>

        <li>
            <a href="../logout.php">
                <i class="bi bi-box-arrow-right"></i>
                <span>Logout</span>
            </a>
        </li>

    </ul>

</aside>

<!-- =========================================
            MAIN CONTENT
========================================= -->

<div class="main-content">

    <nav class="navbar navbar-expand-lg bg-white shadow-sm">

        <div class="container-fluid">

            <div>

                <h3 class="mb-0">

                    Edit Mahasiswa

                </h3>

                <small class="text-muted">

                    Selamat Datang,

                    <strong><?= $username; ?></strong>

                </small>

            </div>

        </div>

    </nav>

    <!-- Content -->

    <div class="content">
<!-- =========================================
            HEADER HALAMAN
========================================= -->

<div class="mb-4">

    <h4 class="fw-bold text-primary">

        Edit Mahasiswa

    </h4>

    <small class="text-muted">

        Ubah data mahasiswa sesuai kebutuhan.

    </small>

</div>

<div class="card-dashboard">

    <div class="card-body">

        <form method="POST">

            <div class="row">

                <!-- NIM -->

                <div class="col-md-6 mb-3">

                    <label class="form-label">

                        NIM

                    </label>

                    <input
                        type="text"
                        class="form-control"
                        value="<?= $data['nim']; ?>"
                        readonly>

                </div>

                <!-- Username -->

                <div class="col-md-6 mb-3">

                    <label class="form-label">

                        Username

                    </label>

                    <input
                        type="text"
                        name="username"
                        class="form-control"
                        value="<?= $data['username']; ?>"
                        readonly>

                </div>

                <!-- Nama -->

                <div class="col-md-6 mb-3">

                    <label class="form-label">

                        Nama Lengkap

                    </label>

                    <input
                        type="text"
                        name="nama"
                        class="form-control"
                        value="<?= $data['nama']; ?>"
                        required>

                </div>

                <!-- Kelas -->

                <div class="col-md-6 mb-3">

                    <label class="form-label">

                        Kelas

                    </label>

                    <input
                        type="text"
                        name="kelas"
                        class="form-control"
                        value="<?= $data['kelas']; ?>"
                        required>

                </div>

                <!-- Angkatan -->

                <div class="col-md-6 mb-3">

                    <label class="form-label">

                        Angkatan

                    </label>

                    <input
                        type="number"
                        name="angkatan"
                        class="form-control"
                        value="<?= $data['angkatan']; ?>"
                        min="2020"
                        max="2100"
                        required>

                </div>

                <!-- Email -->

                <div class="col-md-6 mb-3">

                    <label class="form-label">

                        Email

                    </label>

                    <input
                        type="email"
                        name="email"
                        class="form-control"
                        value="<?= $data['email']; ?>">

                </div>

                <!-- No HP -->

                <div class="col-md-6 mb-3">

                    <label class="form-label">

                        No. HP

                    </label>

                    <input
                        type="text"
                        name="no_hp"
                        class="form-control"
                        value="<?= $data['no_hp']; ?>">

                </div>

            </div>

            <hr>

            <button
                type="submit"
                name="update"
                class="btn btn-primary">

                <i class="bi bi-save"></i>

                Update

            </button>

            <a
                href="mahasiswa.php"
                class="btn btn-secondary">

                <i class="bi bi-arrow-left"></i>

                Kembali

            </a>

        </form>

    </div>

</div>

</div>
<!-- End Content -->

<footer class="footer">

    <div class="container-fluid">

        <div class="d-flex justify-content-between">

            <div>

                © <?= date('Y'); ?>

                Sistem Informasi Aset & Inventaris Barang

            </div>

            <div>

                Jurusan Sistem Informasi |
                UIN Alauddin Makassar

            </div>

        </div>

    </div>

</footer>

</div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>