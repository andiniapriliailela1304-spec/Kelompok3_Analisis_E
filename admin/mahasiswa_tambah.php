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
// Simpan Data
// ==========================

if(isset($_POST['simpan'])){

    $nim        = mysqli_real_escape_string($koneksi,$_POST['nim']);
    $user       = $nim;
    $password   = substr($nim, -3);
    $nama       = mysqli_real_escape_string($koneksi,$_POST['nama']);
    $kelas      = mysqli_real_escape_string($koneksi,$_POST['kelas']);
    $angkatan   = mysqli_real_escape_string($koneksi,$_POST['angkatan']);
    $email      = mysqli_real_escape_string($koneksi,$_POST['email']);
    $no_hp      = mysqli_real_escape_string($koneksi,$_POST['no_hp']);

    // Cek NIM

    $cek = mysqli_query($koneksi,"SELECT * FROM mahasiswa WHERE nim='$nim'");

    if(mysqli_num_rows($cek)>0){

        echo "<script>

        alert('NIM sudah terdaftar!');

        window.location='mahasiswa_tambah.php';

        </script>";
    exit;
    }

    if(mysqli_num_rows($cek)>0){

        echo "<script>

        alert('NIM sudah terdaftar!');

        window.location='mahasiswa_tambah.php';

        </script>";

        exit;

    }

    $simpan = mysqli_query($koneksi,"

    INSERT INTO mahasiswa

    VALUES(

    '$nim',

    '$user',

    '$password',

    '$nama',

    '$kelas',

    '$angkatan',

    '$email',

    '$no_hp'

    )

    ");

    if($simpan){

        echo "<script>

        alert('Data mahasiswa berhasil ditambahkan');

        window.location='mahasiswa.php';

        </script>";

    }else{

        echo "<script>

        alert('Data gagal disimpan');

        </script>";

    }

}

?>

<!DOCTYPE html>

<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Tambah Mahasiswa</title>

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

    <!-- Navbar -->

    <nav class="navbar navbar-expand-lg bg-white shadow-sm">

        <div class="container-fluid">

            <div>

                <h3 class="mb-0">

                    Tambah Mahasiswa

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
        Tambah Mahasiswa
    </h4>

    <small class="text-muted">
        Silakan lengkapi data mahasiswa.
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
                        name="nim"
                        id="nim"
                        class="form-control"
                        required>

                </div>

                <!-- Username -->
                <div class="col-md-6 mb-3">

                    <label class="form-label">
                        Username
                    </label>

                    <input
                        type="text"
                        name="username"
                        id="username"
                        class="form-control"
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
                        class="form-control">

                </div>

                <!-- No HP -->
                <div class="col-md-6 mb-3">

                    <label class="form-label">
                        No. HP
                    </label>

                    <input
                        type="text"
                        name="no_hp"
                        class="form-control">

                </div>

            </div>

            <hr>

            <button
                type="submit"
                name="simpan"
                class="btn btn-primary">

                <i class="bi bi-save"></i>
                Simpan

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
<script>

const nim = document.getElementById('nim');
const username = document.getElementById('username');

nim.addEventListener('keyup', function(){

    username.value = this.value;

});

</script>
</body>

</html>