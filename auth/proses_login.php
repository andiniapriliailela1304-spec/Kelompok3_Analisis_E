<?php

session_start();
require '../koneksi.php';

// Mencegah akses langsung
if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    header("Location: ../index.php");
    exit;
}

// Ambil data dari form
$username = trim($_POST['username']);
$password = trim($_POST['password']);
$role     = $_POST['role'];

// Validasi
if (empty($username) || empty($password) || empty($role)) {

    echo "<script>
        alert('Semua data wajib diisi!');
        window.location='../index.php';
    </script>";

    exit;
}

/* ===========================================
   LOGIN ADMIN
=========================================== */

if($role == "admin"){

    $query = mysqli_query($koneksi,"
    SELECT *
    FROM users
    WHERE username='$username'
    AND role='admin'
    LIMIT 1
    ");

    if(mysqli_num_rows($query)==1){

        $user = mysqli_fetch_assoc($query);

        if(password_verify($password,$user['password'])){

            $_SESSION['login'] = true;
            $_SESSION['role'] = "admin";
            $_SESSION['username'] = $user['username'];

            header("Location: ../admin/dashboard.php");
            exit;

        }

    }

}

/* ===========================================
   LOGIN MAHASISWA
=========================================== */

elseif($role == "mahasiswa"){

    $query = mysqli_query($koneksi,"
    SELECT *
    FROM mahasiswa
    WHERE username='$username'
    LIMIT 1
    ");

    if(mysqli_num_rows($query)==1){

        $mhs = mysqli_fetch_assoc($query);

        // Password mahasiswa masih teks biasa
        if($password == $mhs['password']){

            $_SESSION['login'] = true;
            $_SESSION['role'] = "mahasiswa";

            $_SESSION['nim'] = $mhs['nim'];
            $_SESSION['username'] = $mhs['username'];
            $_SESSION['nama'] = $mhs['nama'];
            $_SESSION['kelas'] = $mhs['kelas'];
            $_SESSION['angkatan'] = $mhs['angkatan'];

            header("Location: ../mahasiswa/dashboard.php");
            exit;

        }

    }

}

// Login gagal

echo "<script>

alert('Username atau Password salah!');

window.location='../index.php';

</script>";

?>