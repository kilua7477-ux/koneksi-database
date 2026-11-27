<?php

include "koneksi.php";

if (isset($_POST['submit'])) {
    $judul = $_POST['judul'];
    $penulis = $_POST['penulis'];
    $tahun_terbit = $_POST['tahun_terbit'];
    $harga_buku = $_POST['harga_buku'];

    $query = "INSERT INTO buku (judul, penulis, tahun_terbit, harga_buku)
    VALUES ('$judul', '$penulis', '$tahun_terbit','$harga_buku')";

    if (mysqli_query($koneksi, $query)) {
        echo "<script>alert('data berhasil ditambahkan'); window.location='tampil.php';</script>";
        exit;
    } else {
        echo "gagal menambahkan data: ". mysqli_error($koneksi);
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>Tambah Data Buku</h2>

<form method="POST" action="tambah.php">
    <table border="1">
        <tr>
            <td>Judul</td>
            <td><input type="text" name="judul" required></td>
        </tr>
        <tr>
            <td>Penulis</td>
            <td><input type="text" name="penulis" required></td>
        </tr>
        <tr>
            <td>Tahun Terbit</td>
            <td><input type="number" name="tahun_terbit" required></td>
        </tr>
        <tr>
            <td>Harga Buku</td>
            <td><input type="number" name="harga_buku" required></td>
        </tr>
        <tr>
            <td colspan="2">
                <button type="submit" name="submit">Simpan</button>
            </td>
        </tr>
    </table>
</form>

<br>
<a href="tampil.php">Kembali ke daftar buku</a>

</body>
</html>