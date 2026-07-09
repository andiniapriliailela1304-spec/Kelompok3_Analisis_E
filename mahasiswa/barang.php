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
$nim = $_SESSION['nim'];

// ==========================
// Ambil Keyword
// ==========================

$keyword = "";

if(isset($_GET['keyword'])){

    $keyword = mysqli_real_escape_string($koneksi, $_GET['keyword']);

}

// ==========================
// Ambil Data Barang
// ==========================

$query = mysqli_query($koneksi, "

SELECT

barang.*,

kategori_barang.nama_kategori

FROM barang

JOIN kategori_barang

ON barang.kode_kategori = kategori_barang.kode_kategori

WHERE

barang.kode_barang LIKE '%$keyword%'

OR barang.nama_barang LIKE '%$keyword%'

OR kategori_barang.nama_kategori LIKE '%$keyword%'

OR barang.merk LIKE '%$keyword%'

OR barang.lokasi LIKE '%$keyword%'

ORDER BY barang.kode_barang ASC

");

?>

<!DOCTYPE html>

<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Data Barang</title>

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

    <!-- Data Barang -->
    <li class="active">
        <a href="barang.php">
            <i class="bi bi-box-seam-fill"></i>
            <span>Data Barang</span>
        </a>
    </li>

    <!-- Peminjaman -->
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

<!-- =========================================
            MAIN CONTENT
========================================= -->

<div class="main-content">

    <!-- Navbar -->

    <nav class="navbar navbar-expand-lg bg-white shadow-sm">

        <div class="container-fluid">

            <div>

                <h3 class="mb-0">

                    Data Barang

                </h3>

                <small class="text-muted">

                    Selamat Datang,

                    <strong><?= $nama; ?></strong>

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

            Data Barang

        </h4>

        <small class="text-muted">

            Daftar barang yang dapat dipinjam.

        </small>

    </div>

    <div class="d-flex justify-content-between align-items-center mb-3">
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

            <thead>

                <tr class="text-center">

                    <th>No</th>

                    <th>Foto</th>

                    <th>Kode</th>

                    <th>Nama Barang</th>

                    <th>Kategori</th>

                    <th>Merk</th>

                    <th>Lokasi</th>

                    <th>Jumlah</th>

                    <th>Kondisi</th>

                    <th>Status</th>

                    <th width="160">Aksi</th>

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

                    <td class="text-center">

                        <?php

                        if($data['foto']==""){

                        ?>

                            <img src="../assets/img/no-image.png"

                                 width="70"

                                 class="img-thumbnail">

                        <?php

                        }else{

                        ?>

                            <img src="../assets/img_barang/<?= $data['foto']; ?>"

                                 width="70"

                                 class="img-thumbnail">

                        <?php

                        }

                        ?>

                    </td>

                    <td>

                        <?= $data['kode_barang']; ?>

                    </td>

                    <td>

                        <?= $data['nama_barang']; ?>

                    </td>

                    <td>

                        <?= $data['nama_kategori']; ?>

                    </td>

                    <td>

                        <?= $data['merk']; ?>

                    </td>

                    <td>

                        <?= $data['lokasi']; ?>

                    </td>

                    <td class="text-center">

                        <?= $data['jumlah']; ?>

                    </td>

                    <td class="text-center">

                        <span class="badge bg-success">

                            <?= $data['kondisi']; ?>

                        </span>

                    </td>

                    <td class="text-center">

                        <?php

                        if($data['status']=="Tersedia"){

                            echo "<span class='badge bg-primary'>Tersedia</span>";

                        }elseif($data['status']=="Dipinjam"){

                            echo "<span class='badge bg-warning text-dark'>Dipinjam</span>";

                        }else{

                            echo "<span class='badge bg-danger'>Maintenance</span>";

                        }

                        ?>

                    </td>

                    <td class="text-center">

<?php

if($data['status']=="Tersedia" && $data['jumlah'] > 0){

?>

<a href="peminjaman_tambah.php?kode=<?= $data['kode_barang']; ?>"
class="btn btn-primary btn-sm">

    <i class="bi bi-plus-circle"></i>
    Ajukan

</a>

<?php

}elseif($data['jumlah'] <= 0){

?>

<span class="badge bg-danger">

    Stok Habis

</span>

<?php

}else{

?>

<span class="badge bg-secondary">

    Tidak Tersedia

</span>

<?php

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

<!-- Chart JS -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<!-- Dashboard JS -->
<script src="../assets/js/dashboard.js"></script>

</body>
</html>