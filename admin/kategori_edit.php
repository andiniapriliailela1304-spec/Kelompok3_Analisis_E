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
// Ambil kode kategori
// ==========================

if(!isset($_GET['kode'])){

    header("Location: kategori.php");
    exit;

}

$kode = mysqli_real_escape_string($koneksi,$_GET['kode']);

$query = mysqli_query($koneksi,"SELECT * FROM kategori_barang
WHERE kode_kategori='$kode'");

$data = mysqli_fetch_assoc($query);

if(!$data){

    echo "<script>

            alert('Data tidak ditemukan');

            window.location='kategori.php';

          </script>";

    exit;

}

// ==========================
// Proses Update
// ==========================

if(isset($_POST['update'])){

    $nama = mysqli_real_escape_string($koneksi,$_POST['nama_kategori']);

    $keterangan = mysqli_real_escape_string($koneksi,$_POST['keterangan']);

    $update = mysqli_query($koneksi,"UPDATE kategori_barang SET

        nama_kategori='$nama',

        keterangan='$keterangan'

        WHERE kode_kategori='$kode'

    ");

    if($update){

        echo "<script>

                alert('Data berhasil diperbarui');

                window.location='kategori.php';

              </script>";

    }else{

        echo "<script>

                alert('Data gagal diperbarui');

              </script>";

    }

}

?>

<!DOCTYPE html>

<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Edit Kategori Barang</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
rel="stylesheet">

<link rel="stylesheet"
href="../assets/css/dashboard.css">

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

        <li class="menu-title">MASTER DATA</li>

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

        <li class="menu-title">TRANSAKSI</li>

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

        <li class="menu-title">LAPORAN</li>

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

    <nav class="navbar navbar-expand-lg bg-white shadow-sm">

        <div class="container-fluid">

            <div>

                <h3 class="mb-0">Edit Kategori Barang</h3>

                <small class="text-muted">

                    Selamat Datang,

                    <strong><?= $username; ?></strong>

                </small>

            </div>

        </div>

    </nav>

    <div class="content">
<!-- ==========================
     FORM EDIT KATEGORI
========================== -->

<div class="card-dashboard">

    <div class="card-header bg-warning text-dark">

        <h5 class="mb-0">

            <i class="bi bi-pencil-square"></i>

            Form Edit Kategori Barang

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
                    class="form-control"
                    value="<?= $data['kode_kategori']; ?>"
                    readonly>

                <small class="text-muted">

                    Kode kategori tidak dapat diubah.

                </small>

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
                    value="<?= $data['nama_kategori']; ?>"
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
                    class="form-control"><?= $data['keterangan']; ?></textarea>

            </div>

            <!-- Tombol -->

            <div class="mt-4">

                <button
                    type="submit"
                    name="update"
                    class="btn btn-success">

                    <i class="bi bi-check-circle-fill"></i>

                    Update

                </button>

                <a
                    href="kategori.php"
                    class="btn btn-secondary">

                    <i class="bi bi-arrow-left"></i>

                    Kembali

                </a>

            </div>

        </form>

    </div>

</div>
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