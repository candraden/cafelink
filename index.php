<?php
include 'config/database.php';

// Mengambil profil usaha
$profile = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT * FROM profiles LIMIT 1")
);

// Mengambil seluruh kategori untuk tombol filter
$kategori_list = mysqli_query(
    $conn,
    "SELECT * FROM categories ORDER BY nama_kategori ASC"
);

// Sistem pencatat visitor/pengunjung
mysqli_query($conn, "
    INSERT INTO visitors(ip_address)
    VALUES('" . $_SERVER['REMOTE_ADDR'] . "')
");
?>

<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($profile['nama_usaha'] ?? 'Kopi Senja'); ?> - Coffee & Eatery</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&family=Playfair+Display:ital,wght@0,600;0,700;1,400&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
        .font-serif-title {
            font-family: 'Playfair Display', serif;
        }
        /* Menghilangkan scrollbar pada menu filter mobile */
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
</head>
<body class="bg-[#fcfaf7] text-[#2d1b10] antialiased pb-20 md:pb-0">

    <header class="w-full bg-[#1e120a]/95 backdrop-blur-md text-white sticky top-0 z-50 shadow-sm hidden md:block">
        <div class="max-w-6xl mx-auto px-8 h-16 flex items-center justify-between">
            <a href="index.php" class="flex items-center gap-2 font-semibold tracking-wide text-sm">
                <i class="fa-solid fa-mug-hot text-amber-500"></i>
                <span><?= htmlspecialchars($profile['nama_usaha'] ?? 'Kopi Senja'); ?></span>
            </a>
            <nav class="flex items-center gap-8 text-xs tracking-wider font-light text-gray-300">
                <a href="index.php" class="text-white font-medium border-b-2 border-amber-500 pb-1">Beranda</a>
                <a href="#menu-section" class="hover:text-white transition-all">Menu</a>
                <a href="#tentang-section" class="hover:text-white transition-all">Tentang</a>
            </nav>
        </div>
    </header>


    <section class="relative bg-[#1e120a] text-white min-h-[380px] md:min-h-[460px] flex items-center justify-center overflow-hidden">

<?php if(!empty($profile['banner']) && file_exists("uploads/banner/".$profile['banner'])){ ?>
    <img src="uploads/banner/<?= htmlspecialchars($profile['banner']); ?>?v=<?= time(); ?>" class="absolute inset-0 w-full h-full object-cover opacity-25" alt="Hero Banner">
<?php } else { ?>
    <img src="https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?q=80&w=1600&auto=format&fit=crop" class="absolute inset-0 w-full h-full object-cover opacity-25" alt="Default Banner">
<?php } ?>

<div class="absolute inset-0 bg-gradient-to-t from-[#fcfaf7]/10 via-transparent to-black/40"></div>

<div class="relative z-10 max-w-2xl mx-auto px-4 text-center mt-2">
    <div class="inline-block relative mb-4">
        <div class="w-24 h-24 md:w-28 md:h-28 rounded-full border border-white/20 bg-[#1e120a] p-1.5 mx-auto shadow-2xl flex items-center justify-center overflow-hidden">

            <?php if(!empty($profile['logo']) && file_exists("uploads/logo/".$profile['logo'])){ ?>
                <img src="uploads/logo/<?= htmlspecialchars($profile['logo']); ?>?v=<?= time(); ?>" class="w-full h-full rounded-full object-cover" alt="Logo Usaha">
            <?php } else { ?>
                <div class="w-full h-full rounded-full border border-dashed border-amber-500/40 flex flex-col items-center justify-center">
                    <i class="fa-solid fa-mug-hot text-amber-500 text-xl md:text-2xl mb-0.5"></i>
                    <span class="text-[9px] md:text-[10px] uppercase font-bold tracking-widest text-white">
                        <?= htmlspecialchars($profile['nama_usaha'] ?? 'Kopi Senja'); ?>
                    </span>
                </div>
            <?php } ?>

        </div>
    </div>

            <h1 class="text-3xl md:text-5xl font-bold tracking-wide text-white font-serif-title">
                <?= htmlspecialchars($profile['nama_usaha'] ?? 'Kopi Senja'); ?>
            </h1>
            <p class="text-amber-500 text-[10px] md:text-xs font-semibold tracking-[0.25em] uppercase mt-1">
                Coffee & senja
            </p>
            <p class="text-gray-300 text-xs md:text-sm max-w-md mx-auto mt-4 font-light leading-relaxed">
                <?= htmlspecialchars($profile['deskripsi'] ?? 'Tempat nyaman untuk menikmati kopi berkualitas dan hidangan terbaik.'); ?>
            </p>

            <div class="flex flex-col sm:flex-row items-center justify-center gap-3 mt-6 text-[11px] text-gray-300">
                <div class="flex items-center gap-2 bg-white/5 backdrop-blur-md px-4 py-2 rounded-xl border border-white/10 w-full sm:w-auto justify-center">
                    <i class="fa-regular fa-clock text-amber-500"></i>
                    <span>Buka Setiap Hari <span class="text-white font-medium ml-1"><?= htmlspecialchars($profile['jam_operasional'] ?? '08.00 - 22.00'); ?></span></span>
                </div>
                <div class="flex items-center gap-2 bg-white/5 backdrop-blur-md px-4 py-2 rounded-xl border border-white/10 w-full sm:w-auto justify-center">
                    <i class="fa-solid fa-location-dot text-amber-500"></i>
                    <span class="truncate max-w-[220px]"><?= htmlspecialchars($profile['alamat'] ?? 'Jl. Merdeka No. 10 Bandung, Jawa Barat'); ?></span>
                </div>
            </div>
        </div>
    </section>

    <section id="kontak-section" class="max-w-5xl mx-auto px-4 -mt-6 relative z-20">
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3">
            <a href="https://wa.me/<?= $profile['whatsapp']; ?>" target="_blank" class="flex items-center justify-center gap-2 bg-[#2d1b10] hover:bg-[#1f120a] text-white text-xs font-medium py-3.5 px-2 rounded-xl shadow-md transition-all text-center">
                <i class="fa-brands fa-whatsapp text-base text-green-400"></i> <span class="truncate">Pesan via WhatsApp</span>
            </a>
            <a href="<?= $profile['maps_link']; ?>" target="_blank" class="flex items-center justify-center gap-2 bg-[#ebdccb] hover:bg-[#e2d0bd] text-[#2d1b10] text-xs font-semibold py-3.5 px-2 rounded-xl shadow-md transition-all text-center">
                <i class="fa-solid fa-location-dot text-base text-amber-900"></i> <span class="truncate">Lihat di Google Maps</span>
            </a>
            <a href="<?= $profile['instagram']; ?>" target="_blank" class="flex items-center justify-center gap-2 bg-white hover:bg-gray-50 text-gray-700 border border-gray-200/80 text-xs py-3.5 px-2 rounded-xl shadow-sm transition-all text-center">
                <i class="fa-brands fa-instagram text-base text-pink-600"></i> <span class="truncate">Instagram</span>
            </a>
            <a href="<?= $profile['tiktok']; ?>" target="_blank" class="flex items-center justify-center gap-2 bg-white hover:bg-gray-50 text-gray-700 border border-gray-200/80 text-xs py-3.5 px-2 rounded-xl shadow-sm transition-all text-center">
                <i class="fa-brands fa-tiktok text-base text-black"></i> <span class="truncate">TikTok</span>
            </a>
        </div>
    </section>

    <section id="menu-section" class="max-w-5xl mx-auto px-4 mt-14 mb-16">
        <div class="text-center mb-6">
            <h3 class="text-base font-bold text-[#2d1b10] tracking-wider inline-block border-b-2 border-amber-800/10 pb-1">
                Menu Kami
            </h3>
        </div>

        <div class="flex items-center justify-center gap-2 overflow-x-auto pb-3 mb-8 no-scrollbar">
            <button onclick="switchCategory('all')" id="tab-all" class="category-filter px-4 py-1.5 rounded-lg text-xs font-medium bg-[#2d1b10] text-white shadow-sm whitespace-nowrap">
                Semua
            </button>
            <?php while($cat = mysqli_fetch_assoc($kategori_list)){ ?>
                <button onclick="switchCategory('<?= $cat['id']; ?>')" id="tab-<?= $cat['id']; ?>" class="category-filter px-4 py-1.5 rounded-lg text-xs font-medium bg-gray-200/50 text-gray-600 hover:bg-gray-200/80 transition-all whitespace-nowrap">
                    <?= htmlspecialchars($cat['nama_kategori']); ?>
                </button>
            <?php } ?>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            <?php
            $menus_query = mysqli_query($conn, "SELECT * FROM menus WHERE status_menu='Tersedia'");
            while($m = mysqli_fetch_assoc($menus_query)){
                
                // --- LOGIKA MENCOCOKKAN GAMBAR BERDASARKAN NAMA MENU ---
                $nama_menu_lc = strtolower($m['nama_menu']);

                // Peta kata kunci => URL gambar Unsplash yang relevan
                $gambar_map = [
                    // ===== MINUMAN KOPI =====
                    'americano'     => 'https://images.unsplash.com/photo-1514432324607-a09d9b4aefdd?q=80&w=600&auto=format&fit=crop',
                    'espresso'      => 'https://images.unsplash.com/photo-1510707577719-ae7c14805e3a?q=80&w=600&auto=format&fit=crop',
                    'cappuccino'    => 'https://images.unsplash.com/photo-1517256064527-09c73fc73e38?q=80&w=600&auto=format&fit=crop',
                    'latte'         => 'https://images.unsplash.com/photo-1570968915860-54d5c301fa9f?q=80&w=600&auto=format&fit=crop',
                    'macchiato'     => 'https://images.unsplash.com/photo-1485808191679-5f86510bd9d4?q=80&w=600&auto=format&fit=crop',
                    'flat white'    => 'https://images.unsplash.com/photo-1577968897966-3d4325b36b61?q=80&w=600&auto=format&fit=crop',
                    'cold brew'     => 'https://images.unsplash.com/photo-1461023058943-07fcbe16d735?q=80&w=600&auto=format&fit=crop',
                    'v60'           => 'https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?q=80&w=600&auto=format&fit=crop',
                    'pour over'     => 'https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?q=80&w=600&auto=format&fit=crop',
                    'vietnam'       => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?q=80&w=600&auto=format&fit=crop',
                    'irish'         => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?q=80&w=600&auto=format&fit=crop',
                    'kopi susu'     => 'https://images.unsplash.com/photo-1541167760496-1628856ab772?q=80&w=600&auto=format&fit=crop',
                    'gula aren'     => 'https://images.unsplash.com/photo-1541167760496-1628856ab772?q=80&w=600&auto=format&fit=crop',
                    'kopi'          => 'https://images.unsplash.com/photo-1509785307050-d4066910ec1e?q=80&w=600&auto=format&fit=crop',
                    'coffee'        => 'https://images.unsplash.com/photo-1509785307050-d4066910ec1e?q=80&w=600&auto=format&fit=crop',

                    // ===== MINUMAN TEH =====
                    'matcha'        => 'https://images.unsplash.com/photo-1536256263959-770b48d82b0a?q=80&w=600&auto=format&fit=crop',
                    'teh tarik'     => 'https://images.unsplash.com/photo-1556679343-c7306c1976bc?q=80&w=600&auto=format&fit=crop',
                    'thai tea'      => 'https://images.unsplash.com/photo-1556679343-c7306c1976bc?q=80&w=600&auto=format&fit=crop',
                    'teh'           => 'https://images.unsplash.com/photo-1556679343-c7306c1976bc?q=80&w=600&auto=format&fit=crop',
                    'tea'           => 'https://images.unsplash.com/photo-1556679343-c7306c1976bc?q=80&w=600&auto=format&fit=crop',

                    // ===== MINUMAN COKLAT & SUSU =====
                    'cokelat'       => 'https://images.unsplash.com/photo-1542990253-0d0f5be5f0ed?q=80&w=600&auto=format&fit=crop',
                    'chocolate'     => 'https://images.unsplash.com/photo-1542990253-0d0f5be5f0ed?q=80&w=600&auto=format&fit=crop',
                    'choco'         => 'https://images.unsplash.com/photo-1542990253-0d0f5be5f0ed?q=80&w=600&auto=format&fit=crop',
                    'milo'          => 'https://images.unsplash.com/photo-1542990253-0d0f5be5f0ed?q=80&w=600&auto=format&fit=crop',
                    'susu'          => 'https://images.unsplash.com/photo-1550583724-b2692b85b150?q=80&w=600&auto=format&fit=crop',
                    'milk'          => 'https://images.unsplash.com/photo-1550583724-b2692b85b150?q=80&w=600&auto=format&fit=crop',

                    // ===== MINUMAN BUAH & SEGAR =====
                    'strawberry'    => 'https://images.unsplash.com/photo-1568702846914-96b305d2aaeb?q=80&w=600&auto=format&fit=crop',
                    'mangga'        => 'https://images.unsplash.com/photo-1553279768-865429fa0078?q=80&w=600&auto=format&fit=crop',
                    'mango'         => 'https://images.unsplash.com/photo-1553279768-865429fa0078?q=80&w=600&auto=format&fit=crop',
                    'lemon'         => 'https://images.unsplash.com/photo-1621263764928-df1444c5e859?q=80&w=600&auto=format&fit=crop',
                    'jeruk'         => 'https://images.unsplash.com/photo-1621263764928-df1444c5e859?q=80&w=600&auto=format&fit=crop',
                    'alpukat'       => 'https://images.unsplash.com/photo-1589010588553-46e8e7c21788?q=80&w=600&auto=format&fit=crop',
                    'avocado'       => 'https://images.unsplash.com/photo-1589010588553-46e8e7c21788?q=80&w=600&auto=format&fit=crop',
                    'jus'           => 'https://images.unsplash.com/photo-1600271886742-f049cd451bba?q=80&w=600&auto=format&fit=crop',
                    'juice'         => 'https://images.unsplash.com/photo-1600271886742-f049cd451bba?q=80&w=600&auto=format&fit=crop',
                    'smoothie'      => 'https://images.unsplash.com/photo-1553530666-ba11a7da3888?q=80&w=600&auto=format&fit=crop',

                    // ===== ES / MINUMAN DINGIN =====
                    'es krim'       => 'https://images.unsplash.com/photo-1563805042-7684c019e1cb?q=80&w=600&auto=format&fit=crop',
                    'ice cream'     => 'https://images.unsplash.com/photo-1563805042-7684c019e1cb?q=80&w=600&auto=format&fit=crop',
                    'milkshake'     => 'https://images.unsplash.com/photo-1572490122747-3968b75cc699?q=80&w=600&auto=format&fit=crop',
                    'frappe'        => 'https://images.unsplash.com/photo-1572490122747-3968b75cc699?q=80&w=600&auto=format&fit=crop',
                    'boba'          => 'https://images.unsplash.com/photo-1558857563-b371033873b8?q=80&w=600&auto=format&fit=crop',
                    'bubble'        => 'https://images.unsplash.com/photo-1558857563-b371033873b8?q=80&w=600&auto=format&fit=crop',

                    // ===== MAKANAN BERAT =====
                    'nasi goreng'   => 'https://images.unsplash.com/photo-1603133872878-684f208fb84b?q=80&w=600&auto=format&fit=crop',
                   'nasi goreng'   => 'https://images.unsplash.com/photo-1512058564366-18510be2db19?q=80&w=600&auto=format&fit=crop',
                    'nasi'          => 'https://images.unsplash.com/photo-1512058564366-18510be2db19?q=80&w=600&auto=format&fit=crop',
                    'mie goreng'    => 'https://images.unsplash.com/photo-1612929633738-8fe44f7ec841?q=80&w=600&auto=format&fit=crop',
                    'mie'           => 'https://images.unsplash.com/photo-1612929633738-8fe44f7ec841?q=80&w=600&auto=format&fit=crop',
                    'pasta'         => 'https://images.unsplash.com/photo-1621996346565-e3dbc646d9a9?q=80&w=600&auto=format&fit=crop',
                    'spaghetti'     => 'https://images.unsplash.com/photo-1621996346565-e3dbc646d9a9?q=80&w=600&auto=format&fit=crop',
                    'pizza'         => 'https://images.unsplash.com/photo-1513104890138-7c749659a591?q=80&w=600&auto=format&fit=crop',
                    'burger'        => 'https://images.unsplash.com/photo-1568901346375-23c9450c58cd?q=80&w=600&auto=format&fit=crop',
                    'sandwich'      => 'https://images.unsplash.com/photo-1528735602780-2552fd46c7af?q=80&w=600&auto=format&fit=crop',
                    'steak'         => 'https://images.unsplash.com/photo-1544025162-d76694265947?q=80&w=600&auto=format&fit=crop',
                    'ayam'          => 'https://images.unsplash.com/photo-1626082927389-6cd097cdc6ec?q=80&w=600&auto=format&fit=crop',
                    'chicken'       => 'https://images.unsplash.com/photo-1626082927389-6cd097cdc6ec?q=80&w=600&auto=format&fit=crop',
                    'chicken katsu' => 'https://images.unsplash.com/photo-1562967914-608f82629710?q=80&w=600&auto=format&fit=crop',
                    'katsu'         => 'https://images.unsplash.com/photo-1562967914-608f82629710?q=80&w=600&auto=format&fit=crop',
                    'soto'          => 'https://images.unsplash.com/photo-1547592180-85f173990554?q=80&w=600&auto=format&fit=crop',
                    'sop'           => 'https://images.unsplash.com/photo-1547592180-85f173990554?q=80&w=600&auto=format&fit=crop',
                    'soup'          => 'https://images.unsplash.com/photo-1547592180-85f173990554?q=80&w=600&auto=format&fit=crop',
                    'bakso'         => 'https://images.unsplash.com/photo-1512058564366-18510be2db19?q=80&w=600&auto=format&fit=crop',
                    'rendang'       => 'https://images.unsplash.com/photo-1604908176997-125f25cc6f3d?q=80&w=600&auto=format&fit=crop',
                    'gado'          => 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?q=80&w=600&auto=format&fit=crop',
                    'gado gado'     => 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?q=80&w=600&auto=format&fit=crop',
                    'salad'         => 'https://images.unsplash.com/photo-1512621776951-a57141f2eefd?q=80&w=600&auto=format&fit=crop',
                    'chicken_katsu' => 'https://images.unsplash.com/photo-1562967914-608f82629710?q=80&w=600&auto=format&fit=crop',


                    // ===== CEMILAN / SNACK =====
                    'kentang'       => 'https://images.unsplash.com/photo-1573080496219-bb080dd4f877?q=80&w=600&auto=format&fit=crop',
                    'fries'         => 'https://images.unsplash.com/photo-1573080496219-bb080dd4f877?q=80&w=600&auto=format&fit=crop',
                    'nugget'        => 'https://images.unsplash.com/photo-1562967914-608f82629710?q=80&w=600&auto=format&fit=crop',
                    'sosis'         => 'https://images.unsplash.com/photo-1555396273-367ea4eb4db5?q=80&w=600&auto=format&fit=crop',
                    'dimsum'        => 'https://images.unsplash.com/photo-1563245372-f21724e3856d?q=80&w=600&auto=format&fit=crop',
                    'pisang'        => 'https://images.unsplash.com/photo-1528975604071-b4dc52a2d18c?q=80&w=600&auto=format&fit=crop',
                    'banana'        => 'https://images.unsplash.com/photo-1528975604071-b4dc52a2d18c?q=80&w=600&auto=format&fit=crop',
                    'roti'          => 'https://images.unsplash.com/photo-1509440159596-0249088772ff?q=80&w=600&auto=format&fit=crop',
                    'bread'         => 'https://images.unsplash.com/photo-1509440159596-0249088772ff?q=80&w=600&auto=format&fit=crop',
                    'toast'         => 'https://images.unsplash.com/photo-1484723091739-30990a23c4ce?q=80&w=600&auto=format&fit=crop',

                    // ===== DESSERT / KUE ======
                    'brownies'      => 'https://images.unsplash.com/photo-1606313564200-e75d5e30476c?q=80&w=600&auto=format&fit=crop',
                    'brownis'       => 'https://images.unsplash.com/photo-1606313564200-e75d5e30476c?q=80&w=600&auto=format&fit=crop',
                    'tiramisu'      => 'https://images.unsplash.com/photo-1571877227200-a0d98ea607e9?q=80&w=600&auto=format&fit=crop',
                    'cheesecake'    => 'https://images.unsplash.com/photo-1524351199678-941a58a3df50?q=80&w=600&auto=format&fit=crop',
                    'cake'          => 'https://images.unsplash.com/photo-1578985545062-69928b1d9587?q=80&w=600&auto=format&fit=crop',
                    'kue'           => 'https://images.unsplash.com/photo-1578985545062-69928b1d9587?q=80&w=600&auto=format&fit=crop',
                    'donat'         => 'https://images.unsplash.com/photo-1551024601-bec78aea704b?q=80&w=600&auto=format&fit=crop',
                    'donut'         => 'https://images.unsplash.com/photo-1551024601-bec78aea704b?q=80&w=600&auto=format&fit=crop',
                    'waffle'        => 'https://images.unsplash.com/photo-1562376552-0d160a2f238d?q=80&w=600&auto=format&fit=crop',
                    'pancake'       => 'https://images.unsplash.com/photo-1567620905732-2d1ec7ab7445?q=80&w=600&auto=format&fit=crop',
                    'pudding'       => 'https://images.unsplash.com/photo-1488477181946-6428a0291777?q=80&w=600&auto=format&fit=crop',
                    'puding'        => 'https://images.unsplash.com/photo-1488477181946-6428a0291777?q=80&w=600&auto=format&fit=crop',
                    'croissant'     => 'https://images.unsplash.com/photo-1555507036-ab1f4038808a?q=80&w=600&auto=format&fit=crop',
                    'muffin'        => 'https://images.unsplash.com/photo-1607958996333-41aef7caefaa?q=80&w=600&auto=format&fit=crop',
                    'cookie'        => 'https://images.unsplash.com/photo-1499636136210-6f4ee915583e?q=80&w=600&auto=format&fit=crop',
                    'cookies'       => 'https://images.unsplash.com/photo-1499636136210-6f4ee915583e?q=80&w=600&auto=format&fit=crop',
                    'coklat'        => 'https://images.unsplash.com/photo-1606313564200-e75d5e30476c?q=80&w=600&auto=format&fit=crop',
                ];

                // Default fallback jika tidak ada yang cocok
                $gambar_default = "https://images.unsplash.com/photo-1498654896293-37aacf113fd9?q=80&w=600&auto=format&fit=crop";

                // Cari kecocokan dari kata kunci terpanjang ke terpendek (greedy match)
                $matched = false;
                // Urutkan key dari yang terpanjang supaya frasa lebih spesifik diutamakan
                $sorted_keys = array_keys($gambar_map);
                usort($sorted_keys, fn($a, $b) => strlen($b) - strlen($a));

                foreach ($sorted_keys as $keyword) {
                    if (strpos($nama_menu_lc, $keyword) !== false) {
                        $gambar_default = $gambar_map[$keyword];
                        $matched = true;
                        break;
                    }
                }
            ?>
                <div class="menu-box-item bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden flex flex-col justify-between transition-all duration-300 hover:shadow-md group" data-category-id="<?= $m['kategori_id']; ?>">
                    <div>
                        <div class="h-40 w-full bg-gray-100 overflow-hidden relative">
                            <?php if(!empty($m['foto']) && file_exists("uploads/menu/" . $m['foto'])){ ?>
                                <img src="uploads/menu/<?= $m['foto']; ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" alt="<?= htmlspecialchars($m['nama_menu']); ?>">
                            <?php } else { ?>
                                <img src="<?= $gambar_default; ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" alt="<?= htmlspecialchars($m['nama_menu']); ?>"
                                     onerror="this.src='https://images.unsplash.com/photo-1546069901-ba9599a7e63c?q=80&w=600&auto=format&fit=crop'">
                            <?php } ?>
                        </div>
                        <div class="p-4">
                            <h5 class="font-bold text-[#2d1b10] text-sm tracking-tight truncate">
                                <?= htmlspecialchars($m['nama_menu']); ?>
                            </h5>
                            <p class="text-[11px] text-gray-500 mt-1 line-clamp-2 min-h-[32px] leading-relaxed">
                                <?= htmlspecialchars($m['deskripsi']); ?>
                            </p>
                        </div>
                    </div>
                    <div class="px-4 pb-4 pt-2 border-t border-gray-50/60">
                        <span class="text-amber-800 text-xs md:text-sm font-bold block">
                            Rp <?= number_format($m['harga'], 0, ',', '.'); ?>
                        </span>
                    </div>
                </div>
            <?php } ?>
        </div>
    </section>

    <section id="tentang-section" class="bg-[#f5ebd6]/20 border-t border-gray-200/60 py-12 px-4">
        <div class="max-w-4xl mx-auto grid grid-cols-1 md:grid-cols-2 gap-8 items-center">
            <div class="space-y-4">
                <h4 class="text-base font-bold text-[#2d1b10] tracking-wide">Tentang Kami</h4>
                <p class="text-xs text-gray-600 leading-relaxed mb-4">
                    <?= htmlspecialchars($profile['nama_usaha'] ?? 'Kopi Senja'); ?> adalah tempat di mana kualitas kopi pilihan bertemu dengan kenyamanan ruang. Kami berdedikasi menyajikan cita rasa hidangan terbaik untuk melengkapi momen berharga Anda.
                </p>
                <a href="tentang.php" class="bg-[#2d1b10] hover:bg-[#1e120a] text-white text-[11px] font-medium py-2 px-4 rounded-md transition-colors shadow-sm">
                    Selengkapnya
                </a>
            </div>
            
            <div class="h-44 rounded-2xl overflow-hidden shadow-sm bg-gray-100">
    <?php if(!empty($profile['banner']) && file_exists("uploads/banner/".$profile['banner'])){ ?>
        <img
            src="uploads/banner/<?= htmlspecialchars($profile['banner']); ?>?v=<?= time(); ?>"
            class="w-full h-full object-cover"
            alt="Interior Cafe">
    <?php } else { ?>
        <img
            src="https://images.unsplash.com/photo-1498804103079-a6351b050096?q=80&w=800&auto=format&fit=crop"
            class="w-full h-full object-cover"
            alt="Suasana Cafe">
    <?php } ?>
</div>
        </div>
    </section>

    <div class="md:hidden fixed bottom-0 left-0 right-0 bg-white border-t border-gray-100 py-2.5 flex justify-around items-center text-gray-400 shadow-[0_-4px_12px_rgba(0,0,0,0.03)] z-50">
        <a href="index.php" class="flex flex-col items-center gap-0.5 text-[#2d1b10] font-semibold">
            <i class="fa-solid fa-house text-sm"></i>
            <span class="text-[9px]">Beranda</span>
        </a>
        <a href="#menu-section" class="flex flex-col items-center gap-0.5 hover:text-[#2d1b10] transition-all">
            <i class="fa-solid fa-utensils text-sm"></i>
            <span class="text-[9px]">Menu</span>
        </a>
        <a href="tentang.php" class="flex flex-col items-center gap-0.5 hover:text-[#2d1b10] transition-all">
            <i class="fa-solid fa-circle-info text-sm"></i>
            <span class="text-[9px]">Tentang</span>
        </a>
    </div>

    <footer class="text-center py-6 text-[10px] text-gray-400 bg-white border-t border-gray-100">
        <p>© 2026 <span class="font-medium text-[#2d1b10]"><?= htmlspecialchars($profile['nama_usaha'] ?? 'Kopi Senja'); ?></span> - Coffee & Eatery. All rights reserved.</p>
    </footer>

    <script>
        function switchCategory(categoryId) {
            // 1. Dapatkan seluruh data box menu
            const items = document.querySelectorAll('.menu-box-item');
            
            // 2. Filter display berdasar category-id
            items.forEach(item => {
                if (categoryId === 'all' || item.getAttribute('data-category-id') === categoryId) {
                    item.style.display = 'flex';
                } else {
                    item.style.display = 'none';
                }
            });

            // 3. Atur ulang class tombol filter yang aktif/nonaktif
            const filters = document.querySelectorAll('.category-filter');
            filters.forEach(filter => {
                filter.classList.remove('bg-[#2d1b10]', 'text-white', 'shadow-sm');
                filter.classList.add('bg-gray-200/50', 'text-gray-600');
            });

            // Aktifkan style tombol yang terpilih
            const selectedButton = document.getElementById('tab-' + categoryId);
            if (selectedButton) {
                selectedButton.classList.remove('bg-gray-200/50', 'text-gray-600');
                selectedButton.classList.add('bg-[#2d1b10]', 'text-white', 'shadow-sm');
            }
        }
    </script>
</body>
</html>