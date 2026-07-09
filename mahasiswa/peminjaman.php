<?php

session_start();
require '../koneksi.php';

// ==========================
// Cek Login
// ==========================

if (!isset($_SESSION['login']) || $_SESSION['role'] != "mahasiswa") {

    header("Location: ../index.php");
    exit;

}

$nama = $_SESSION['nama'];
$nim  = $_SESSION['nim'];

// ==========================
// Ambil Keyword
// ==========================

$keyword = "";

if(isset($_GET['keyword'])){

    $keyword = mysqli_real_escape_string($koneksi,$_GET['keyword']);

}

// ==========================
// Ambil Data Peminjaman
// ==========================

$query = mysqli_query($koneksi,"

SELECT

peminjaman.*,

barang.nama_barang

FROM peminjaman

JOIN barang

ON peminjaman.kode_barang = barang.kode_barang

WHERE

peminjaman.nim='$nim'

AND(

barang.nama_barang LIKE '%$keyword%'

OR peminjaman.kode_peminjaman LIKE '%$keyword%'

OR peminjaman.status LIKE '%$keyword%'

)

ORDER BY peminjaman.tanggal_pinjam DESC

");

?>
<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Peminjaman Saya</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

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

        <li>
            <a href="pengembalian.php">
                <i class="bi bi-arrow-repeat"></i>
                <span>Pengembalian</span>
            </a>
        </li>

        <li>
        <a href="riwayat.php">

                <i class="bi bi-clock-history"></i>

                <span>Riwayat</span>

            </a>

        </li>

        <li>

            <a href="profil.php">

                <i class="bi bi-person-circle"></i>

                <span>Profil</span>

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

<h3 class="mb-0">

Ajukan Peminjaman

</h3>

<small class="text-muted">

Selamat Datang,

<strong><?= $nama; ?></strong>

</small>

</div>

</div>

</nav>

<!-- CONTENT -->

<div class="content">
<!-- =========================================
            HEADER HALAMAN
========================================= -->

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>

        <h4 class="fw-bold text-primary">

            Peminjaman Saya

        </h4>

        <small class="text-muted">

            Daftar seluruh pengajuan peminjaman Anda.

        </small>

    </div>

    <div class="d-flex">

        <a href="barang.php" class="btn btn-primary me-2">

            <i class="bi bi-plus-circle"></i>

            Ajukan Baru

        </a>

        <form method="GET" class="d-flex">

            <input
                type="text"
                name="keyword"
                class="form-control me-2"
                placeholder="Cari..."
                value="<?= $keyword; ?>">

            <button
                class="btn btn-success"
                type="submit">

                <i class="bi bi-search"></i>

            </button>

        </form>

    </div>

</div>

<!-- =========================================
            TABEL PEMINJAMAN
========================================= -->

<div class="card-dashboard">

    <div class="table-responsive">

        <table class="table table-bordered table-hover align-middle">

            <thead class="table-light">

                <tr class="text-center">

                    <th width="60">No</th>

                    <th>Kode</th>

                    <th>Barang</th>

                    <th>Jumlah</th>

                    <th>Keterangan Admin</th>

                    <th>Tanggal Pinjam</th>

                    <th>Batas Kembali</th>

                    <th>Status</th>

                    <th>Denda</th>

                </tr>

            </thead>

            <tbody>

<?php

$no = 1;

while($data = mysqli_fetch_assoc($query)){
?>
<tr>

    <td class="text-center">
        <?= $no++; ?>
    </td>

    <td>
        <?= $data['kode_peminjaman']; ?>
    </td>

    <td>
        <?= $data['nama_barang']; ?>
    </td>

    <!-- Jumlah Disetujui -->
    <td class="text-center">
        <?= $data['jumlah_pinjam']; ?>
    </td>

    <!-- Keterangan Admin -->
    <td>
        <?= empty($data['keterangan_admin']) ? "-" : $data['keterangan_admin']; ?>
    </td>

    <td class="text-center">
        <?= date('d-m-Y', strtotime($data['tanggal_pinjam'])); ?>
    </td>

    <td class="text-center">
        <?= date('d-m-Y', strtotime($data['batas_pengembalian'])); ?>
    </td>

    <td class="text-center">

<?php

if($data['status']=="Menunggu Persetujuan"){

    echo "<span class='badge bg-warning text-dark'>
            Menunggu
          </span>";

}elseif($data['status']=="Disetujui"){

    echo "<span class='badge bg-info text-dark'>
            Disetujui
          </span>";

}elseif($data['status']=="Dipinjam"){

    echo "<span class='badge bg-primary'>
            Sedang Dipinjam
          </span>";

}elseif($data['status']=="Menunggu Verifikasi"){

    echo "<span class='badge bg-secondary'>
            Menunggu Verifikasi
          </span>";

}elseif($data['status']=="Dikembalikan"){

    echo "<span class='badge bg-success'>
            Dikembalikan
          </span>";

}elseif($data['status']=="Selesai"){

    echo "<span class='badge bg-success'>
            Selesai
          </span>";

}elseif($data['status']=="Ditolak"){

    echo "<span class='badge bg-danger'>
            Ditolak
          </span>";

}else{

    echo "<span class='badge bg-secondary'>
            ".$data['status']."
          </span>";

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
<!-- End Content -->

<!-- =========================================
                FOOTER
========================================= -->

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

</body>

</html>