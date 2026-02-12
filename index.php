<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Toko Buku Modern • 2026</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: { extend: { colors: { primary: '#10b981' } } }
        }
    </script>
    <style>
        .book-card { transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1); }
        .book-card:hover { transform: translateY(-12px) scale(1.03); box-shadow: 0 25px 50px -12px rgba(0,0,0,0.5); }
    </style>
</head>
<body class="bg-gradient-to-br from-gray-950 to-gray-900 text-gray-100 min-h-screen">

    <!-- Navbar -->
    <nav class="bg-gray-900/80 backdrop-blur-md border-b border-gray-800 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-6 py-5 flex justify-between items-center">
            <div class="flex items-center gap-4">
                <i class="fa-solid fa-book-open text-4xl text-emerald-500"></i>
                <span class="text-3xl font-bold tracking-tight">Buku Modern</span>
            </div>
            <div class="flex gap-10 text-lg font-medium">
                <a href="index.php" class="text-emerald-400">Beranda</a>
                <a href="admin.php" class="hover:text-emerald-400 transition">Admin</a>
            </div>
        </div>
    </nav>

    <!-- Hero + Search -->
    <section class="max-w-7xl mx-auto px-6 py-16 text-center">
        <h1 class="text-5xl md:text-7xl font-extrabold mb-6 bg-clip-text text-transparent bg-gradient-to-r from-emerald-400 to-teal-400">Koleksi Buku Terbaik</h1>
        <p class="text-xl text-gray-400 mb-10 max-w-2xl mx-auto">Temukan buku impianmu dengan pencarian cepat dan tampilan modern</p>

        <div class="max-w-xl mx-auto relative">
            <form method="GET">
                <input type="text" name="cari" value="<?= isset($_GET['cari']) ? htmlspecialchars($_GET['cari']) : '' ?>"
                       class="w-full bg-gray-800/60 backdrop-blur border border-gray-700 rounded-full px-8 py-5 text-lg focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/30 transition"
                       placeholder="Cari nama buku...">
                <button type="submit" class="absolute right-3 top-1/2 -translate-y-1/2 bg-emerald-500 text-gray-900 px-8 py-3 rounded-full font-semibold hover:bg-emerald-400 transition">Cari</button>
            </form>
        </div>
    </section>

    <!-- Grid Buku -->
    <section class="max-w-7xl mx-auto px-6 pb-24">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 2xl:grid-cols-5 gap-8">
            <?php
            include 'koneksi.php';
            $search = isset($_GET['cari']) ? mysqli_real_escape_string($koneksi, $_GET['cari']) : '';
            $query = "SELECT * FROM buku WHERE Nama_Buku LIKE '%$search%' ORDER BY Nama_Buku";
            $result = mysqli_query($koneksi, $query);

            while ($row = mysqli_fetch_assoc($result)):
            ?>
            <div class="book-card bg-gray-800/40 backdrop-blur-lg border border-gray-700 rounded-3xl overflow-hidden shadow-2xl">
                <div class="h-80 bg-gradient-to-br from-gray-900 to-gray-800 flex items-center justify-center relative">
                    <i class="fa-solid fa-book text-9xl text-gray-700 opacity-50"></i>
                    <div class="absolute bottom-4 left-4 right-4 bg-black/60 backdrop-blur px-4 py-2 rounded-2xl text-center">
                        <span class="text-emerald-400 font-bold">Stok: <?= $row['Stok'] ?></span>
                    </div>
                </div>
                <div class="p-6">
                    <span class="inline-block px-4 py-1 bg-emerald-500/20 text-emerald-400 text-sm rounded-full mb-3"><?= $row['Kategori'] ?></span>