<?php
include '../../config/database.php';

// 1. Ambil data profil lama
$query = mysqli_query($conn, "SELECT * FROM profiles LIMIT 1");
$data = mysqli_fetch_assoc($query);

if (!$data) {
    die("Data profil tidak ditemukan di database. Pastikan database sudah terisi minimal 1 data.");
}

if (isset($_POST['update'])) {
    $nama_usaha     = $_POST['nama_usaha'];
    $deskripsi      = $_POST['deskripsi'];
    $alamat         = $_POST['alamat'];
    $whatsapp       = $_POST['whatsapp'];
    $jam_operasional= $_POST['jam_operasional'];
    $maps_link      = $_POST['maps_link'];
    $instagram      = $_POST['instagram'];
    $tiktok         = $_POST['tiktok'];
    $facebook       = $_POST['facebook'];
    $website        = $_POST['website'];

    $logo   = $data['logo'];
    $banner = $data['banner'];

    // 2. Proses Upload Logo Baru
    if ($_FILES['logo']['name'] != '') {
        $logo_nama_asli = $_FILES['logo']['name'];
        $logo = time() . '_' . preg_replace("/[^a-zA-Z0-9.\-_]/", "", $logo_nama_asli);

        if (move_uploaded_file($_FILES['logo']['tmp_name'], "../../uploads/logo/" . $logo)) {
            if (!empty($data['logo']) && file_exists("../../uploads/logo/" . $data['logo'])) {
                unlink("../../uploads/logo/" . $data['logo']);
            }
        }
    }

    // 3. Proses Upload Banner Baru
    if ($_FILES['banner']['name'] != '') {
        $banner_nama_asli = $_FILES['banner']['name'];
        $banner = time() . '_' . preg_replace("/[^a-zA-Z0-9.\-_]/", "", $banner_nama_asli);

        if (move_uploaded_file($_FILES['banner']['tmp_name'], "../../uploads/banner/" . $banner)) {
            if (!empty($data['banner']) && file_exists("../../uploads/banner/" . $data['banner'])) {
                unlink("../../uploads/banner/" . $data['banner']);
            }
        }
    }

    // 4. Update Database Menggunakan Prepared Statement
    $sql = "UPDATE profiles SET 
            nama_usaha = ?, logo = ?, banner = ?, deskripsi = ?, alamat = ?, 
            whatsapp = ?, jam_operasional = ?, maps_link = ?, instagram = ?, 
            tiktok = ?, facebook = ?, website = ? 
            WHERE id = ?";
            
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ssssssssssssi", 
        $nama_usaha, $logo, $banner, $deskripsi, $alamat, 
        $whatsapp, $jam_operasional, $maps_link, $instagram, 
        $tiktok, $facebook, $website, $data['id']
    );

    if (mysqli_stmt_execute($stmt)) {
        header("Location: index.php");
        exit();
    } else {
        echo "Gagal memperbarui data: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profil Usaha</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f4f7f6;
            color: #333;
        }
        .form-section-title {
            font-size: 1.1rem;
            font-weight: 600;
            color: #198754;
            border-bottom: 2px solid #e9ecef;
            padding-bottom: 8px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .card {
            border: none;
            border-radius: 12px;
        }
        .card-header {
            border-top-left-radius: 12px !important;
            border-top-right-radius: 12px !important;
            background: linear-gradient(135deg, #198754, #146c43);
        }
        .form-control:focus {
            border-color: #198754;
            box-shadow: 0 0 0 0.25px rgba(25, 135, 84, 0.25);
        }
        .img-preview-container {
            background-color: #f8f9fa;
            border: 1px dashed #dee2e6;
            border-radius: 8px;
            padding: 15px;
            display: inline-block;
        }
        .btn {
            border-radius: 8px;
            font-weight: 500;
            padding: 10px 20px;
        }
        .input-group-text {
            background-color: #f8f9fa;
            color: #6c757d;
        }
    </style>
</head>
<body>

<div class="container mt-5 mb-5" style="max-width: 900px;">
    
    <div class="mb-3">
        <a href="index.php" class="text-decoration-none text-success fw-medium">
            <i class="bi bi-arrow-left"></i> Kembali ke Dashboard
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-header text-white py-3">
            <div class="d-flex align-items-center gap-3">
                <div class="bg-white text-success rounded-circle d-flex align-items-center justify-content-center" style="width: 45px; height: 45px;">
                    <i class="bi bi-shop fs-4"></i>
                </div>
                <div>
                    <h4 class="mb-0 fw-bold">Pengaturan Profil Usaha</h4>
                    <small class="opacity-75">Perbarui informasi toko, media sosial, dan identitas visual usaha Anda</small>
                </div>
            </div>
        </div>
        
        <div class="card-body p-4 p-md-5">
            <form method="POST" enctype="multipart/form-data">

                <div class="form-section-title">
                    <i class="bi bi-info-circle-fill"></i> Informasi Utama
                </div>
                
                <div class="mb-4">
                    <label class="form-label fw-semibold">Nama Usaha <span class="text-danger">*</span></label>
                    <input type="text" name="nama_usaha" class="form-control form-control-lg" value="<?= htmlspecialchars($data['nama_usaha'] ?? ''); ?>" required placeholder="Masukkan nama bisnis Anda">
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Deskripsi Singkat Usaha</label>
                    <textarea name="deskripsi" class="form-control" rows="3" placeholder="Tuliskan apa yang usaha Anda tawarkan..."><?= htmlspecialchars($data['deskripsi'] ?? ''); ?></textarea>
                </div>


                <div class="form-section-title mt-5">
                    <i class="bi bi-image-fill"></i> Identitas Visual
                </div>

                <div class="row">
                    <div class="col-md-5 mb-4">
                        <label class="form-label fw-semibold">Logo Usaha</label>
                        <div class="mb-3">
                            <div class="img-preview-container text-center w-100">
                                <?php if (!empty($data['logo'])): ?>
                                    <img src="../../uploads/logo/<?= htmlspecialchars($data['logo']); ?>" style="max-height: 100px; object-fit: contain;" class="mb-2">
                                <?php else: ?>
                                    <div class="text-muted p-3"><i class="bi bi-image fs-1 d-block"></i> Belum ada logo</div>
                                <?php endif; ?>
                            </div>
                        </div>
                        <input type="file" name="logo" class="form-control" accept="image/*">
                        <div class="form-text">Rekomendasi ukuran kotak 1:1 format PNG/JPG.</div>
                    </div>

                    <div class="col-md-7 mb-4">
                        <label class="form-label fw-semibold">Banner Toko / Sampul</label>
                        <div class="mb-3">
                            <div class="img-preview-container text-center w-100">
                                <?php if (!empty($data['banner'])): ?>
                                    <img src="../../uploads/banner/<?= htmlspecialchars($data['banner']); ?>" style="max-height: 100px; width: 100%; object-fit: cover;" class="mb-2 rounded">
                                <?php else: ?>
                                    <div class="text-muted p-3"><i class="bi bi-images fs-1 d-block"></i> Belum ada banner</div>
                                <?php endif; ?>
                            </div>
                        </div>
                        <input type="file" name="banner" class="form-control" accept="image/*">
                        <div class="form-text">Rekomendasi aspek rasio landscape 16:9.</div>
                    </div>
                </div>


                <div class="form-section-title mt-4">
                    <i class="bi bi-geo-alt-fill"></i> Kontak & Operasional
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Alamat Fisik</label>
                    <textarea name="alamat" class="form-control" rows="2" placeholder="Nama jalan, nomor gedung, Rt/Rw, Kecamatan, Kota..."><?= htmlspecialchars($data['alamat'] ?? ''); ?></textarea>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-4">
                        <label class="form-label fw-semibold">No. WhatsApp</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-whatsapp text-success"></i></span>
                            <input type="text" name="whatsapp" class="form-control" value="<?= htmlspecialchars($data['whatsapp'] ?? ''); ?>" placeholder="Contoh: 08123456789">
                        </div>
                    </div>
                    <div class="col-md-6 mb-4">
                        <label class="form-label fw-semibold">Jam Operasional</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-clock"></i></span>
                            <input type="text" name="jam_operasional" class="form-control" value="<?= htmlspecialchars($data['jam_operasional'] ?? ''); ?>" placeholder="Contoh: Senin - Sabtu (08.00 - 17.00)">
                        </div>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Link Google Maps</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-map text-danger"></i></span>
                        <input type="text" name="maps_link" class="form-control" value="<?= htmlspecialchars($data['maps_link'] ?? ''); ?>" placeholder="https://maps.app.goo.gl/...">
                    </div>
                </div>


                <div class="form-section-title mt-5">
                    <i class="bi bi-globe"></i> Media Sosial & Website
                </div>

                <div class="row">
                    <div class="col-md-6 mb-4">
                        <label class="form-label">Instagram</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-instagram text-danger"></i></span>
                            <input type="text" name="instagram" class="form-control" value="<?= htmlspecialchars($data['instagram'] ?? ''); ?>" placeholder="Username tanpa @">
                        </div>
                    </div>
                    <div class="col-md-6 mb-4">
                        <label class="form-label">TikTok</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-tiktok text-dark"></i></span>
                            <input type="text" name="tiktok" class="form-control" value="<?= htmlspecialchars($data['tiktok'] ?? ''); ?>" placeholder="Username tanpa @">
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-4">
                        <label class="form-label">Facebook</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-facebook text-primary"></i></span>
                            <input type="text" name="facebook" class="form-control" value="<?= htmlspecialchars($data['facebook'] ?? ''); ?>" placeholder="Nama Halaman / Akun">
                        </div>
                    </div>
                    <div class="col-md-6 mb-4">
                        <label class="form-label">Website Resmi</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-link-45deg"></i></span>
                            <input type="url" name="website" class="form-control" value="<?= htmlspecialchars($data['website'] ?? ''); ?>" placeholder="https://www.tokomu.com">
                        </div>
                    </div>
                </div>

                <div class="mt-5 pt-3 border-top d-flex gap-2 justify-content-end">
                    <a href="index.php" class="btn btn-light border px-4 text-secondary">
                        <i class="bi bi-x"></i> Batal
                    </a>
                    <button type="submit" class="btn btn-success px-5 shadow-sm" name="update">
                        <i class="bi bi-check-circle-fill me-1"></i> Simpan Perubahan
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>