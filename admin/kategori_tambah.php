<?php

session_start();
require '../koneksi.php';

// Cek Login
if (!isset($_SESSION['login']) || $_SESSION['role'] != "admin") {
    header("Location: ../index.php");
    exit;
}

$username = $_SESSION['username'];

// ==========================
// SIMPAN DATA
// ==========================

if(isset($_POST['simpan'])){

    $kode = strtoupper(trim($_POST['kode_kategori']));
    $nama = trim($_POST['nama_kategori']);
    $keterangan = trim($_POST['keterangan']);

    // Cek kode kategori
    $cek = mysqli_query($koneksi,"SELECT * FROM kategori_barang WHERE kode_kategori='$kode'");

    if(mysqli_num_rows($cek)>0){

        echo "<script>
                alert('Kode kategori sudah digunakan!');
              </script>";

    }else{

        $insert = mysqli_query($koneksi,"INSERT INTO kategori_barang
        VALUES('$kode','$nama','$keterangan')");

        if($insert){

            echo "<script>
                    alert('Kategori berhasil ditambahkan');
                    window.location='kategori.php';
                  </script>";

        }else{

            echo "<script>
                    alert('Data gagal disimpan');
                  </script>";

        }

    }

}

?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Tambah Kategori Barang</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<link rel="stylesheet" href="../assets/css/dashboard.css">

</head>

<body>

<div class="wrapper">
<!-- ==========================
     SIDEBAR
========================== -->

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

        <li>

            <a href="mahasiswa.php">

                <i class="bi bi-people-fill"></i>

                <span>Mahasiswa</span>

            </a>

        </li>

        <li class="active">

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

<!-- ==========================
     MAIN CONTENT
========================== -->

<div class="main-content">

    <!-- Navbar -->

    <nav class="navbar navbar-expand-lg bg-white shadow-sm">

        <div class="container-fluid">

            <div>

                <h3 class="mb-0">

                    Tambah Kategori Barang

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
<!-- ==========================
 FORM TAMBAH KATEGORI
========================== -->

<div class="card-dashboard">

    <div class="card-header bg-primary text-white">

        <h5 class="mb-0">

            <i class="bi bi-plus-circle-fill"></i>

            Form Tambah Kategori Barang

        </h5>

    </div>

    <div class="card-body mt-3">

        <form method="POST">

            <!-- Kode Kategori -->

            <div class="mb-3">

                <label class="form-label">

                    Kode Kategori

                </label>

                <input
                    type="text"
                    name="kode_kategori"
                    class="form-control"
                    placeholder="Contoh : KT001"
                    maxlength="10"
                    required>

            </div>

            <!-- Nama Kategori -->

            <div class="mb-3">

                <label class="form-label">

                    Nama Kategori

                </label>

                <input
                    type="text"
                    name="nama_kategori"
                    class="form-control"
                    placeholder="Masukkan Nama Kategori"
                    required>

            </div>

            <!-- Keterangan -->

            <div class="mb-3">

                <label class="form-label">

                    Keterangan

                </label>

                <textarea
                    name="keterangan"
                    rows="4"
                    class="form-control"
                    placeholder="Masukkan keterangan kategori..."></textarea>

            </div>

            <!-- Tombol -->

            <div class="mt-4">

                <button
                    type="submit"
                    name="simpan"
                    class="btn btn-primary">

                    <i class="bi bi-save"></i>

                    Simpan

                </button>

                <a
                    href="kategori.php"
                    class="btn btn-secondary">

                    <i class="bi bi-arrow-left"></i>

                    Kembali

                </a>

                <button
                    type="reset"
                    class="btn btn-warning">

                    <i class="bi bi-arrow-clockwise"></i>

                    Reset

                </button>

            </div>

        </form>

    </div>

</div>
    </div>
    <!-- End Content -->

    <!-- Footer -->
    <footer class="footer">

        <div class="container-fluid">

            <div class="row align-items-center">

                <div class="col-md-6">

                    © <?= date('Y'); ?> Sistem Informasi Aset & Inventaris Barang

                </div>

                <div class="col-md-6 text-end">

                    Jurusan Sistem Informasi | UIN Alauddin Makassar

                </div>

            </div>

        </div>

    </footer>

</div>
<!-- End Main Content -->

</div>
<!-- End Wrapper -->

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>