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
// Ambil Data Barang
// ==========================

$kode = $_GET['kode'];

$dataBarang = mysqli_query($koneksi, "
SELECT *
FROM barang
WHERE kode_barang='$kode'
");

$data = mysqli_fetch_assoc($dataBarang);

// ==========================
// Ambil Data Kategori
// ==========================

$kategori = mysqli_query($koneksi, "
SELECT *
FROM kategori_barang
ORDER BY nama_kategori ASC
");

// ==========================
// Proses Update
// ==========================

if(isset($_POST['update'])){

    $kode_kategori = mysqli_real_escape_string($koneksi,$_POST['kode_kategori']);
    $nama_barang   = mysqli_real_escape_string($koneksi,$_POST['nama_barang']);
    $merk          = mysqli_real_escape_string($koneksi,$_POST['merk']);
    $spesifikasi   = mysqli_real_escape_string($koneksi,$_POST['spesifikasi']);
    $jumlah        = mysqli_real_escape_string($koneksi,$_POST['jumlah']);
    $kondisi       = mysqli_real_escape_string($koneksi,$_POST['kondisi']);
    $lokasi        = mysqli_real_escape_string($koneksi,$_POST['lokasi']);

    // ==========================
    // Upload Foto Baru
    // ==========================

    $foto = $data['foto'];

    if($_FILES['foto']['name']!=""){

        if($foto!="" && file_exists("../assets/img_barang/".$foto)){

            unlink("../assets/img_barang/".$foto);

        }

        $namaFile = $_FILES['foto']['name'];

        $tmp = $_FILES['foto']['tmp_name'];

        $ext = strtolower(pathinfo($namaFile, PATHINFO_EXTENSION));

        $namaBaru = time().".".$ext;

        move_uploaded_file($tmp,"../assets/img_barang/".$namaBaru);

        $foto = $namaBaru;

    }

    // ==========================
    // Update Database
    // ==========================

    $update = mysqli_query($koneksi, "

    UPDATE barang SET

    kode_kategori='$kode_kategori',

    nama_barang='$nama_barang',

    merk='$merk',

    spesifikasi='$spesifikasi',

    jumlah='$jumlah',

    lokasi='$lokasi',

    foto='$foto'

    WHERE kode_barang='$kode'

    ");

    if($update){

        echo "

        <script>

        alert('Data berhasil diubah');

        window.location='barang.php';

        </script>

        ";

    }else{

        echo "

        <script>

        alert('Data gagal diubah');

        </script>

        ";

    }

}

?>
<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Data Barang</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Dashboard CSS -->
    <link rel="stylesheet" href="../assets/css/dashboard.css">

</head>

<body>

<div class="wrapper">

    <!-- =========================
            SIDEBAR
    ========================== -->

    <aside class="sidebar">

        <div class="logo-area">

            <img src="../assets/logo UIN.png" class="logo" alt="Logo">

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

            <li class="active">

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

    <!-- =========================
            MAIN CONTENT
    ========================== -->

    <div class="main-content">

        <!-- Navbar -->

        <nav class="navbar navbar-expand-lg bg-white shadow-sm">

            <div class="container-fluid">

                <div>

                    <h3 class="mb-0">

                        Edit Data Barang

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
<div class="card-dashboard">

    <div class="card-header bg-warning text-dark">

        <h5 class="mb-0">

            <i class="bi bi-pencil-square"></i>

            Form Edit Barang

        </h5>

    </div>

    <div class="card-body">

        <form action="" method="POST" enctype="multipart/form-data">

            <div class="row">

                <!-- Kode Barang -->
                <div class="col-md-6 mb-3">

                    <label class="form-label">Kode Barang</label>

                    <input type="text"
                           class="form-control"
                           value="<?= $data['kode_barang']; ?>"
                           readonly>

                </div>

                <!-- Nama Barang -->
                <div class="col-md-6 mb-3">

                    <label class="form-label">Nama Barang</label>

                    <input type="text"
                           name="nama_barang"
                           class="form-control"
                           value="<?= $data['nama_barang']; ?>"
                           required>

                </div>

                <!-- Kategori -->
                <div class="col-md-6 mb-3">

                    <label class="form-label">Kategori Barang</label>

                    <select name="kode_kategori"
                            class="form-select"
                            required>

                        <?php while($k=mysqli_fetch_assoc($kategori)){ ?>

                            <option
                                value="<?= $k['kode_kategori']; ?>"

                                <?= ($data['kode_kategori']==$k['kode_kategori']) ? "selected" : ""; ?>>

                                <?= $k['nama_kategori']; ?>

                            </option>

                        <?php } ?>

                    </select>

                </div>

                <!-- Merk -->
                <div class="col-md-6 mb-3">

                    <label class="form-label">Merk</label>

                    <input type="text"
                           name="merk"
                           class="form-control"
                           value="<?= $data['merk']; ?>">

                </div>

                <!-- Jumlah -->
                <div class="col-md-6 mb-3">

                    <label class="form-label">Jumlah</label>

                    <input type="number"
                           name="jumlah"
                           class="form-control"
                           value="<?= $data['jumlah']; ?>"
                           required>

                </div>

                <!-- Lokasi -->
                <div class="col-md-6 mb-3">

                    <label class="form-label">Lokasi</label>

                    <input type="text"
                           name="lokasi"
                           class="form-control"
                           value="<?= $data['lokasi']; ?>"
                           required>

                </div>

                <!-- Kondisi -->
                <div class="col-md-6 mb-3">

                    <label class="form-label">Kondisi</label>

                    <select name="kondisi"
                            class="form-select"
                            required>

                        <option value="Baik"
                        <?= $data['kondisi']=="Baik" ? "selected" : ""; ?>>
                        Baik
                        </option>

                        <option value="Rusak Ringan"
                        <?= $data['kondisi']=="Rusak Ringan" ? "selected" : ""; ?>>
                        Rusak Ringan
                        </option>

                        <option value="Rusak Berat"
                        <?= $data['kondisi']=="Rusak Berat" ? "selected" : ""; ?>>
                        Rusak Berat
                        </option>

                    </select>

                </div>

                <!-- Spesifikasi -->
                <div class="col-md-12 mb-3">

                    <label class="form-label">Spesifikasi</label>

                    <textarea name="spesifikasi"
                              class="form-control"
                              rows="4"><?= $data['spesifikasi']; ?></textarea>

                </div>

                <!-- Foto Lama -->
                <div class="col-md-6 mb-3">

                    <label class="form-label">

                        Foto Saat Ini

                    </label>

                    <br>

                    <?php if($data['foto']!=""){ ?>

                        <img src="../assets/img_barang/<?= $data['foto']; ?>"

                             class="img-thumbnail"

                             width="180">

                    <?php }else{ ?>

                        <p class="text-muted">

                            Belum ada foto

                        </p>

                    <?php } ?>

                </div>

                <!-- Upload Foto -->
                <div class="col-md-6 mb-3">

                    <label class="form-label">

                        Ganti Foto (Opsional)

                    </label>

                    <input type="file"
                           name="foto"
                           class="form-control"
                           accept="image/*">

                    <small class="text-muted">

                        Kosongkan jika tidak ingin mengganti foto.

                    </small>

                </div>

            </div>

            <hr>

            <button type="submit"
                    name="update"
                    class="btn btn-warning">

                <i class="bi bi-save"></i>

                Update

            </button>

            <a href="barang.php"
               class="btn btn-secondary">

                <i class="bi bi-arrow-left"></i>

                Kembali

            </a>

        </form>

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

<!-- Preview Foto -->
<script>

const inputFoto = document.querySelector('input[name="foto"]');

if(inputFoto){

    inputFoto.addEventListener('change', function(){

        const file = this.files[0];

        if(file){

            const reader = new FileReader();

            reader.onload = function(e){

                let preview = document.getElementById('previewFotoBaru');

                if(!preview){

                    preview = document.createElement('img');

                    preview.id = 'previewFotoBaru';

                    preview.className = 'img-thumbnail mt-3';

                    preview.style.maxWidth = '180px';

                    inputFoto.parentNode.appendChild(preview);

                }

                preview.src = e.target.result;

            }

            reader.readAsDataURL(file);

        }

    });

}

</script>

</body>
</html>