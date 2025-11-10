<?php

$servername = "localhost";
$database = "Uinsi_nim";
$username = "root";
$password = "";

// Buat koneksi ke database
$conn = mysqli_connect($servername,$username,$password,$database);

// Periksa koneksi

if (!$conn) {
    die("Koneksi Gagal".mysqli_connect_error());
}

echo "Koneksi berhasil";
//mysqli_close();
?>