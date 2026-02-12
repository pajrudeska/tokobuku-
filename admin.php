<?php
include 'koneksi.php';

// Proses CRUD Buku
if (isset($_POST['simpan_buku'])) {
    $id    = mysqli_real_escape_string($koneksi, $_POST['id_buku']);
    $kat   = mysqli_real_escape_string($koneksi, $_POST['kategori']);
    $nama  = mysqli_real_escape_string($koneksi, $_POST['nama_buku']);
    $harga = (int)$_POST['harga'];
    $stok  = (int)$_POST['stok'];
    $pener = mysqli_real_escape_string($koneksi, $_POST['penerbit']);

    if (!empty($_POST['edit_id_b'])) {
        $eid = $_POST['edit_id_b'];
        mysqli_query($koneksi, "UPDATE buku SET Kategori='$kat', Nama_Buku='$nama', Harga=$harga, Stok=$stok, Penerbit='$pener' WHERE Id_Buku='$eid'");
    } else {
        mysqli_query($koneksi, "INSERT INTO buku VALUES ('$id','$kat','$nama',$harga,$stok,'$pener')");
    }
    header("Location: admin.php?tab=buku");
    exit;
}

if (isset($_GET['hapus_buku'])) {
    $id = mysqli_real_escape_string($koneksi, $_GET['hapus_buku']);
    mysqli_query($koneksi, "DELETE FROM buku WHERE Id_Buku='$id'");
    header("Location: admin.php?tab=buku");
    exit;
}

// Proses CRUD Penerbit
if (isset($_POST['simpan_penerbit'])) {
    $id     = mysqli_real_escape_string($koneksi, $_POST['id_penerbit']);
    $nama   = mysqli_real_escape_string($koneksi, $_POST['nama_penerbit']);
    $alamat = mysqli_real_escape_string($koneksi, $_POST['alamat']);
    $kota   = mysqli_real_escape_string($koneksi, $_POST['kota']);
    $telp   = mysqli_real_escape_string($koneksi, $_POST['telp']);

    if (!empty($_POST['edit_id_p'])) {
        $eid = $_POST['edit_id_p'];
        mysqli_query($koneksi, "UPDATE penerbit SET Nama_Penerbit='$nama', Alamat_Penerbit='$alamat', Kota='$kota', Telp='$telp' WHERE Id_Penerbit='$eid'");
    } else {
        mysqli_query($koneksi, "INSERT INTO penerbit VALUES ('$id','$nama','$alamat','$kota','$telp')");
    }
    header("Location: admin.php?tab=penerbit");
    exit;
}

if (isset($_GET['hapus_penerbit'])) {
    $id = mysqli_real_escape_string($koneksi, $_GET['hapus_penerbit']);
    mysqli_query($koneksi, "DELETE FROM penerbit WHERE Id_Penerbit='$id'");
    header("Location: admin.php?tab=penerbit");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel • Buku Modern</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script>
        tailwind.config = { darkMode: 'class' }
    </script>
</head>
<body class="bg-gray-950 text-gray-100 min-h-screen">

    <div class="flex">
        <!-- Sidebar -->
        <aside class="w-72 bg-gray-900/90 backdrop-blur border-r border-gray-800 h-screen sticky top-0 overflow-y-auto">
            <div class="p-8">
                <div class="flex items-center gap-4 mb-12">
                    <i class="fa-solid fa-book-open text-5xl text-emerald-500"></i>
                    <div>
                        <h2 class="text-3xl font-bold">Admin</h2>
                        <p class="text-sm text-gray-400">Manajemen Toko Buku</p>
                    </div>
                </div>
                <a href="index.php" class="flex items-center gap-4 px-6 py-4 hover:bg-gray-800 rounded-2xl mb-2 transition">
                    <i class="fa-solid fa-arrow-left"></i> Kembali ke Beranda
                </a>
            </div>
        </aside>

        <!-- Main -->
        <main class="flex-1 p-10">
            <h1 class="text-5xl font-bold mb-12">Dashboard Admin</h1>

            <!-- Tabs -->
            <div class="flex border-b border-gray-800 mb-10">
                <a href="?tab=buku" class="px-10 py-5 text-xl font-medium <?= (!isset($_GET['tab']) || $_GET['tab'] === 'buku') ? 'border-b-4 border-emerald-500 text-emerald-400' : 'hover:text-gray-300' ?>">Buku</a>
                <a href="?tab=penerbit" class="px-10 py-5 text-xl font-medium <?= (i
