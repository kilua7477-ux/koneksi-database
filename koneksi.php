<?php
$koneksi = mysqli_connect("localhost", "root", "", "db-coba");

if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
?>