<?php
include '../../config/database.php';

$id = $_GET['id'] ?? '';
$id = mysqli_real_escape_string($conn, $id);

$data = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT * FROM menus WHERE id='$id'")
);

if (!$data) {
    die("Data menu tidak ditemukan.");
}

$kategori = mysqli_query($conn, "SELECT * FROM categories");

if (isset($_POST['update'])) {

    $nama        = mysqli_real_escape_string($conn, $_POST['nama_menu']);
    $kategori_id = mysqli_real_escape_string($conn, $_POST['kategori_id']);
    $harga       = mysqli_real_escape_string($conn, $_POST['harga']);
    $deskripsi   = mysqli_real_escape_string($conn, $_POST['deskripsi']);
    $status      = mysqli_real_escape_string($conn, $_POST['status_menu']);
    
    $foto = $data['foto']; 

    if ($_FILES['foto']['name'] != '') {
        if (!empty($data['foto']) && file_exists("../../uploads/menu/" . $data['foto'])) {
            unlink("../../uploads/menu/" . $data['foto']);
        }

        $foto_nama_asli = $_FILES['foto']['name'];
        $foto = time() . '_' . preg_replace("/[^a-zA-Z0-9.\-_]/", "", $foto_nama_asli);
        $tmp  = $_FILES['foto']['tmp_name'];

        move_uploaded_file($tmp, "../../uploads/menu/" . $foto);
    }

    mysqli_query($conn, "
        UPDATE menus SET
            kategori_id='$kategori_id',
            nama_menu='$nama',
            harga='$harga',
            foto='$foto',
            deskripsi='$deskripsi',
            status_menu='$status'
        WHERE id='$id'
    ");

    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Menu Kuliner</title>
    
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
        .text-chocolate {
            color: #6f4e37;
        }
        .card {
            border: none;
            border-radius: 16px;
            background-color: #ffffff;
        }
        .card-header {
            border-top-left-radius: 16px !important;
            border-top-right-radius: 16px !important;
            background: linear-gradient(135deg, #5c4033, #3d2b1f); /* Cokelat Elegan */
        }
        .form-section-title {
            font-size: 1rem;
            font-weight: 600;
            color: #5c4033;
            border-bottom: 2px solid #f0e6d2; /* Garis Cream Tua */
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
        .img-preview-box {
            background-color: #fbf9f5;
            border: 2px dashed #d7ccc8;
            border-radius: 12px;
            padding: 12px;
            display: inline-block;
        }
        .img-preview-box img {
            width: 140px;
            height: 140px;
            object-fit: cover;
            border-radius: 8px;
        }
        .input-group-text {
            background-color: #f7f1e5;
            color: #5c4033;
            border-color: #ced4da;
        }
        .btn-chocolate {
            background-color: #6f4e37;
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
                <div class="bg-white text-dark rounded-circle d-flex align-items-center justify-content-center shadow-sm" style="width: 48px; height: 48px; color: #5c4033 !important;">
                    <i class="bi bi-pencil-square fs-4"></i>
                </div>
                <div>
                    <h4 class="mb-0 fw-bold">Edit Detail Menu</h4>
                    <p class="mb-0 opacity-75 small">Perbarui data item hidangan, klasifikasi kategori, harga, dan ketersediaan stok</p>
                </div>
            </div>
        </div>

        <div class="card-body p-4 p-md-5">
            <form method="POST" enctype="multipart/form-data">

                <div class="form-section-title">
                    <i class="bi bi-egg-fried"></i> Informasi Detail Menu
                </div>

                <div class="row">
                    <div class="col-md-7 mb-4">
                        <label class="form-label fw-semibold">Nama Menu <span class="text-danger">*</span></label>
                        <input type="text" name="nama_menu" class="form-control form-control-lg" value="<?= htmlspecialchars($data['nama_menu']); ?>" required>
                    </div>

                    <div class="col-md-5 mb-4">
                        <label class="form-label fw-semibold">Kategori <span class="text-danger">*</span></label>
                        <select name="kategori_id" class="form-select form-select-lg" required>
                            <?php while($k = mysqli_fetch_assoc($kategori)){ ?>
                                <option value="<?= $k['id']; ?>" <?= ($k['id'] == $data['kategori_id']) ? 'selected' : ''; ?>>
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
                            <input type="number" name="harga" class="form-control" value="<?= $data['harga']; ?>" required>
                        </div>
                    </div>

                    <div class="col-md-5 mb-4">
                        <label class="form-label fw-semibold">Status Ketersediaan</label>
                        <select name="status_menu" class="form-select form-select-lg">
                            <option value="Tersedia" <?= ($data['status_menu'] == 'Tersedia') ? 'selected' : ''; ?>>🟢 Tersedia</option>
                            <option value="Habis" <?= ($data['status_menu'] == 'Habis') ? 'selected' : ''; ?>>🔴 Habis</option>
                        </select>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Deskripsi Menu / Komposisi</label>
                    <textarea name="deskripsi" class="form-control" rows="3"><?= htmlspecialchars($data['deskripsi']); ?></textarea>
                </div>

                <div class="form-section-title mt-5">
                    <i class="bi bi-image-fill"></i> Foto Hidangan
                </div>

                <div class="row align-items-center">
                    <div class="col-sm-4 mb-3 mb-sm-0 text-center text-sm-start">
                        <label class="form-label d-block fw-semibold mb-2">Foto Saat Ini</label>
                        <div class="img-preview-box">
                            <?php if(!empty($data['foto']) && file_exists("../../uploads/menu/" . $data['foto'])): ?>
                                <img src="../../uploads/menu/<?= $data['foto']; ?>" alt="Foto Menu">
                            <?php else: ?>
                                <div class="d-flex align-items-center justify-content-center text-muted bg-secondary-subtle rounded" style="width: 140px; height: 140px;">
                                    <i class="bi bi-image fs-1"></i>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="col-sm-8">
                        <label class="form-label fw-semibold">Ganti Foto Baru</label>
                        <input type="file" name="foto" class="form-control" accept="image/*">
                        <div class="form-text mt-2 text-muted">
                            <i class="bi bi-info-circle small"></i> Biarkan kosong jika tidak ingin mengubah foto hidangan.
                        </div>
                    </div>
                </div>

                <div class="mt-5 pt-3 border-top d-flex justify-content-end gap-2">
                    <a href="index.php" class="btn btn-light border px-4 text-secondary">Batal</a>
                    <button type="submit" class="btn btn-chocolate px-5 shadow-sm" name="update">
                        <i class="bi bi-floppy-fill me-1"></i> Simpan Perubahan
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>