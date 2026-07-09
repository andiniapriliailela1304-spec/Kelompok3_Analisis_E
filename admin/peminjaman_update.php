<?php
session_start();
require '../koneksi.php';

// Cek Login
if (!isset($_SESSION['login']) || $_SESSION['role'] != "admin") {
    header("Location: ../index.php");
    exit;
}

// Pastikan tombol update ditekan
if(isset($_POST['update'])){

    $kode = $_POST['kode_peminjaman'];
    $jumlah_disetujui = $_POST['jumlah_disetujui'];
    $keterangan = mysqli_real_escape_string($koneksi, $_POST['keterangan_admin']);

    // Ambil stok barang
    $query = mysqli_query($koneksi,"
    SELECT
        peminjaman.kode_barang,
        barang.jumlah AS stok
    FROM peminjaman
    INNER JOIN barang
    ON peminjaman.kode_barang = barang.kode_barang
    WHERE peminjaman.kode_peminjaman='$kode'
    ");

    $data = mysqli_fetch_assoc($query);

    if(!$data){
        echo "<script>
        alert('Data tidak ditemukan.');
        window.location='peminjaman.php';
        </script>";
        exit;
    }

    // Cek jumlah tidak boleh melebihi stok
    if($jumlah > $data['stok']){

        echo "<script>
        alert('Jumlah yang disetujui melebihi stok yang tersedia.');
        history.back();
        </script>";

        exit;

    }

    // Update data peminjaman
    mysqli_query($koneksi,"
    UPDATE peminjaman
    SET
        jumlah_pinjam='$jumlah',
        keterangan_admin='$keterangan'
    WHERE kode_peminjaman='$kode'
    ");

    echo "<script>
    alert('Data berhasil diperbarui.');
    window.location='peminjaman.php';
    </script>";

}else{

    header("Location: peminjaman.php");

}
?>