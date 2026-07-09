<?php

session_start();
require '../koneksi.php';


// ============================
// CEK LOGIN
// ============================

if (!isset($_SESSION['login']) || $_SESSION['role'] != "admin") {

    header("Location: ../index.php");
    exit;

}


$username = $_SESSION['username'];


// ============================
// TOTAL MAHASISWA
// ============================

$queryMahasiswa = mysqli_query($koneksi,"
SELECT COUNT(*) AS total
FROM mahasiswa
");


$dataMahasiswa = mysqli_fetch_assoc($queryMahasiswa);


$totalMahasiswa = $dataMahasiswa['total'];



// ============================
// TOTAL BARANG
// ============================

$queryBarang = mysqli_query($koneksi,"
SELECT SUM(jumlah) AS total
FROM barang
");


$dataBarang = mysqli_fetch_assoc($queryBarang);


$totalBarang = $dataBarang['total'] ?? 0;



// ============================
// BARANG SEDANG DIPINJAM
// ============================

$queryDipinjam = mysqli_query($koneksi,"
SELECT
SUM(
    CASE
        WHEN jumlah_disetujui IS NULL OR jumlah_disetujui = 0
        THEN jumlah_pinjam
        ELSE jumlah_disetujui
    END
) AS total
FROM peminjaman
WHERE TRIM(status)='Disetujui'
   OR TRIM(status)='Dipinjam'

");


$dataDipinjam = mysqli_fetch_assoc($queryDipinjam);

$totalDipinjam = $dataDipinjam['total'] ?? 0;


$dataDipinjam = mysqli_fetch_assoc($queryDipinjam);


$totalDipinjam = $dataDipinjam['total'] ?? 0;



// ============================
// BARANG RUSAK / MAINTENANCE
// ============================

$queryRusak = mysqli_query($koneksi,"
SELECT COUNT(*) AS total
FROM maintenance
");


$dataRusak = mysqli_fetch_assoc($queryRusak);


$totalRusak = $dataRusak['total'] ?? 0;



// ============================
// GRAFIK PEMINJAMAN
// ============================


$grafik = array_fill(1,12,0);


$queryGrafik = mysqli_query($koneksi,"
SELECT

MONTH(tanggal_pinjam) AS bulan,

COUNT(*) AS jumlah

FROM peminjaman

GROUP BY MONTH(tanggal_pinjam)

ORDER BY bulan ASC

");



while($row=mysqli_fetch_assoc($queryGrafik)){


    $grafik[$row['bulan']] = $row['jumlah'];


}



$dataGrafik = array_values($grafik);



// ============================
// AKTIVITAS TERBARU
// ============================


$queryAktivitas = mysqli_query($koneksi,"
SELECT

kode_peminjaman,

status,

waktu_pengajuan

FROM peminjaman

ORDER BY waktu_pengajuan DESC

LIMIT 5

");


?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Dashboard Admin</title>

<!-- Bootstrap -->

<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<!-- Bootstrap Icons -->

<link
rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<!-- Google Font -->

<link
href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
rel="stylesheet">

<!-- CSS -->

<link
rel="stylesheet"
href="../assets/css/dashboard.css">

</head>

<body>

<div class="wrapper">

<!-- ===========================
SIDEBAR
=========================== -->

<aside class="sidebar">

<div class="logo-area">

<img src="../assets/logo UIN.png"
class="logo">

<h4>SI ASET</h4>

<small>Jurusan Sistem Informasi</small>

</div>

<ul class="menu">

<li class="active">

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

<li>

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

<!-- ===========================
MAIN CONTENT
=========================== -->

<div class="main-content">

<!-- NAVBAR -->

<nav class="navbar navbar-expand-lg">

<div class="container-fluid">

<div>

<h3 class="mb-0">

Dashboard

</h3>

<small class="text-muted">

Selamat Datang,

<b><?= $username ?></b>

</small>

</div>

<div class="dropdown">

<button
class="btn btn-light dropdown-toggle"
data-bs-toggle="dropdown">

<i class="bi bi-person-circle"></i>

<?= $username ?>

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

    <!-- Total Mahasiswa -->
    <div class="col-lg-3 col-md-6 mb-4">

        <div class="card-dashboard mahasiswa">

            <div>

                <h6>Total Mahasiswa</h6>

                <h2><?= $totalMahasiswa; ?></h2>

            </div>

            <div class="icon">

                <i class="bi bi-people-fill"></i>

            </div>

        </div>

    </div>

    <!-- Total Barang -->
    <div class="col-lg-3 col-md-6 mb-4">

        <div class="card-dashboard barang">

            <div>

                <h6>Total Barang</h6>

                <h2><?= $totalBarang; ?></h2>

            </div>

            <div class="icon">

                <i class="bi bi-box-seam-fill"></i>

            </div>

        </div>

    </div>

    <!-- Barang Sedang Dipinjam -->
    <div class="col-lg-3 col-md-6 mb-4">

        <div class="card-dashboard pinjam">

            <div>

                <h6>Sedang Dipinjam</h6>

                <h2><?= $totalDipinjam; ?></h2>

            </div>

            <div class="icon">

                <i class="bi bi-arrow-left-right"></i>

            </div>

        </div>

    </div>

    <!-- Barang Maintenance -->
    <div class="col-lg-3 col-md-6 mb-4">

        <div class="card-dashboard rusak">

            <div>

                <h6>Barang Maintenance</h6>

                <h2><?= $totalRusak; ?></h2>

            </div>

            <div class="icon">

                <i class="bi bi-tools"></i>

            </div>

        </div>

    </div>

</div>

<!-- ==========================
     GRAFIK
========================== -->

<div class="card-dashboard mb-4">

    <h5 class="mb-4">

        <i class="bi bi-bar-chart-fill me-2"></i>

        Grafik Peminjaman Barang

    </h5>

    <div class="chart-container">
    <canvas id="grafikPeminjaman"></canvas>
    </div>
</div>

<!-- ==========================
     AKTIVITAS
========================== -->

<div class="card-dashboard">

    <h5 class="mb-4">

        <i class="bi bi-clock-history me-2"></i>

        Aktivitas Terbaru

    </h5>

    <div class="table-responsive">

        <table class="table table-hover align-middle">

            <thead>

                <tr>

                    <th>Kode</th>

                    <th>Status</th>

                    <th>Tanggal</th>

                </tr>

            </thead>

            <tbody>

            <?php

            if(mysqli_num_rows($queryAktivitas)>0){

                while($a=mysqli_fetch_assoc($queryAktivitas)){

            ?>

                <tr>

                    <td><?= $a['kode_peminjaman']; ?></td>

                    <td>

                    <?php

                    if($a['status']=="Menunggu Persetujuan"){

                        echo "<span class='badge bg-warning text-dark'>Menunggu</span>";

                    }elseif($a['status']=="Disetujui"){

                        echo "<span class='badge bg-info text-dark'>Disetujui</span>";

                    }elseif($a['status']=="Dipinjam"){

                        echo "<span class='badge bg-primary'>Dipinjam</span>";

                    }elseif($a['status']=="Dikembalikan"){

                        echo "<span class='badge bg-success'>Dikembalikan</span>";

                    }elseif($a['status']=="Ditolak"){

                        echo "<span class='badge bg-danger'>Ditolak</span>";

                    }

                    ?>

                    </td>

                    <td>

                        <?= date('d-m-Y H:i',strtotime($a['waktu_pengajuan'])); ?>

                    </td>

                </tr>

            <?php

                }

            }else{

            ?>

                <tr>

                    <td colspan="3" class="text-center">

                        Belum ada aktivitas.

                    </td>

                </tr>

            <?php

            }

            ?>

            </tbody>

        </table>

    </div>

</div>
<!-- END CONTENT -->

<!-- ==========================================
     FOOTER
========================================== -->

<footer class="footer">

    <div class="container-fluid">

        <div class="row align-items-center">

            <div class="col-md-6 text-md-start text-center">

                © <?= date('Y'); ?> Sistem Informasi Aset & Inventaris Barang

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


<!-- ==========================================
     JAVASCRIPT
========================================== -->

<!-- Bootstrap -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

const ctx = document.getElementById('grafikPeminjaman');

if(ctx){

new Chart(ctx,{

type:'bar',

data:{

labels:[

'Jan',

'Feb',

'Mar',

'Apr',

'Mei',

'Jun',

'Jul',

'Agu',

'Sep',

'Okt',

'Nov',

'Des'

],

datasets:[{

label:'Jumlah Peminjaman',

data:<?= json_encode($dataGrafik); ?>,

borderWidth:1

}]

},

options:{

responsive:true,

maintainAspectRatio:false,

scales:{

y:{

beginAtZero:true,

ticks:{

precision:0

}

}

}

}

});

}

</script>
</body>

</html>