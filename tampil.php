<html>
<head>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen p-10 font-sans text-gray-800">

<h2 class="text-2xl font-bold text-slate-800 mb-5">Data Buku</h2>

<form action="tambah.php" method="GET" class="inline">
    <button type="submit" class="border-none cursor-pointer rounded-md font-bold bg-green-500 hover:bg-green-600 text-white py-2.5 px-5 mb-5 text-sm transition-colors">
        + Tambah Data
    </button>
</form>

<br><br>

<table class="border-collapse w-full bg-white shadow-md rounded-lg overflow-hidden">
<tr>
    <th class="py-3 px-4 text-left bg-slate-800 text-white uppercase text-xs tracking-wide">Judul</th>
    <th class="py-3 px-4 text-left bg-slate-800 text-white uppercase text-xs tracking-wide">Penulis</th>
    <th class="py-3 px-4 text-left bg-slate-800 text-white uppercase text-xs tracking-wide">Tahun Terbit</th>
    <th class="py-3 px-4 text-left bg-slate-800 text-white uppercase text-xs tracking-wide">Harga Buku</th>
    <th class="py-3 px-4 text-left bg-slate-800 text-white uppercase text-xs tracking-wide">Action</th>
</tr>

<?php
include "koneksi.php";

$data = mysqli_query($koneksi, "SELECT * FROM buku");

while($d = mysqli_fetch_assoc($data)){
    echo "
    <tr class='hover:bg-slate-100'>
        <td class='py-3 px-4 border-b border-gray-200'>".$d['judul']."</td>
        <td class='py-3 px-4 border-b border-gray-200'>".$d['penulis']."</td>
        <td class='py-3 px-4 border-b border-gray-200'>".$d['tahun_terbit']."</td>
        <td class='py-3 px-4 border-b border-gray-200'>".$d['harga_buku']."</td>
        <td class='py-3 px-4 border-b border-gray-200'>
            <form action='edit.php' method='GET' class='inline'>
                <input type='hidden' name='judul' value='".htmlspecialchars($d['judul'])."'>
                <button type='submit' class='border-none cursor-pointer rounded-md font-bold bg-blue-500 hover:bg-blue-600 text-white py-1.5 px-3.5 text-xs mr-1 transition-colors'>Edit</button>
            </form>
            <form action='hapus.php' method='GET' class='inline'>
                <input type='hidden' name='judul' value='".htmlspecialchars($d['judul'])."'>
                <button type='submit' class='border-none cursor-pointer rounded-md font-bold bg-red-500 hover:bg-red-600 text-white py-1.5 px-3.5 text-xs transition-colors'>Hapus</button>
            </form>
        </td>
    </tr>";
}
?>

</table>

</body>
</html>