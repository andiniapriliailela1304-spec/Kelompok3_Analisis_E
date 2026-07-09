<?php

session_start();
require '../koneksi.php';

// ============================
// CEK LOGIN
// ============================

if (!isset($_SESSION['login']) || $_SESSION['role'] != "mahasiswa") {

    header("Location: ../index.php");
    exit;

}

$nama      = $_SESSION['nama'];
$nim       = $_SESSION['nim'];
$kelas     = $_SESSION['kelas'];
$angkatan  = $_SESSION['angkatan'];

// ============================
// QUERY DASHBOARD
// ============================

// Total Barang Tersedia

$queryBarang = mysqli_query($koneksi,"
SELECT COUNT(*) AS total
FROM barang
WHERE status='Tersedia'
");

$totalBarang = mysqli_fetch_assoc($queryBarang)['total'];


// Sedang Dipinjam

$queryPinjam = mysqli_query($koneksi,"
SELECT COUNT(*) AS total
FROM peminjaman
WHERE nim='$nim'
AND status='Dipinjam'
");

$totalPinjam = mysqli_fetch_assoc($queryPinjam)['total'];


// Riwayat

$queryRiwayat = mysqli_query($koneksi,"
SELECT COUNT(*) AS total
FROM peminjaman
WHERE nim='$nim'
");

$totalRiwayat = mysqli_fetch_assoc($queryRiwayat)['total'];


// Menunggu Persetujuan

$queryMenunggu = mysqli_query($koneksi,"
SELECT COUNT(*) AS total
FROM peminjaman
WHERE nim='$nim'
AND status='Menunggu'
");

$totalMenunggu = mysqli_fetch_assoc($queryMenunggu)['total'];


// Data Mahasiswa

$queryMahasiswa = mysqli_query($koneksi,"
SELECT *
FROM mahasiswa
WHERE nim='$nim'
");

$dataMahasiswa = mysqli_fetch_assoc($queryMahasiswa);


// Barang Terbaru

$queryBarangTerbaru = mysqli_query($koneksi,"
SELECT
barang.*,
kategori_barang.nama_kategori
FROM barang
JOIN kategori_barang
ON barang.kode_kategori = kategori_barang.kode_kategori
ORDER BY kode_barang DESC
LIMIT 5
");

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

    <!-- Dashboard -->
    <li class="active">
        <a href="dashboard.php">
            <i class="bi bi-grid-fill"></i>
            <span>Dashboard</span>
        </a>
    </li>

    <!-- Data Barang -->
    <li>
        <a href="barang.php">
            <i class="bi bi-box-seam-fill"></i>
            <span>Data Barang</span>
        </a>
    </li>

    <!-- Peminjaman Saya -->
    <li>
        <a href="peminjaman.php">
            <i class="bi bi-arrow-left-right"></i>
            <span>Ajukan Peminjaman</span>
        </a>
    </li>

    <!-- Pengembalian -->
    <li>
        <a href="pengembalian.php">
            <i class="bi bi-arrow-repeat"></i>
            <span>Pengembalian</span>
        </a>
    </li>

    <!-- Riwayat -->
    <li>
        <a href="riwayat.php">
            <i class="bi bi-clock-history"></i>
            <span>Riwayat</span>
        </a>
    </li>

    <!-- Profil -->
    <li>
        <a href="profil.php">
            <i class="bi bi-person-circle"></i>
            <span>Profil</span>
        </a>
    </li>

    <!-- Logout -->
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

<!-- NAVBAR -->

<nav class="navbar navbar-expand-lg">

<div class="container-fluid">

<div>

<h3 class="mb-0">

Dashboard Mahasiswa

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
<!-- ==========================
CARD DASHBOARD
========================== -->

<div class="row">

    <div class="col-lg-3 col-md-6 mb-4">

        <div class="card-dashboard barang">

            <div>

                <h6>Barang Tersedia</h6>

                <h2><?= $totalBarang ?></h2>

            </div>

            <div class="icon">

                <i class="bi bi-box-seam-fill"></i>

            </div>

        </div>

    </div>

    <div class="col-lg-3 col-md-6 mb-4">

        <div class="card-dashboard pinjam">

            <div>

                <h6>Sedang Dipinjam</h6>

                <h2><?= $totalPinjam ?></h2>

            </div>

            <div class="icon">

                <i class="bi bi-arrow-left-right"></i>

            </div>

        </div>

    </div>

    <div class="col-lg-3 col-md-6 mb-4">

        <div class="card-dashboard mahasiswa">

            <div>

                <h6>Riwayat Peminjaman</h6>

                <h2><?= $totalRiwayat ?></h2>

            </div>

            <div class="icon">

                <i class="bi bi-clock-history"></i>

            </div>

        </div>

    </div>

    <div class="col-lg-3 col-md-6 mb-4">

        <div class="card-dashboard rusak">

            <div>

                <h6>Menunggu Persetujuan</h6>

                <h2><?= $totalMenunggu ?></h2>

            </div>

            <div class="icon">

                <i class="bi bi-hourglass-split"></i>

            </div>

        </div>

    </div>

</div>

<!-- ==========================
PROFIL + INFORMASI
========================== -->

<div class="row">

    <!-- Profil -->

    <div class="col-lg-6 mb-4">

        <div class="card-dashboard">

            <h5 class="mb-4">

                <i class="bi bi-person-circle me-2"></i>

                Profil Mahasiswa

            </h5>

            <table class="table table-borderless">

                <tr>

                    <th width="150">Nama</th>

                    <td><?= $dataMahasiswa['nama']; ?></td>

                </tr>

                <tr>

                    <th>NIM</th>

                    <td><?= $dataMahasiswa['nim']; ?></td>

                </tr>

                <tr>

                    <th>Kelas</th>

                    <td><?= $dataMahasiswa['kelas']; ?></td>

                </tr>

                <tr>

                    <th>Angkatan</th>

                    <td><?= $dataMahasiswa['angkatan']; ?></td>

                </tr>

                <tr>

                    <th>Email</th>

                    <td><?= $dataMahasiswa['email']; ?></td>

                </tr>

            </table>

        </div>

    </div>

    <!-- Informasi -->

    <div class="col-lg-6 mb-4">

        <div class="card-dashboard">

            <h5 class="mb-4">

                <i class="bi bi-megaphone-fill me-2"></i>

                Informasi Sistem

            </h5>

            <div class="alert alert-primary">

                <i class="bi bi-info-circle-fill"></i>

                Selamat datang di Sistem Informasi Aset.

            </div>

            <ul class="list-group">

                <li class="list-group-item">

                    Barang hanya dapat dipinjam jika statusnya <b>Tersedia</b>.

                </li>

                <li class="list-group-item">

                    Maksimal peminjaman mengikuti kebijakan jurusan.

                </li>

                <li class="list-group-item">

                    Kembalikan barang dalam kondisi baik.

                </li>

                <li class="list-group-item">

                    Hubungi admin jika barang mengalami kerusakan.

                </li>

            </ul>

        </div>

    </div>

</div>

<!-- ==========================
QUICK ACTION
========================== -->

<div class="card-dashboard mb-4">

    <h5 class="mb-4">

        <i class="bi bi-lightning-charge-fill me-2"></i>

        Akses Cepat

    </h5>

    <div class="d-flex gap-3">

        <a href="barang.php" class="btn btn-primary">

            <i class="bi bi-box-seam-fill"></i>

            Lihat Data Barang

        </a>

        <a href="peminjaman.php" class="btn btn-success">

            <i class="bi bi-plus-circle"></i>

            Ajukan Peminjaman

        </a>

    </div>

</div>
<!-- ==========================
BARANG TERBARU
========================== -->

<div class="card-dashboard">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h5 class="mb-0">

            <i class="bi bi-box-seam-fill me-2"></i>

            Barang Terbaru

        </h5>

        <a href="barang.php" class="btn btn-primary btn-sm">

            <i class="bi bi-eye"></i>

            Lihat Semua

        </a>

    </div>

    <div class="table-responsive">

        <table class="table table-hover align-middle">

            <thead class="table-light">

                <tr>

                    <th>No</th>

                    <th>Foto</th>

                    <th>Nama Barang</th>

                    <th>Kategori</th>

                    <th>Lokasi</th>

                    <th>Status</th>

                </tr>

            </thead>

            <tbody>

            <?php

            $no = 1;

            while($barang = mysqli_fetch_assoc($queryBarangTerbaru)){

            ?>

                <tr>

                    <td><?= $no++; ?></td>

                    <td>

                        <?php
                        if($barang['foto']==""){
                        ?>

                            <img src="../assets/img/no-image.png"
                                 width="60"
                                 class="img-thumbnail">

                        <?php
                        }else{
                        ?>

                            <img src="../assets/img_barang/<?= $barang['foto']; ?>"
                                 width="60"
                                 class="img-thumbnail">

                        <?php
                        }
                        ?>

                    </td>

                    <td><?= $barang['nama_barang']; ?></td>

                    <td><?= $barang['nama_kategori']; ?></td>

                    <td><?= $barang['lokasi']; ?></td>

                    <td>

                        <?php

                        if($barang['status']=="Tersedia"){

                            echo "<span class='badge bg-success'>Tersedia</span>";

                        }elseif($barang['status']=="Dipinjam"){

                            echo "<span class='badge bg-warning text-dark'>Dipinjam</span>";

                        }else{

                            echo "<span class='badge bg-danger'>Maintenance</span>";

                        }

                        ?>

                    </td>

                </tr>

            <?php

            }

            ?>

            </tbody>

        </table>

    </div>

</div>

</div>
<!-- END CONTENT -->

<!-- ==========================
FOOTER
========================== -->

<footer class="footer">

    <div class="container-fluid">

        <div class="row align-items-center">

            <div class="col-md-6 text-md-start text-center">

                © <?= date('Y'); ?>

                Sistem Informasi Aset & Inventaris Barang

            </div>

            <div class="col-md-6 text-md-end text-center">

                Jurusan Sistem Informasi | UIN Alauddin Makassar

            </div>

        </div>

    </div>

</footer>

</div>
<!-- END MAIN CONTENT -->

</div>
<!-- END WRAPPER -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>