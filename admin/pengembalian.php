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
// Pencarian
// ==========================

$keyword = "";

if(isset($_GET['keyword'])){

    $keyword = mysqli_real_escape_string($koneksi,$_GET['keyword']);

}

// ==========================
// Ambil Data Pengembalian
// ==========================

$query = mysqli_query($koneksi,"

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

WHERE

peminjaman.status='Menunggu Verifikasi'

AND

(

mahasiswa.nama LIKE '%$keyword%'

OR barang.nama_barang LIKE '%$keyword%'

OR peminjaman.kode_peminjaman LIKE '%$keyword%'

)

ORDER BY peminjaman.waktu_pengajuan DESC

");

?>

<!DOCTYPE html>

<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Verifikasi Pengembalian</title>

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

        <li class="active">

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

<!-- NAVBAR -->

<nav class="navbar navbar-expand-lg bg-white shadow-sm">

    <div class="container-fluid">

        <div>

            <h3 class="mb-0">

                Verifikasi Pengembalian

            </h3>

            <small class="text-muted">

                Selamat Datang,

                <strong><?= $username; ?></strong>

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

            Data Pengembalian Barang

        </h4>

        <small class="text-muted">

            Daftar pengajuan pengembalian dari mahasiswa.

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
                placeholder="Cari..."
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

                    <th>Mahasiswa</th>

                    <th>Barang</th>

                    <th>Jumlah</th>

                    <th>Foto</th>

                    <th>Catatan</th>

                    <th>Status</th>

                    <th>Aksi</th>

                </tr>

            </thead>

            <tbody>

            <?php

            $no = 1;

            $modalData = [];

            while($data = mysqli_fetch_assoc($query)){

                $modalData[] = $data;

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
                    <?= $data['jumlah_disetujui'] ?? $data['jumlah_pinjam']; ?>
                </td>

                <td class="text-center">

                    <?php if(!empty($data['foto_pengembalian'])){ ?>

                        <button
                        class="btn btn-info btn-sm"
                        data-bs-toggle="modal"
                        data-bs-target="#foto<?= $data['kode_peminjaman']; ?>">

                            <i class="bi bi-image"></i>

                            Lihat

                        </button>

                    <?php }else{ ?>

                        <span class="text-danger">

                            Belum Ada

                        </span>

                    <?php } ?>

                </td>

                <td>

                    <?= empty($data['catatan_pengembalian']) ? "-" : $data['catatan_pengembalian']; ?>

                </td>

                <td class="text-center">

                    <span class="badge bg-warning text-dark">

                        <?= $data['status']; ?>

                    </span>

                </td>

<td class="text-center">

                    <div class="d-flex flex-column gap-2">

                        <a
                        href="pengembalian_verifikasi.php?kode=<?= $data['kode_peminjaman']; ?>&aman=1"
                        class="btn btn-success btn-sm"
                        onclick="return confirm('Verifikasi pengembalian barang aman?')">

                            <i class="bi bi-check-circle"></i>

                            Verifikasi Aman

                        </a>

                        <a
                        href="pengembalian_verifikasi.php?kode=<?= $data['kode_peminjaman']; ?>&denda=1"
                        class="btn btn-warning btn-sm"
                        onclick="return confirm('Verifikasi dengan denda (rusak/telat)?')">

                            <i class="bi bi-exclamation-triangle"></i>

                            Verifikasi + Denda

                        </a>

                    </div>

                </td>

            </tr>

            <?php } ?>

            </tbody>

        </table>

    </div>

</div>
</div>

<?php if(!empty($modalData)){ ?>
    <?php foreach($modalData as $d){ ?>
        <?php if(!empty($d['foto_pengembalian'])){ ?>
            <div class="modal fade" id="foto<?= $d['kode_peminjaman']; ?>" tabindex="-1">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header bg-primary text-white">
                            <h5 class="modal-title">Foto Pengembalian Barang</h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body text-center">
                            <img
                                src="../assets/upload/pengembalian/<?= $d['foto_pengembalian']; ?>"
                                class="img-fluid rounded shadow mb-3">

                            <table class="table table-bordered">
                                <tr>
                                    <th width="200">Mahasiswa</th>
                                    <td><?= $d['nama']; ?></td>
                                </tr>
                                <tr>
                                    <th>Barang</th>
                                    <td><?= $d['nama_barang']; ?></td>
                                </tr>
                                <tr>
                                    <th>Jumlah</th>
                                    <td><?= $d['jumlah_disetujui'] ?? $d['jumlah_pinjam']; ?></td>
                                </tr>
                                <tr>
                                    <th>Catatan</th>
                                    <td><?= empty($d['catatan_pengembalian']) ? "-" : $d['catatan_pengembalian']; ?></td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        <?php } ?>
    <?php } ?>
<?php } ?>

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