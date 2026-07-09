<?php

session_start();
require '../koneksi.php';

// Cek Login
if (!isset($_SESSION['login']) || $_SESSION['role'] != "admin") {
    header("Location: ../index.php");
    exit;
}

$username = $_SESSION['username'];

// Ambil data kategori
$query = mysqli_query($koneksi, "SELECT * FROM kategori_barang ORDER BY kode_kategori ASC");

?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Kategori Barang</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<link rel="stylesheet" href="../assets/css/dashboard.css">

</head>

<body>

<div class="wrapper">

<!-- ================= SIDEBAR ================= -->

<aside class="sidebar">

<div class="logo-area">

<img src="../assets/logo UIN.png" class="logo">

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



<li>

<a href="../logout.php">

<i class="bi bi-box-arrow-right"></i>

<span>Logout</span>

</a>

</li>

</ul>

</aside>

<!-- ================= MAIN ================= -->

<div class="main-content">

<nav class="navbar navbar-expand-lg">

<div class="container-fluid">

<div>

<h3>Kategori Barang</h3>

<small class="text-muted">

Selamat Datang,

<b><?= $username ?></b>

</small>

</div>

</div>

</nav>

<div class="content">
<!-- ==========================
     HEADER HALAMAN
========================== -->

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>

        <h4 class="fw-bold">Data Kategori Barang</h4>

        <p class="text-muted mb-0">
            Kelola seluruh kategori barang inventaris.
        </p>

    </div>

    <a href="kategori_tambah.php" class="btn btn-primary">

        <i class="bi bi-plus-circle"></i>

        Tambah Kategori

    </a>

</div>

<!-- ==========================
     SEARCH
========================== -->

<div class="card-dashboard mb-4">

    <form method="GET">

        <div class="row">

            <div class="col-md-4">

                <div class="input-group">

                    <span class="input-group-text">

                        <i class="bi bi-search"></i>

                    </span>

                    <input
                        type="text"
                        class="form-control"
                        name="cari"
                        placeholder="Cari kategori..."
                        value="<?= isset($_GET['cari']) ? $_GET['cari'] : ''; ?>">

                </div>

            </div>

            <div class="col-md-2">

                <button class="btn btn-primary w-100">

                    Cari

                </button>

            </div>

        </div>

    </form>

</div>

<?php

if(isset($_GET['cari'])){

    $cari = mysqli_real_escape_string($koneksi,$_GET['cari']);

    $query = mysqli_query($koneksi,"
        SELECT *
        FROM kategori_barang
        WHERE kode_kategori LIKE '%$cari%'
        OR nama_kategori LIKE '%$cari%'
        OR keterangan LIKE '%$cari%'
        ORDER BY kode_kategori ASC
    ");

}

?>

<!-- ==========================
     TABEL
========================== -->

<div class="card-dashboard">

    <div class="table-responsive">

        <table class="table table-hover align-middle">

            <thead class="table-primary">

                <tr>

                    <th width="120">Kode</th>

                    <th>Nama Kategori</th>

                    <th>Keterangan</th>

                    <th width="170" class="text-center">

                        Aksi

                    </th>

                </tr>

            </thead>

            <tbody>

            <?php

            if(mysqli_num_rows($query)>0){

                while($row=mysqli_fetch_assoc($query)){

            ?>

                <tr>

                    <td>

                        <strong>

                            <?= $row['kode_kategori']; ?>

                        </strong>

                    </td>

                    <td>

                        <?= $row['nama_kategori']; ?>

                    </td>

                    <td>

                        <?= $row['keterangan']; ?>

                    </td>

                    <td class="text-center">

                        <a
                        href="kategori_edit.php?kode=<?= $row['kode_kategori']; ?>"
                        class="btn btn-warning btn-sm">

                            <i class="bi bi-pencil-square"></i>

                        </a>

                        <a
                        href="kategori_hapus.php?kode=<?= $row['kode_kategori']; ?>"
                        class="btn btn-danger btn-sm"
                        onclick="return confirm('Yakin ingin menghapus kategori ini?')">

                            <i class="bi bi-trash"></i>

                        </a>

                    </td>

                </tr>

            <?php

                }

            }else{

            ?>

                <tr>

                    <td colspan="4" class="text-center py-4">

                        <i class="bi bi-inbox fs-1 d-block mb-2"></i>

                        Belum ada data kategori.

                    </td>

                </tr>

            <?php } ?>

            </tbody>

        </table>

    </div>

</div>
</div>
<!-- End Content -->

<!-- =====================================
     FOOTER
===================================== -->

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