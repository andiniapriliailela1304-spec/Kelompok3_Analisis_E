<?php

require 'koneksi.php';

$username = "2310310001";          // Ganti dengan NIM
$password = password_hash("123456", PASSWORD_DEFAULT);
$role = "mahasiswa";

$query = mysqli_query($koneksi, "
INSERT INTO users(username, password, role)
VALUES('$username', '$password', '$role')
");

if($query){
    echo "Akun mahasiswa berhasil dibuat.";
}else{
    echo mysqli_error($koneksi);
}

?>