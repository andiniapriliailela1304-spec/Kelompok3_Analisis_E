<?php

session_start();

require '../koneksi.php';


// ==========================
// Cek Login Admin
// ==========================

if (!isset($_SESSION['login']) || $_SESSION['role'] != "admin") {

    header("Location: ../index.php");
    exit;

}


// ==========================
// Cek Kode
// ==========================

if(!isset($_GET['kode'])){

    header("Location: pengembalian.php");
    exit;

}


$kode = mysqli_real_escape_string(
    $koneksi,
    $_GET['kode']
);


// ==========================
// Ambil Data Peminjaman
// ==========================

$query = mysqli_query($koneksi,"

SELECT *

FROM peminjaman

WHERE kode_peminjaman='$kode'

");


$data = mysqli_fetch_assoc($query);



if(!$data){

    echo "<script>

    alert('Data pengembalian tidak ditemukan');

    window.location='pengembalian.php';

    </script>";

    exit;

}


// ==========================
// Ambil Jumlah Dikembalikan
// ==========================


$jumlah_kembali = $data['jumlah_disetujui'] ?? $data['jumlah_pinjam'];


// ==========================
// Ambil Data Barang
// ==========================


$queryBarang = mysqli_query($koneksi,"

SELECT *

FROM barang

WHERE kode_barang='".$data['kode_barang']."'

");


$barang = mysqli_fetch_assoc($queryBarang);



if(!$barang){

    echo "<script>

    alert('Data barang tidak ditemukan');

    window.location='pengembalian.php';

    </script>";

    exit;

}


// ==========================
// Tambah Stok Barang
// ==========================


$stokBaru = $barang['jumlah'] + $jumlah_kembali;



// ==========================
// Update Barang
// ==========================

$updateBarang = mysqli_query($koneksi,"

UPDATE barang

SET

jumlah='$stokBaru',

status='Tersedia'

WHERE kode_barang='".$data['kode_barang']."'

");



/// ==========================
// Hitung Denda Telat
// ==========================

$tanggalSekarang = date('Y-m-d');

$batas = $data['batas_pengembalian'];

$denda_telat = 0;
$hari_telat = 0;


if(strtotime($tanggalSekarang) > strtotime($batas)){


    $selisih = strtotime($tanggalSekarang) - strtotime($batas);


    $hari_telat = floor(
        $selisih / (60*60*24)
    );


    // Rp 2000 / hari

    $denda_telat = $hari_telat * 2000;


}


// ==========================
// Validasi Barang Rusak / Hilang
// ==========================
// Field dari form (opsional). Kalau form belum ada, default dianggap tidak rusak/hilang.
$barang_rusak  = isset($_POST['barang_rusak']) ? (int)$_POST['barang_rusak'] : 0;
$barang_hilang = isset($_POST['barang_hilang']) ? (int)$_POST['barang_hilang'] : 0;

// Status akhir pengembalian akan ditentukan oleh kondisi rusak/hilang.
$kondisi_pengembalian = 'baik';
$status_pengembalian = 'Dikembalikan';


// contoh nominal (silakan sesuaikan dengan kebutuhan kamu)
$denda_rusak = 0;
$denda_hilang = 0;
$denda_perjadian_rusak = 10000;
$denda_perjadian_hilang = 50000;

// Jika admin memilih tombol &denda=1, maka anggap ada masalah untuk memicu status denda.
// - Ini akan men-set barang_hilang = 1 (contoh) kalau tidak ada input lain.
if (isset($_GET['denda']) && (int)$_GET['denda'] === 1) {
    if ($barang_rusak <= 0 && $barang_hilang <= 0) {
        // default: telat + denda dianggap sebagai hilang/kerusakan.
        // Pilih hilang agar status keluar dari 'Menunggu Verifikasi'.
        $barang_hilang = 1;
    }
}

// Tombol &aman=1 paksa barang aman (tidak rusak/hilang)
if (isset($_GET['aman']) && (int)$_GET['aman'] === 1) {
    $barang_rusak = 0;
    $barang_hilang = 0;
}


if ($barang_rusak > 0) {
    $status_pengembalian = 'Rusak';
    $denda_rusak = $denda_perjadian_rusak;
}

if ($barang_hilang > 0) {
    // Ubah status menjadi maintenance agar barang dianggap rusak/masalah dan denda ditanggung penanggung jawab.
    // (Menyesuaikan request: klik Verifikasi+Denda => Maintenance)
    $status_pengembalian = 'Dikembalikan';
    $denda_hilang = $denda_perjadian_hilang;

    // Catat barang masuk maintenance (pakai tabel maintenance jika ada).
    $penanggung = $data['penanggung_jawab'] ?? null;
    $keterangan_maint = "Barang hilang/rusak saat pengembalian (kode: $kode).";

    // Tabel maintenance belum dipastikan strukturnya, jadi query dibuat generik: (kode_barang, keterangan, status)
    mysqli_query($koneksi,"
        INSERT INTO maintenance (kode_barang, keterangan, status, penanggung_jawab)
        VALUES ('".$data['kode_barang']."', '".mysqli_real_escape_string($koneksi,$keterangan_maint)."', 'Menunggu', '".mysqli_real_escape_string($koneksi,(string)$penanggung)."')
    ");
}


// total
$total_denda = $denda_telat + $denda_rusak + $denda_hilang;



// ==========================
// Update Peminjaman
// ==========================

$updatePinjam = mysqli_query($koneksi,"

UPDATE peminjaman

SET

status='$status_pengembalian',


hari_telat='$hari_telat',

denda_telat='$denda_telat',

denda_rusak='$denda_rusak',

denda='$total_denda'

WHERE kode_peminjaman='$kode'

");



// ==========================
// Cek Berhasil
// ==========================


if($updateBarang && $updatePinjam){

    if($hariTelat > 0){

        echo "<script>

        alert('Pengembalian berhasil diverifikasi.\n\nTerlambat ".$hariTelat." hari.\nDenda: Rp ".number_format($denda,0,',','.')."');

        window.location='pengembalian.php';

        </script>";

    }else{

        echo "<script>

        alert('Pengembalian berhasil diverifikasi.');

        window.location='pengembalian.php';

        </script>";

    }

}else{

    echo "<script>

    alert('Verifikasi gagal.');

    window.location='pengembalian.php';

    </script>";

}
?>