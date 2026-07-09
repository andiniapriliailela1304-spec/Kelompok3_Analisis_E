<?php

session_start();
require '../koneksi.php';

// =============================
// Validasi Method
// =============================

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: barang.php");
    exit;
}

// =============================
// Cek Login
// =============================

if (!isset($_SESSION['login']) || $_SESSION['role'] != "mahasiswa") {
    header("Location: ../index.php");
    exit;
}

// =============================
// Ambil Data Form (dengan safety)
// =============================

$required = ['nim', 'kode_barang', 'jumlah_pinjam', 'tujuan', 'penanggung_jawab'];
foreach ($required as $key) {
    if (!isset($_POST[$key]) || trim((string)$_POST[$key]) === '') {
        echo "<script>
        alert('Form tidak lengkap!');
        window.location='peminjaman.php';
        </script>";
        exit;
    }
}

$nim = trim((string)$_POST['nim']);
$kode_barang = trim((string)$_POST['kode_barang']);
$jumlah_pinjam = (int) $_POST['jumlah_pinjam'];
$tujuan = mysqli_real_escape_string($koneksi, (string)$_POST['tujuan']);
$penanggung_jawab = mysqli_real_escape_string($koneksi, (string)$_POST['penanggung_jawab']);

if ($jumlah_pinjam < 1) {
    echo "<script>
    alert('Jumlah pinjam minimal 1!');
    window.location='barang.php';
    </script>";
    exit;
}

$tanggal_pinjam = date("Y-m-d");
$batas_pengembalian = date("Y-m-d", strtotime("+7 days"));

$status = "Menunggu Persetujuan";
$denda = 0;


// =============================
// Cek Data Barang
// =============================

$queryBarang = mysqli_query($koneksi,"
SELECT *
FROM barang
WHERE kode_barang='$kode_barang'
");

$dataBarang = mysqli_fetch_assoc($queryBarang);

if(!$dataBarang){

    echo "<script>
    alert('Barang tidak ditemukan!');
    window.location='barang.php';
    </script>";
    exit;

}
if($dataBarang['jumlah'] <= 0){

    echo "<script>
    alert('Stok barang sudah habis!');
    window.location='barang.php';
    </script>";
    exit;

}

// =============================
// Validasi Jumlah Pinjam
// =============================

if($jumlah_pinjam > $dataBarang['jumlah']){

    echo "<script>
    alert('Jumlah pinjam melebihi stok!');
    window.location='barang.php';
    </script>";
    exit;

}

// =============================
// Generate Kode Peminjaman
// Format : PJM001
// =============================

$queryKode = mysqli_query($koneksi,"
SELECT MAX(kode_peminjaman) AS kode
FROM peminjaman
");

$dataKode = mysqli_fetch_assoc($queryKode);

if($dataKode['kode']==""){

    $kode_peminjaman = "PJM001";

}else{

    $angka = substr($dataKode['kode'],3);

    $angka++;

    $kode_peminjaman = "PJM".str_pad($angka,3,"0",STR_PAD_LEFT);

}

// =============================
// Simpan Data
// =============================

$simpan = mysqli_query($koneksi,"

INSERT INTO peminjaman(

kode_peminjaman,
nim,
kode_barang,
jumlah_pinjam,
tujuan,
penanggung_jawab,
tanggal_pinjam,
batas_pengembalian,
tanggal_pengembalian,
status,
denda

)

VALUES(

'$kode_peminjaman',
'$nim',
'$kode_barang',
'$jumlah_pinjam',
'$tujuan',
'$penanggung_jawab',
'$tanggal_pinjam',
'$batas_pengembalian',
NULL,
'$status',
'$denda'

)

");


// =============================
// Berhasil
// =============================

if($simpan){

    echo "<script>

    alert('Pengajuan peminjaman berhasil!');

    window.location='peminjaman.php';

    </script>";

}else{

    echo "<script>

    alert('Pengajuan gagal!');

    window.location='barang.php';

    </script>";

}

?>