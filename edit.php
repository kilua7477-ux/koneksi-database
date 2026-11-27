<?php

include "koneksi.php";

$judul_lama = $_GET['judul'];

$query = "SELECT * FROM buku WHERE judul = '".mysqli_real_escape_string($koneksi, $judul_lama)."'";
$result = mysqli_query($koneksi, $query);
$d = mysqli_fetch_assoc($result);

if (!$d) {
    echo "Data tidak ditemukan";
    exit;
}

if (isset($_POST['submit'])) {
    $judul_baru   = $_POST['judul'];
    $penulis      = $_POST['penulis'];
    $tahun_terbit = $_POST['tahun_terbit'];
    $harga_buku   = $_POST['harga_buku'];

    $query_update = "UPDATE buku SET 
                        judul = '".mysqli_real_escape_string($koneksi, $judul_baru)."',
                        penulis = '".mysqli_real_escape_string($koneksi, $penulis)."',
                        tahun_terbit = '".mysqli_real_escape_string($koneksi, $tahun_terbit)."',
                        harga_buku = '".mysqli_real_escape_string($koneksi, $harga_buku)."'
                      WHERE judul = '".mysqli_real_escape_string($koneksi, $judul_lama)."'";

    if (mysqli_query($koneksi, $query_update)) {
        echo "<script>alert('Data berhasil diupdate'); window.location='tampil.php';</script>";
        exit;
    } else {
        echo "Gagal update data: " . mysqli_error($koneksi);
    }
}

?>

<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen p-10 font-sans text-gray-800">

<h2 class="text-2xl font-bold text-slate-800 mb-5">Edit Data Buku</h2>

<div class="bg-white p-6 rounded-lg shadow-md max-w-sm">
    <form action="edit.php?judul=<?php echo urlencode($judul_lama); ?>" method="POST">
        <label class="block mb-1 font-bold text-sm">Judul</label>
        <input type="text" name="judul" value="<?php echo htmlspecialchars($d['judul']); ?>" required
            class="w-full px-3 py-2 mb-4 border border-gray-300 rounded-md box-border">

        <label class="block mb-1 font-bold text-sm">Penulis</label>
        <input type="text" name="penulis" value="<?php echo htmlspecialchars($d['penulis']); ?>" required
            class="w-full px-3 py-2 mb-4 border border-gray-300 rounded-md box-border">

        <label class="block mb-1 font-bold text-sm">Tahun Terbit</label>
        <input type="number" name="tahun_terbit" value="<?php echo htmlspecialchars($d['tahun_terbit']); ?>" required
            class="w-full px-3 py-2 mb-4 border border-gray-300 rounded-md box-border">

        <label class="block mb-1 font-bold text-sm">Harga Buku</label>
        <input type="number" name="harga_buku" value="<?php echo htmlspecialchars($d['harga_buku']); ?>" required
            class="w-full px-3 py-2 mb-4 border border-gray-300 rounded-md box-border">

        <button type="submit" name="submit"
            class="border-none cursor-pointer rounded-md font-bold py-2 px-5 text-sm bg-blue-500 hover:bg-blue-600 text-white transition-colors">
            Simpan Perubahan
        </button>
    </form>
</div>

<br>
<a href="tampil.php" class="text-blue-500 hover:underline">Kembali ke daftar buku</a>

</body>
</html>

