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
// Search
// ==========================

$keyword = "";

if (isset($_GET['keyword'])) {

    $keyword = mysqli_real_escape_string($koneksi, $_GET['keyword']);

}

// ==========================
// Ambil Data Mahasiswa
// ==========================

$query = mysqli_query($koneksi, "

SELECT *

FROM mahasiswa

WHERE

nim LIKE '%$keyword%'

OR username LIKE '%$keyword%'

OR nama LIKE '%$keyword%'

OR kelas LIKE '%$keyword%'

OR angkatan LIKE '%$keyword%'

ORDER BY nama ASC

");

?>

<!DOCTYPE html>

<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Data Mahasiswa</title>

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

        <!-- Dashboard -->

        <li>

            <a href="dashboard.php">

                <i class="bi bi-grid-fill"></i>

                <span>Dashboard</span>

            </a>

        </li>

        <!-- Master Data -->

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

        <!-- Transaksi -->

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

        <!-- Logout -->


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

                    Data Mahasiswa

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

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>

        <h4 class="fw-bold text-primary">

            Data Mahasiswa

        </h4>

        <small class="text-muted">

            Daftar seluruh mahasiswa Jurusan Sistem Informasi.

        </small>

    </div>

    <div class="d-flex align-items-center">

        <a href="mahasiswa_tambah.php" class="btn btn-primary me-2">

            <i class="bi bi-plus-circle"></i>

            Tambah Mahasiswa

        </a>

        <form method="GET" class="d-flex">

            <input
                type="text"
                name="keyword"
                class="form-control me-2"
                placeholder="Cari mahasiswa..."
                value="<?= $keyword; ?>">

            <button class="btn btn-success" type="submit">

                <i class="bi bi-search"></i>

            </button>

        </form>

    </div>

</div>

<!-- =========================================
            TABEL MAHASISWA
========================================= -->

<div class="card-dashboard">

    <div class="table-responsive">

        <table class="table table-bordered table-hover align-middle">

            <thead class="text-center">

                <tr>

                    <th>No</th>

                    <th>NIM</th>

                    <th>Username</th>

                    <th>Nama</th>

                    <th>Kelas</th>

                    <th>Angkatan</th>

                    <th>Email</th>

                    <th>No HP</th>

                    <th width="150">Aksi</th>

                </tr>

            </thead>

            <tbody>

                <?php

                $no = 1;

                if(mysqli_num_rows($query) > 0){

                    while($data = mysqli_fetch_assoc($query)){

                ?>

                <tr>

                    <td class="text-center"><?= $no++; ?></td>

                    <td><?= $data['nim']; ?></td>

                    <td><?= $data['username']; ?></td>

                    <td><?= $data['nama']; ?></td>

                    <td class="text-center"><?= $data['kelas']; ?></td>

                    <td class="text-center"><?= $data['angkatan']; ?></td>

                    <td><?= $data['email']; ?></td>

                    <td><?= $data['no_hp']; ?></td>

                    <td class="text-center">

                        <a href="mahasiswa_edit.php?nim=<?= $data['nim']; ?>"

                           class="btn btn-warning btn-sm">

                            <i class="bi bi-pencil-square"></i>

                        </a>

                        <a href="mahasiswa_hapus.php?nim=<?= $data['nim']; ?>"

                           class="btn btn-danger btn-sm"

                           onclick="return confirm('Yakin ingin menghapus data mahasiswa ini?')">

                            <i class="bi bi-trash"></i>

                        </a>

                    </td>

                </tr>

                <?php

                    }

                }else{

                ?>

                <tr>

                    <td colspan="9" class="text-center text-muted">

                        Data mahasiswa belum tersedia.

                    </td>

                </tr>

                <?php } ?>

            </tbody>

        </table>

    </div>

</div>

    </div>
    <!-- End Content -->

    <!-- Footer -->

    <footer class="footer">

        <div class="container-fluid">

            <div class="d-flex justify-content-between align-items-center">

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
<!-- End Main Content -->

</div>
<!-- End Wrapper -->

<!-- Bootstrap JS -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script src="../assets/js/dashboard.js"></script>

</body>

</html>
