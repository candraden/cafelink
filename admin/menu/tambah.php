<?php
include '../../config/database.php';

$kategori = mysqli_query($conn, "SELECT * FROM categories");

if(isset($_POST['simpan'])){

    // Mengamankan data input dari SQL Injection sederhana
    $nama        = mysqli_real_escape_string($conn, $_POST['nama_menu']);
    $kategori_id = mysqli_real_escape_string($conn, $_POST['kategori_id']);
    $harga       = mysqli_real_escape_string($conn, $_POST['harga']);
    $deskripsi   = mysqli_real_escape_string($conn, $_POST['deskripsi']);
    $status      = mysqli_real_escape_string($conn, $_POST['status_menu']);

    $foto_nama_asli = $_FILES['foto']['name'];
    // Membersihkan nama file dari karakter aneh agar aman di server
    $foto = time() . '_' . preg_replace("/[^a-zA-Z0-9.\-_]/", "", $foto_nama_asli);
    $tmp  = $_FILES['foto']['tmp_name'];

    move_uploaded_file(
        $tmp,
        "../../uploads/menu/".$foto
    );

    mysqli_query($conn,"
    INSERT INTO menus(
        kategori_id,
        nama_menu,
        harga,
        foto,
        deskripsi,
        status_menu
    )
    VALUES(
        '$kategori_id',
        '$nama',
        '$harga',
        '$foto',
        '$deskripsi',
        '$status'
    )
    ");

    header("Location:index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Menu Kuliner</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #fdfbf7; /* Cream Lembut */
            color: #4a3728; /* Cokelat Gelap untuk Tulisan */
        }
        .text-chocolate {
            color: #6f4e37;
        }
        .card {
            border: none;
            border-radius: 16px;
            background-color: #ffffff;
            box-shadow: 0 4px 12px rgba(92, 64, 51, 0.05);
        }
        .card-header {
            border-top-left-radius: 16px !important;
            border-top-right-radius: 16px !important;
            background: linear-gradient(135deg, #5c4033, #3d2b1f); /* Espresso Gradation */
        }
        .form-section-title {
            font-size: 1rem;
            font-weight: 600;
            color: #5c4033; /* Cokelat Tua */
            border-bottom: 2px solid #f0e6d2; /* Garis Pembatas Cream */
            padding-bottom: 6px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .form-control:focus, .form-select:focus {
            border-color: #8b5a2b;
            box-shadow: 0 0 0 0.25rem rgba(139, 90, 43, 0.15);
        }
        .input-group-text {
            background-color: #f7f1e5; /* Sub-Cream */
            color: #5c4033;
            border-color: #ced4da;
            font-weight: 500;
        }
        .btn-chocolate {
            background-color: #6f4e37; /* Cokelat Latte */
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
            padding: 10px 24px;
        }
        .form-text {
            color: #8b7355 !important;
        }
    </style>
</head>
<body>

<div class="container mt-5 mb-5" style="max-width: 850px;">

    <div class="mb-3">
        <a href="index.php" class="text-decoration-none text-chocolate fw-medium">
            <i class="bi bi-arrow-left"></i> Kembali ke Daftar Menu
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-header text-white py-4 px-4">
            <div class="d-flex align-items-center gap-3">
                <div class="bg-white rounded-circle d-flex align-items-center justify-content-center shadow-sm" style="width: 48px; height: 48px; color: #5c4033;">
                    <i class="bi bi-plus-circle fs-4"></i>
                </div>
                <div>
                    <h4 class="mb-0 fw-bold">Tambah Menu Baru</h4>
                    <p class="mb-0 opacity-75 small">Masukkan hidangan baru, tentukan kategori, harga, serta unggah foto terbaiknya</p>
                </div>
            </div>
        </div>

        <div class="card-body p-4 p-md-5">
            <form method="POST" enctype="multipart/form-data">

                <div class="form-section-title">
                    <i class="bi bi-egg-fried"></i> Detail Informasi Menu
                </div>

                <div class="row">
                    <div class="col-md-7 mb-4">
                        <label class="form-label fw-semibold">Nama Menu <span class="text-danger">*</span></label>
                        <input type="text" name="nama_menu" class="form-control form-control-lg" required placeholder="Contoh: Ayam Bakar Madu">
                    </div>

                    <div class="col-md-5 mb-4">
                        <label class="form-label fw-semibold">Kategori <span class="text-danger">*</span></label>
                        <select name="kategori_id" class="form-select form-select-lg" required>
                            <option value="" disabled selected>-- Pilih Kategori --</option>
                            <?php while($k = mysqli_fetch_assoc($kategori)){ ?>
                                <option value="<?= $k['id']; ?>">
                                    <?= htmlspecialchars($k['nama_kategori']); ?>
                                </option>
                            <?php } ?>
                        </select>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-7 mb-4">
                        <label class="form-label fw-semibold">Harga Jual <span class="text-danger">*</span></label>
                        <div class="input-group input-group-lg">
                            <span class="input-group-text">Rp</span>
                            <input type="number" name="harga" class="form-control" required placeholder="0">
                        </div>
                    </div>

                    <div class="col-md-5 mb-4">
                        <label class="form-label fw-semibold">Status Awal</label>
                        <select name="status_menu" class="form-select form-select-lg">
                            <option value="Tersedia">🟢 Tersedia</option>
                            <option value="Habis">🔴 Habis</option>
                        </select>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Deskripsi Menu / Komposisi</label>
                    <textarea name="deskripsi" class="form-control" rows="3" placeholder="Tulis deskripsi singkat atau racikan bahan menu (opsional)..."></textarea>
                </div>


                <div class="form-section-title mt-5">
                    <i class="bi bi-image-fill"></i> Media Visual Hidangan
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Upload Foto Menu <span class="text-danger">*</span></label>
                    <input type="file" name="foto" class="form-control" accept="image/*" required>
                    <div class="form-text mt-2">
                        <i class="bi bi-info-circle small"></i> File wajib diisi. Gunakan gambar beresolusi persegi (aspek rasio 1:1) dengan format JPG/PNG agar tampilan menu di aplikasi seragam dan presisi.
                    </div>
                </div>


                <div class="mt-5 pt-3 border-top d-flex justify-content-end gap-2">
                    <a href="index.php" class="btn btn-light border px-4 text-secondary">
                        Batal
                    </a>
                    <button type="submit" class="btn btn-chocolate px-5 shadow-sm" name="simpan">
                        <i class="bi bi-cloud-arrow-up-fill me-1"></i> Simpan Menu
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>