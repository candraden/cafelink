<?php
session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: ../auth/login.php");
    exit;
}

include '../config/database.php';

$totalKategori = mysqli_num_rows(
    mysqli_query($conn,"SELECT * FROM categories")
);

$totalMenu = mysqli_num_rows(
    mysqli_query($conn,"SELECT * FROM menus")
);

$totalPengunjung = mysqli_num_rows(
    mysqli_query($conn,"SELECT * FROM visitors")
);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - CafeLink</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-amber-50/40 font-sans antialiased">

<div class="flex min-h-screen">

    <aside class="w-64 bg-amber-950 text-amber-100 flex flex-col shadow-xl fixed md:sticky top-0 h-screen z-50">
        <div class="p-5 border-b border-amber-900/60 text-center">
            <h4 class="text-2xl font-bold text-white tracking-wide flex items-center justify-center gap-2">
                <i class="fa-solid fa-mug-saucer text-amber-500"></i> CafeLink
            </h4>
            <span class="text-xs text-amber-400/70 block mt-1 font-medium">Digital Menu System</span>
        </div>

        <nav class="flex-1 p-4 space-y-1.5 overflow-y-auto">
            <a href="dashboard.php" class="flex items-center gap-3 px-4 py-3 bg-amber-800 text-white font-medium rounded-xl transition-all duration-200">
                <i class="fa-solid fa-chart-pie w-5 text-amber-300"></i>
                <span>Dashboard</span>
            </a>
            
            <a href="kategori/index.php" class="flex items-center gap-3 px-4 py-3 text-amber-200/90 hover:bg-amber-900/50 hover:text-white rounded-xl transition-all duration-200 group">
                <i class="fa-solid fa-folder w-5 text-amber-500 group-hover:text-amber-400"></i>
                <span>Kategori</span>
            </a>
            
            <a href="menu/index.php" class="flex items-center gap-3 px-4 py-3 text-amber-200/90 hover:bg-amber-900/50 hover:text-white rounded-xl transition-all duration-200 group">
                <i class="fa-solid fa-utensils w-5 text-amber-500 group-hover:text-amber-400"></i>
                <span>Menu</span>
            </a>
            
            <a href="profile/index.php" class="flex items-center gap-3 px-4 py-3 text-amber-200/90 hover:bg-amber-900/50 hover:text-white rounded-xl transition-all duration-200 group">
                <i class="fa-solid fa-store w-5 text-amber-500 group-hover:text-amber-400"></i>
                <span>Profil Usaha</span>
            </a>
        </nav>

        <div class="p-4 border-t border-amber-900/60">
            <a href="../auth/logout.php" class="flex items-center gap-3 px-4 py-3 text-red-400 hover:bg-red-950/40 rounded-xl transition-all duration-200 font-medium">
                <i class="fa-solid fa-right-from-bracket w-5"></i>
                <span>Logout</span>
            </a>
        </div>
    </aside>

    <main class="flex-1 p-6 md:p-8 lg:p-10">
        
        <div class="flex flex-col md:flex-row md:items-center md:justify-between border-b border-amber-200/60 pb-5 mb-8">
            <div>
                <h2 class="text-3xl font-bold text-amber-950 tracking-tight">Dashboard Overview</h2>
                <p class="text-sm text-amber-800/80 mt-1">
                    Selamat datang kembali, <span class="font-bold text-amber-900"><?= htmlspecialchars($_SESSION['nama']); ?></span>! 👋
                </p>
            </div>
            <div class="mt-4 md:mt-0 text-xs text-amber-800/60 bg-amber-100/80 px-3 py-1.5 rounded-lg border border-amber-200/50 self-start md:self-auto">
                <i class="fa-regular fa-calendar-days mr-1.5"></i> Panel Utama Cafe
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">

            <div class="bg-white rounded-2xl border border-amber-100 p-6 flex items-center justify-between shadow-sm hover:shadow-md transition-shadow duration-300">
                <div class="space-y-1">
                    <h5 class="text-sm font-semibold text-amber-800/70 tracking-wider uppercase">Total Kategori</h5>
                    <h1 class="text-4xl font-extrabold text-amber-950">
                        <?= $totalKategori; ?>
                    </h1>
                </div>
                <div class="w-14 h-14 bg-amber-50 text-amber-700 rounded-2xl flex items-center justify-center text-2xl border border-amber-100/50 shadow-inner">
                    <i class="fa-solid fa-folder-open"></i>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-amber-100 p-6 flex items-center justify-between shadow-sm hover:shadow-md transition-shadow duration-300">
                <div class="space-y-1">
                    <h5 class="text-sm font-semibold text-amber-800/70 tracking-wider uppercase">Total Menu</h5>
                    <h1 class="text-4xl font-extrabold text-amber-950">
                        <?= $totalMenu; ?>
                    </h1>
                </div>
                <div class="w-14 h-14 bg-amber-50 text-amber-700 rounded-2xl flex items-center justify-center text-2xl border border-amber-100/50 shadow-inner">
                    <i class="fa-solid fa-bowl-food"></i>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-amber-100 p-6 flex items-center justify-between shadow-sm hover:shadow-md transition-shadow duration-300">
                <div class="space-y-1">
                    <h5 class="text-sm font-semibold text-amber-800/70 tracking-wider uppercase">Total Pengunjung</h5>
                    <h1 class="text-4xl font-extrabold text-amber-950">
                        <?= $totalPengunjung; ?>
                    </h1>
                </div>
                <div class="w-14 h-14 bg-amber-50 text-amber-700 rounded-2xl flex items-center justify-center text-2xl border border-amber-100/50 shadow-inner">
                    <i class="fa-solid fa-users"></i>
                </div>
            </div>

        </div>

        <div class="bg-white rounded-2xl border border-amber-100 shadow-sm overflow-hidden">
            <div class="bg-gradient-to-r from-amber-800 to-amber-900 px-6 py-4 border-b border-amber-900/20">
                <h4 class="text-lg font-bold text-white flex items-center gap-2">
                    <i class="fa-solid fa-circle-info text-amber-400"></i> Tentang Sistem
                </h4>
            </div>
            <div class="p-6">
                <p class="text-amber-900/90 leading-relaxed text-sm md:text-base">
                    <strong class="text-amber-950 font-semibold">CafeLink</strong> adalah sistem digital menu dan profil usaha yang membantu 
                    cafe, restoran, dan UMKM kuliner menampilkan informasi usaha, daftar menu lengkap, kontak resmi, serta 
                    integrasi media sosial secara online dan interaktif.
                </p>
            </div>
        </div>

    </main>

</div>

</body>
</html>