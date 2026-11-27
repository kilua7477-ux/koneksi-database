<?php

include "koneksi.php";

$judul = $_GET['judul'];

$query = "DELETE FROM buku WHERE judul = '$judul'";

if (mysqli_query($koneksi, $query)) {
    header("Location: tampil.php");
    exit;
} else {
    echo "Gagal menghapus data: " . mysqli_error($koneksi);
}

?>