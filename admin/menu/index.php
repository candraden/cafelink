<?php
include '../../config/database.php';

$cari = $_GET['cari'] ?? '';

// Mengamankan variabel cari dari SQL Injection sederhana
$cari_aman = mysqli_real_escape_string($conn, $cari);

$query = mysqli_query($conn,"
SELECT menus.*, categories.nama_kategori
FROM menus
JOIN categories ON menus.kategori_id = categories.id
WHERE menus.nama_menu LIKE '%$cari_aman%'
ORDER BY menus.id DESC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Menu CafeLink</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #fdfbf7; /* Cream Lembut */
            color: #4a3728; /* Cokelat Gelap Tulisan */
        }
        .page-header {
            background: linear-gradient(135deg, #5c4033, #3d2b1f); /* Cokelat Espresso Elegan */
            border-radius: 16px;
            padding: 30px;
            color: white;
            margin-bottom: 30px;
            box-shadow: 0 4px 20px rgba(92, 64, 51, 0.15);
        }
        .card-table {
            border: none;
            border-radius: 16px;
            overflow: hidden;
            background-color: white;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
        }
        .table {
            margin-bottom: 0;
            vertical-align: middle;
        }
        .table thead {
            background-color: #f7f1e5; /* Sub-Cream Kepala Tabel */
        }
        .table th {
            font-weight: 600;
            color: #5c4033; /* Judul Kolom Cokelat */
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 0.05em;
            padding: 16px;
            border-bottom: 2px solid #e2e8f0;
        }
        .table td {
            padding: 16px;
            color: #4a3728;
            border-bottom: 1px solid #fdfbf7;
        }
        .table tbody tr:hover {
            background-color: #fdfbf7; /* Highlight Baris Saat Di-hover */
            transition: background-color 0.2s ease;
        }
        .menu-img {
            width: 70px;
            height: 70px;
            object-fit: cover;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.06);
            border: 1px solid #e2e8f0;
        }
        .badge {
            padding: 6px 12px;
            border-radius: 30px;
            font-weight: 600;
            font-size: 0.75rem;
        }
        .btn-chocolate {
            background-color: #6f4e37; /* Tombol Utama Cokelat Latte */
            color: white;
            border: none;
        }
        .btn-chocolate:hover {
            background-color: #5c4033;
            color: white;
        }
        .btn {
            border-radius: 10px;
            font-weight: 500;
            padding: 8px 16px;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .btn-sm {
            padding: 6px 12px;
            font-size: 0.85rem;
            border-radius: 8px;
        }
        .search-box {
            position: relative;
        }
        .search-box i {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #8b5a2b;
        }
        .search-box input {
            padding-left: 40px;
            border-radius: 10px;
            border-color: #d7ccc8;
            background-color: #ffffff;
            color: #4a3728;
        }
        .search-box input:focus {
            border-color: #8b5a2b;
            box-shadow: 0 0 0 0.25rem rgba(139, 90, 43, 0.15);
            background-color: #ffffff;
        }
        .text-muted-chocolate {
            color: #8b7355;
        }
    </style>
</head>
<body>

<div class="container mt-5 mb-5">

    <div class="page-header d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
        <div class="d-flex align-items-center gap-3">
            <div class="bg-white rounded-circle d-flex align-items-center justify-content-center shadow" style="width: 55px; height: 55px; color: #5c4033;">
                <i class="bi bi-egg-fried fs-3"></i>
            </div>
            <div>
                <h3 class="mb-0 fw-bold">Daftar Menu CafeLink</h3>
                <p class="mb-0 opacity-75 small">Kelola data makanan, minuman, harga, beserta status ketersediaannya</p>
            </div>
        </div>
        <div>
            <a href="tambah.php" class="btn btn-chocolate border-0 px-4 py-2.5 shadow-sm">
                <i class="bi bi-plus-circle-fill"></i> Tambah Menu Baru
            </a>
        </div>
    </div>

    <div class="row mb-4 align-items-center">
        <div class="col-md-6 col-lg-4 ms-auto">
            <form method="GET">
                <div class="search-box">
                    <i class="bi bi-search"></i>
                    <input
                        type="text"
                        name="cari"
                        class="form-control"
                        placeholder="Cari nama menu..."
                        value="<?= htmlspecialchars($cari); ?>">
                </div>
            </form>
        </div>
    </div>

    <div class="card card-table">
        <div class="table-responsive">
            <table class="table align-middle text-nowrap">
                <thead>
                    <tr>
                        <th width="100">Foto</th>
                        <th>Nama Menu</th>
                        <th>Kategori</th>
                        <th>Harga Satuan</th>
                        <th width="150">Status Stok</th>
                        <th width="150" class="text-center">Aksi Pilihan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    if(mysqli_num_rows($query) > 0) {
                        while($row = mysqli_fetch_assoc($query)){ 
                    ?>
                    <tr>
                        <td>
                            <?php if(!empty($row['foto']) && file_exists("../../uploads/menu/" . $row['foto'])): ?>
                                <img src="../../uploads/menu/<?= $row['foto']; ?>" class="menu-img" alt="<?= htmlspecialchars($row['nama_menu']); ?>">
                            <?php else: ?>
                                <div class="menu-img bg-light d-flex align-items-center justify-content-center text-muted small">No Pic</div>
                            <?php endif; ?>
                        </td>
                        
                        <td>
                            <span class="fw-semibold text-dark d-block fs-6"><?= htmlspecialchars($row['nama_menu']); ?></span>
                            <small class="text-muted-chocolate">ID Menu: #<?= $row['id']; ?></small>
                        </td>
                        
                        <td>
                            <span class="text-secondary"><i class="bi bi-tag-fill me-1 small" style="color: #6f4e37;"></i> <?= htmlspecialchars($row['nama_kategori']); ?></span>
                        </td>
                        
                        <td>
                            <span class="fw-bold text-dark">Rp <?= number_format($row['harga'], 0, ',', '.'); ?></span>
                        </td>
                        
                        <td>
                            <?php if($row['status_menu'] == 'Tersedia'){ ?>
                                <span class="badge bg-success-subtle text-success border border-success-subtle"><i class="bi bi-check-circle-fill me-1"></i> Tersedia</span>
                            <?php } else { ?>
                                <span class="badge bg-danger-subtle text-danger border border-danger-subtle"><i class="bi bi-x-circle-fill me-1"></i> Habis</span>
                            <?php } ?>
                        </td>
                        
                        <td>
                            <div class="d-flex justify-content-center gap-2">
                                <a href="edit.php?id=<?= $row['id']; ?>" class="btn btn-warning btn-sm text-dark">
                                    <i class="bi bi-pencil-square"></i> Edit
                                </a>
                                <a href="hapus.php?id=<?= $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus menu <?= htmlspecialchars($row['nama_menu']); ?>?')">
                                    <i class="bi bi-trash3-fill"></i> Hapus
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php 
                        } 
                    } else { 
                    ?>
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            <i class="bi bi-inbox fs-1 d-block mb-2 text-secondary"></i>
                            Menu yang Anda cari tidak ditemukan.
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>