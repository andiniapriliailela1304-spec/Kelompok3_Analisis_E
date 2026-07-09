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
// Pencarian
// ==========================

$keyword = "";

if(isset($_GET['keyword'])){

    $keyword = mysqli_real_escape_string($koneksi,$_GET['keyword']);

}

// ==========================
// Data Pengembalian
// ==========================

$query = mysqli_query($koneksi,"

SELECT

peminjaman.*,

barang.nama_barang,

barang.merk

FROM peminjaman

INNER JOIN barang
ON peminjaman.kode_barang = barang.kode_barang

WHERE

peminjaman.nim='$nim'

AND

(

peminjaman.status='Disetujui'

OR

peminjaman.status='Dipinjam'

)

AND

(

barang.nama_barang LIKE '%$keyword%'

OR

peminjaman.kode_peminjaman LIKE '%$keyword%'

)

ORDER BY peminjaman.tanggal_pinjam DESC

");

?>

<!DOCTYPE html>

<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Pengembalian Barang</title>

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

        <li>

            <a href="peminjaman.php">

                <i class="bi bi-arrow-left-right"></i>

                <span>Ajukan Peminjaman</span>

            </a>

        </li>

        <li class="active">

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

<!-- NAVBAR -->

<nav class="navbar navbar-expand-lg bg-white shadow-sm">

    <div class="container-fluid">

        <div>

            <h3 class="mb-0">

                Pengembalian Barang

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

<!-- ==========================
        HEADER
========================== -->

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>

        <h4 class="fw-bold text-primary">

            Pengembalian Barang

        </h4>

        <small class="text-muted">

            Daftar barang yang dapat Anda kembalikan.

        </small>

    </div>

    <div class="d-flex">

        <a href="pengembalian.php" class="btn btn-secondary me-2">

            <i class="bi bi-arrow-clockwise"></i>

            Refresh

        </a>

        <form method="GET" class="d-flex">

            <input
            type="text"
            name="keyword"
            class="form-control me-2"
            placeholder="Cari Barang..."
            value="<?= $keyword; ?>">

            <button
            type="submit"
            class="btn btn-success">

                <i class="bi bi-search"></i>

            </button>

        </form>

    </div>

</div>
<!-- =========================================
            TABEL PENGEMBALIAN
========================================= -->

<div class="card-dashboard">

    <div class="table-responsive">

        <table class="table table-bordered table-hover align-middle">

            <thead class="table-primary">

                <tr class="text-center">

                    <th>No</th>

                    <th>Kode</th>

                    <th>Barang</th>

                    <th>Jumlah</th>

                    <th>Tanggal Pinjam</th>

                    <th>Status</th>

                    <th>Aksi</th>

                </tr>

            </thead>

            <tbody>

            <?php

            $no = 1;

            while($data=mysqli_fetch_assoc($query)){

            ?>

                <tr>

                    <td class="text-center">

                        <?= $no++; ?>

                    </td>

                    <td>

                        <?= $data['kode_peminjaman']; ?>

                    </td>

                    <td>

                        <strong><?= $data['nama_barang']; ?></strong>

                        <br>

                        <small><?= $data['merk']; ?></small>

                    </td>

                    <td class="text-center">

                        <?= $data['jumlah_disetujui'] ?? $data['jumlah_pinjam']; ?>

                    </td>

                    <td class="text-center">

                        <?= date('d-m-Y',strtotime($data['tanggal_pinjam'])); ?>

                    </td>

                    <td class="text-center">

                        <span class="badge bg-info">

                            <?= $data['status']; ?>

                        </span>

                    </td>

                    <td class="text-center">

                        <button
                        class="btn btn-success btn-sm"
                        data-bs-toggle="modal"
                        data-bs-target="#modal<?= $data['kode_peminjaman']; ?>">

                            <i class="bi bi-arrow-repeat"></i>

                            Kembalikan

                        </button>

                    </td>

                </tr>



<!-- ===============================
        MODAL PENGEMBALIAN
================================ -->

<div
class="modal fade"
id="modal<?= $data['kode_peminjaman']; ?>"
tabindex="-1">

<div class="modal-dialog modal-lg">

<div class="modal-content">

<form
action="pengembalian_proses.php"
method="POST"
enctype="multipart/form-data">

<div class="modal-header bg-success text-white">

<h5 class="modal-title">

Ajukan Pengembalian Barang

</h5>

<button
type="button"
class="btn-close"
data-bs-dismiss="modal"></button>

</div>

<div class="modal-body">

<input
type="hidden"
name="kode_peminjaman"
value="<?= $data['kode_peminjaman']; ?>">

<div class="mb-3">

<label class="form-label">

Kode Peminjaman

</label>

<input
type="text"
class="form-control"
value="<?= $data['kode_peminjaman']; ?>"
readonly>

</div>

<div class="mb-3">

<label class="form-label">

Barang

</label>

<input
type="text"
class="form-control"
value="<?= $data['nama_barang']; ?>"
readonly>

</div>

<div class="mb-3">

<label class="form-label">

Jumlah

</label>

<input
type="text"
class="form-control"
value="<?= $data['jumlah_disetujui'] ?? $data['jumlah_pinjam']; ?> Unit"
readonly>

</div>

<div class="mb-3">

<label class="form-label">

Upload Foto Bersama Barang

</label>

<input
type="file"
name="foto_pengembalian"
class="form-control"
accept="image/*"
required>

<small class="text-muted">

Format JPG, JPEG atau PNG.

</small>

</div>

<div class="mb-3">

<label class="form-label">

Catatan Pengembalian

</label>

<textarea
name="catatan_pengembalian"
rows="4"
class="form-control"
placeholder="Contoh : Barang dikembalikan dalam keadaan baik."></textarea>

</div>

</div>

<div class="modal-footer">

<button
type="button"
class="btn btn-secondary"
data-bs-dismiss="modal">

Batal

</button>

<button
type="submit"
class="btn btn-success">

<i class="bi bi-upload"></i>

Ajukan Pengembalian

</button>

</div>

</form>

</div>

</div>

</div>

<?php } ?>

            </tbody>

        </table>

    </div>

</div>
</div>
<!-- End Content -->

<!-- ==========================
        FOOTER
========================== -->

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
