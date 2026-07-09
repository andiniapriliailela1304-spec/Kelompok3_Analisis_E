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
// Ambil Data Peminjaman
// ==========================

$query = mysqli_query($koneksi, "

SELECT

peminjaman.*,
mahasiswa.nama,
barang.nama_barang,
barang.merk

FROM peminjaman

INNER JOIN mahasiswa
ON peminjaman.nim = mahasiswa.nim

INNER JOIN barang
ON peminjaman.kode_barang = barang.kode_barang

ORDER BY peminjaman.tanggal_pinjam DESC

");
?>

<!DOCTYPE html>

<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Data Pinjam</title>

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

        <li>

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

        <li class="active">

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

                    Data Pinjam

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

            Data Pinjam

        </h4>

        <small class="text-muted">

            Daftar seluruh pengajuan peminjaman barang.

        </small>

    </div>

    <div class="d-flex justify-content-between align-items-center mb-3">
    <a href="barang_tambah.php" class="btn btn-primary">

        <i class="bi bi-plus-circle"></i>

        Tambah Barang

    </a>
    <form method="GET" class="d-flex">

        <input
            type="text"
            name="keyword"
            class="form-control me-2"
            placeholder="Cari barang..."
            value="<?= isset($_GET['keyword']) ? $_GET['keyword'] : ''; ?>">

        <button class="btn btn-success" type="submit">

            <i class="bi bi-search"></i>

        </button>

    </form>

</div>
</div>

<!-- =========================================
            TABEL BARANG
========================================= -->

<div class="card-dashboard">

    <div class="table-responsive">

        <table class="table table-bordered table-hover align-middle">

            <thead class="table-primary">

<tr class="text-center">

<th>No</th>

<th>Kode Peminjaman</th>

<th>Mahasiswa</th>

<th>Barang</th>

<th>Jumlah</th>

<th>Waktu Pengajuan</th>

<th>Tanggal Pinjam</th>

<th>Batas Pengembalian</th>

<th>Status</th>

<th>Aksi</th>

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
        <strong><?= $data['nama']; ?></strong><br>
        <small><?= $data['nim']; ?></small>
    </td>

    <td>
        <strong><?= $data['nama_barang']; ?></strong><br>
        <small><?= $data['merk']; ?></small>
    </td>

    <td class="text-center">
        <?= $data['jumlah_pinjam']; ?>
    </td>

    <td class="text-center">
        <?= date('d-m-Y H:i:s', strtotime($data['waktu_pengajuan'])); ?>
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

            echo "<span class='badge bg-warning text-dark'>Menunggu</span>";

        }elseif($data['status']=="Disetujui"){

            echo "<span class='badge bg-info text-dark'>Disetujui</span>";

        }elseif($data['status']=="Dipinjam"){

            echo "<span class='badge bg-primary'>Dipinjam</span>";

        }elseif($data['status']=="Dikembalikan"){

            echo "<span class='badge bg-success'>Dikembalikan</span>";

        }elseif($data['status']=="Ditolak"){

            echo "<span class='badge bg-danger'>Ditolak</span>";

        }else{

            echo "<span class='badge bg-secondary'>{$data['status']}</span>";

        }

    ?>


    </td>

    <td class="text-center">

        <?php if($data['status']=="Menunggu Persetujuan"){ ?>
            <a href="peminjaman_edit.php?kode=<?= $data['kode_peminjaman']; ?>"
                class="btn btn-warning btn-sm mb-1">
                 <i class="bi bi-pencil-square"></i>
                 Edit
            </a>
            <a href="peminjaman_setujui.php?kode=<?= $data['kode_peminjaman']; ?>"
               class="btn btn-success btn-sm mb-1">
                <i class="bi bi-check-circle"></i>
                Setujui
            </a>

            <a href="peminjaman_tolak.php?kode=<?= $data['kode_peminjaman']; ?>"
               class="btn btn-danger btn-sm">
                <i class="bi bi-x-circle"></i>
                Tolak
            </a>

        <?php }else{ ?>

            -

        <?php } ?>

    </td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>

</div>

<footer class="footer">

    <div class="container-fluid">

        <div class="d-flex justify-content-between align-items-center">

            <div>
                © <?= date('Y'); ?> Sistem Informasi Aset & Inventaris Barang
            </div>

            <div>
                Jurusan Sistem Informasi | UIN Alauddin Makassar
            </div>

        </div>

    </div>

</footer>

</div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>