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

// ==========================
// Cek Kode
// ==========================

if(!isset($_GET['kode'])){
    header("Location: peminjaman.php");
    exit;
}

$kode = $_GET['kode'];

// Jika di halaman ada tombol langsung (tanpa edit), pastikan jumlah_disetujui terisi.
// Ambil nilai default = jumlah_pinjam kalau belum ada.
// Ini mencegah admin harus klik edit terlebih dahulu.


// ==========================
// Ambil Data Peminjaman
// ==========================

$queryPinjam = mysqli_query($koneksi,"
SELECT *
FROM peminjaman
WHERE kode_peminjaman='$kode'
");

$dataPinjam = mysqli_fetch_assoc($queryPinjam);

if(!$dataPinjam){

    die("Data peminjaman tidak ditemukan.");

}

// ==========================
// Ambil Data Barang
// ==========================

$queryBarang = mysqli_query($koneksi,"
SELECT *
FROM barang
WHERE kode_barang='".$dataPinjam['kode_barang']."'
");

$dataBarang = mysqli_fetch_assoc($queryBarang);

if(!$dataBarang){

    die("Data barang tidak ditemukan.");

}

// ==========================
// Validasi Jumlah Disetujui
// ==========================

// Jika belum ada jumlah_disetujui (belum melalui halaman edit), anggap langsung disetujui sesuai jumlah_pinjam.
if($dataPinjam['jumlah_disetujui'] == NULL){
    $dataPinjam['jumlah_disetujui'] = (int)$dataPinjam['jumlah_pinjam'];
    mysqli_query($koneksi,"
        UPDATE peminjaman
        SET jumlah_disetujui='".(int)$dataPinjam['jumlah_disetujui']."'
        WHERE kode_peminjaman='$kode'
    ");
}


// ==========================
// Hitung Stok Baru
// ==========================

$stokBaru = $dataBarang['jumlah'] - $dataPinjam['jumlah_disetujui'];

if($stokBaru < 0){

    echo "<script>

    alert('Stok barang tidak mencukupi.');

    window.location='peminjaman.php';

    </script>";

    exit;

}

// ==========================
// Update Barang
// ==========================

mysqli_query($koneksi,"
UPDATE barang
SET jumlah='$stokBaru'
WHERE kode_barang='".$dataPinjam['kode_barang']."'
");

// ==========================
// Update Status
// ==========================

mysqli_query($koneksi,"
UPDATE peminjaman
SET status='Disetujui'
WHERE kode_peminjaman='$kode'
");

// ==========================

echo "<script>

alert('Peminjaman berhasil disetujui.');

window.location='peminjaman.php';

</script>";

?>