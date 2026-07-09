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
// Cek Parameter
// ==========================

if (!isset($_GET['kode'])) {
    header("Location: peminjaman.php");
    exit;
}

$kode = mysqli_real_escape_string($koneksi, $_GET['kode']);

// ==========================
// Ambil Data Peminjaman
// ==========================

$query = mysqli_query($koneksi, "

SELECT

peminjaman.*,
mahasiswa.nama,
barang.nama_barang,
barang.merk,
barang.jumlah AS stok_barang

FROM peminjaman

INNER JOIN mahasiswa
ON peminjaman.nim = mahasiswa.nim

INNER JOIN barang
ON peminjaman.kode_barang = barang.kode_barang

WHERE peminjaman.kode_peminjaman='$kode'

");

$data = mysqli_fetch_assoc($query);

if (!$data) {

    echo "<script>
    alert('Data peminjaman tidak ditemukan!');
    window.location='peminjaman.php';
    </script>";

    exit;
}

/// ==========================
// Proses Update
// ==========================

if(isset($_POST['update'])){

    $jumlah_disetujui = (int) $_POST['jumlah_disetujui'];
   
    $keterangan = mysqli_real_escape_string(
        $koneksi,
        $_POST['keterangan_admin']
    );

    // Validasi

    if($jumlah_disetujui < 1){

        echo "<script>
        alert('Jumlah tidak boleh kurang dari 1');
        history.back();
        </script>";

        exit;

    }

    if($jumlah_disetujui > $data['stok_barang']){

        echo "<script>
        alert('Jumlah melebihi stok yang tersedia');
        history.back();
        </script>";

        exit;

    }

    $update = mysqli_query($koneksi,"
    UPDATE peminjaman
    SET
        jumlah_disetujui='$jumlah_disetujui',
        keterangan_admin='$keterangan'
    WHERE kode_peminjaman='$kode'
    ");

    if(!$update){

        die(mysqli_error($koneksi));

    }

    echo "<script>

    alert('Perubahan berhasil disimpan');

    window.location='peminjaman.php';

    </script>";

    exit;

}

?>

<!DOCTYPE html>

<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Edit Peminjaman</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

</head>

<body class="bg-light">

<div class="container py-5">

<div class="row justify-content-center">

<div class="col-lg-8">

<div class="card shadow">

<div class="card-header bg-warning">

<h4 class="mb-0">

<i class="bi bi-pencil-square"></i>

Edit Persetujuan Peminjaman

</h4>

</div>

<div class="card-body">

<form method="POST">

<input
type="hidden"
name="kode_peminjaman"
value="<?= $data['kode_peminjaman']; ?>">
<div class="mb-3">

    <label class="form-label">Kode Peminjaman</label>

    <input
    type="text"
    class="form-control"
    value="<?= $data['kode_peminjaman']; ?>"
    readonly>

</div>

<div class="mb-3">

    <label class="form-label">Nama Mahasiswa</label>

    <input
    type="text"
    class="form-control"
    value="<?= htmlspecialchars($data['nama']); ?>"
    readonly>

</div>

<div class="mb-3">

    <label class="form-label">Barang</label>

    <input
    type="text"
    class="form-control"
    value="<?= htmlspecialchars($data['nama_barang']); ?> - <?= htmlspecialchars($data['merk']); ?>"
    readonly>

</div>

<div class="mb-3">

    <label class="form-label">Stok Tersedia</label>

    <input
    type="text"
    class="form-control"
    value="<?= $data['stok_barang']; ?> Unit"
    readonly>

</div>

<div class="mb-3">

    <label class="form-label">

        Jumlah yang Disetujui

    </label>

    <input
    type="number"
    name="jumlah_disetujui"
    class="form-control"
    min="1"
    max="<?= $data['stok_barang']; ?>"
    value="<?= $data['jumlah_disetujui'] ?? $data['jumlah_pinjam']; ?>"
    required>

    <small class="text-muted">

        Maksimal <?= $data['stok_barang']; ?> unit.

    </small>

</div>

<div class="mb-3">

    <label class="form-label">

        Keterangan Admin

    </label>

    <textarea
    name="keterangan_admin"
    class="form-control"
    rows="4"
    placeholder="Contoh: Stok tersisa hanya 2 unit atau barang sedang digunakan untuk praktikum."><?= htmlspecialchars($data['keterangan_admin']); ?></textarea>

</div>

<div class="d-flex justify-content-between">

    <a href="peminjaman.php"
    class="btn btn-secondary">

        <i class="bi bi-arrow-left"></i>

        Kembali

    </a>

    <button
    type="submit"
    name="update"
    class="btn btn-warning">

        <i class="bi bi-save"></i>

        Simpan Perubahan

    </button>

</div>

</form>

</div>

</div>

</div>

</div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>