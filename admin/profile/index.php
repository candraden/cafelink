<?php
include '../../config/database.php';

// Ambil data profil lama
$query = mysqli_query($conn, "SELECT * FROM profiles LIMIT 1");
$data = mysqli_fetch_assoc($query);

if(isset($_POST['update'])){

    $nama_usaha = $_POST['nama_usaha'];
    $deskripsi = $_POST['deskripsi'];
    $alamat = $_POST['alamat'];
    $whatsapp = $_POST['whatsapp'];
    $jam_operasional = $_POST['jam_operasional'];
    $maps_link = $_POST['maps_link'];
    $instagram = $_POST['instagram'];
    $tiktok = $_POST['tiktok'];
    $facebook = $_POST['facebook'];
    $website = $_POST['website'];

    $logo = $data['logo'];
    $banner = $data['banner'];

    if($_FILES['logo']['name'] != ''){
        // Ambil nama file dan bersihkan karakter aneh
        $logo_nama_asli = $_FILES['logo']['name'];
        $logo = time().'_'.preg_replace("/[^a-zA-Z0-9.\-_]/", "", $logo_nama_asli);

        if(move_uploaded_file($_FILES['logo']['tmp_name'], "../../uploads/logo/".$logo)) {
            // Hapus file logo lama di server jika ada file baru
            if(!empty($data['logo']) && file_exists("../../uploads/logo/".$data['logo'])) {
                unlink("../../uploads/logo/".$data['logo']);
            }
        }
    }

    if($_FILES['banner']['name'] != ''){
        // Ambil nama file dan bersihkan karakter aneh
        $banner_nama_asli = $_FILES['banner']['name'];
        $banner = time().'_'.preg_replace("/[^a-zA-Z0-9.\-_]/", "", $banner_nama_asli);

        if(move_uploaded_file($_FILES['banner']['tmp_name'], "../../uploads/banner/".$banner)){
            // Hapus file banner lama di server jika ada file baru
            if(!empty($data['banner']) && file_exists("../../uploads/banner/".$data['banner'])) {
                unlink("../../uploads/banner/".$data['banner']);
            }
        }
    }

    // Menggunakan real_escape_string dasar untuk keamanan query bawaan Anda
    $nama_usaha = mysqli_real_escape_string($conn, $nama_usaha);
    $deskripsi = mysqli_real_escape_string($conn, $deskripsi);
    $alamat = mysqli_real_escape_string($conn, $alamat);
    $whatsapp = mysqli_real_escape_string($conn, $whatsapp);
    $jam_operasional = mysqli_real_escape_string($conn, $jam_operasional);
    $maps_link = mysqli_real_escape_string($conn, $maps_link);
    $instagram = mysqli_real_escape_string($conn, $instagram);
    $tiktok = mysqli_real_escape_string($conn, $tiktok);
    $facebook = mysqli_real_escape_string($conn, $facebook);
    $website = mysqli_real_escape_string($conn, $website);

    mysqli_query($conn,"
    UPDATE profiles SET
    nama_usaha='$nama_usaha',
    logo='$logo',
    banner='$banner',
    deskripsi='$deskripsi',
    alamat='$alamat',
    whatsapp='$whatsapp',
    jam_operasional='$jam_operasional',
    maps_link='$maps_link',
    instagram='$instagram',
    tiktok='$tiktok',
    facebook='$facebook',
    website='$website'
    WHERE id='".$data['id']."'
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
    <title>Profil Usaha</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        /* Variabel Warna Tema Kafe (Cokelat & Cream) */
        :root {
            --bg-cream-light: #fdfbf7;
            --bg-cream-dark: #f5efe6;
            --text-dark-coffee: #2c1a11;
            --coffee-primary: #78350f; /* Amber 900 */
            --coffee-secondary: #a16207; /* Amber 700 */
            --coffee-accent: #b45309;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-cream-dark);
            color: var(--text-dark-coffee);
        }
        .text-coffee-link {
            color: var(--coffee-secondary);
            font-weight: 500;
            transition: color 0.2s;
        }
        .text-coffee-link:hover {
            color: var(--coffee-primary);
        }
        .card {
            border: 1px solid rgba(161, 98, 7, 0.12);
            border-radius: 16px;
            background-color: #ffffff;
        }
        .card-header {
            border-top-left-radius: 16px !important;
            border-top-right-radius: 16px !important;
            /* Gradient Header Cokelat Espresso Premium */
            background: linear-gradient(135deg, #451a03, #78350f);
        }
        .form-section-title {
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--coffee-primary);
            border-bottom: 2px solid #ebd9c0;
            padding-bottom: 6px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .form-control:focus {
            border-color: var(--coffee-secondary);
            box-shadow: 0 0 0 0.25rem rgba(161, 98, 7, 0.15);
        }
        .img-preview-box {
            background-color: var(--bg-cream-light);
            border: 2px dashed #d1c2b0;
            border-radius: 12px;
            padding: 12px;
            display: inline-block;
        }
        .input-group-text {
            background-color: var(--bg-cream-light);
            color: #7c6e65;
            border-color: #dee2e6;
        }
        /* Kustomisasi tombol utama cokelat */
        .btn-coffee {
            background-color: var(--coffee-primary);
            color: #ffffff;
            border: none;
            transition: all 0.2s;
        }
        .btn-coffee:hover {
            background-color: #451a03;
            color: #ffffff;
            box-shadow: 0 4px 12px rgba(69, 26, 3, 0.2);
        }
        .btn {
            border-radius: 8px;
            font-weight: 500;
            padding: 10px 24px;
        }
        .text-danger-custom {
            color: #b91c1c;
        }
    </style>
</head>
<body>

<div class="container mt-5 mb-5" style="max-width: 900px;">

    <div class="mb-3">
        <a href="../dashboard.php" class="text-decoration-none text-coffee-link">
            <i class="bi bi-arrow-left"></i> Kembali ke Dashboard
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-header text-white py-4 px-4">
            <div class="d-flex align-items-center gap-3">
                <div class="bg-white rounded-circle d-flex align-items-center justify-content-center shadow-sm" style="width: 48px; height: 48px; color: var(--coffee-primary);">
                    <i class="bi bi-shop-window fs-4"></i>
                </div>
                <div>
                    <h4 class="mb-0 fw-bold">Pengaturan Profil Usaha</h4>
                    <p class="mb-0 opacity-75 small">Kelola informasi identitas, kontak, operasional, dan tautan sosial media toko Anda</p>
                </div>
            </div>
        </div>

        <div class="card-body p-4 p-md-5">
            <form method="POST" enctype="multipart/form-data">

                <div class="form-section-title">
                    <i class="bi bi-info-circle-fill"></i> Informasi Identitas Bisnis
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Nama Usaha <span class="text-danger-custom">*</span></label>
                    <input type="text" name="nama_usaha" class="form-control form-control-lg" value="<?= htmlspecialchars($data['nama_usaha']); ?>" required placeholder="Masukkan nama toko/perusahaan">
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Deskripsi Singkat</label>
                    <textarea name="deskripsi" class="form-control" rows="3" placeholder="Gambarkan bidang usaha Anda..."><?= htmlspecialchars($data['deskripsi']); ?></textarea>
                </div>

                <div class="form-section-title mt-5">
                    <i class="bi bi-image-fill"></i> Media & Gambar Profil
                </div>

                <div class="row">
                    <div class="col-md-5 mb-4">
                        <label class="form-label fw-semibold">Logo Toko</label>
                        <div class="d-block mb-2">
                            <div class="img-preview-box text-center w-100">
                                <?php if($data['logo']){ ?>
                                    <img src="../../uploads/logo/<?= $data['logo']; ?>" style="max-height: 100px; max-width: 100%; object-fit: contain;">
                                <?php } else { ?>
                                    <div class="py-3 text-muted small" style="color: #8c7e74 !important;"><i class="bi bi-patch-question fs-2 d-block"></i> Belum ada logo</div>
                                <?php } ?>
                            </div>
                        </div>
                        <input type="file" name="logo" class="form-control" accept="Logo">
                        <div class="form-text">Format: JPG, PNG. Aspek rasio disarankan 1:1.</div>
                    </div>

                    <div class="col-md-7 mb-4">
                        <label class="form-label fw-semibold">Banner Utama</label>
                        <div class="d-block mb-2">
                            <div class="img-preview-box text-center w-100">
                                <?php if($data['banner']){ ?>
                                    <img src="../../uploads/banner/<?= $data['banner']; ?>" class="rounded" style="max-height: 100px; width: 100%; object-fit: cover;">
                                <?php } else { ?>
                                    <div class="py-3 text-muted small" style="color: #8c7e74 !important;"><i class="bi bi-images fs-2 d-block"></i> Belum ada banner</div>
                                <?php } ?>
                            </div>
                        </div>
                        <input type="file" name="banner" class="form-control" accept="image/*">
                        <div class="form-text">Format: JPG, PNG. Rekomendasi landscape (16:9).</div>
                    </div>
                </div>

                <div class="form-section-title mt-4">
                    <i class="bi bi-telephone-fill"></i> Hubungi & Operasional Toko
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Alamat Lengkap</label>
                    <textarea name="alamat" class="form-control" rows="2" placeholder="Tulis jalan, nomor, RT/RW, kecamatan, dan kota..."><?= htmlspecialchars($data['alamat']); ?></textarea>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-4">
                        <label class="form-label fw-semibold">Nomor WhatsApp</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-whatsapp" style="color: #25d366;"></i></span>
                            <input type="text" name="whatsapp" class="form-control" value="<?= htmlspecialchars($data['whatsapp']); ?>" placeholder="Contoh: 08123456789">
                        </div>
                    </div>
                    
                    <div class="col-md-6 mb-4">
                        <label class="form-label fw-semibold">Jam Operasional</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-clock" style="color: var(--coffee-accent);"></i></span>
                            <input type="text" name="jam_operasional" class="form-control" value="<?= htmlspecialchars($data['jam_operasional']); ?>" placeholder="Contoh: Senin - Sabtu (08:00 - 20:00)">
                        </div>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Tautan Google Maps</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-geo-alt text-danger"></i></span>
                        <input type="text" name="maps_link" class="form-control" value="<?= htmlspecialchars($data['maps_link']); ?>" placeholder="https://maps.google.com/...">
                    </div>
                </div>

                <div class="form-section-title mt-5">
                    <i class="bi bi-globe"></i> Media Sosial & Situs Web
                </div>

                <div class="row">
                    <div class="col-md-6 mb-4">
                        <label class="form-label">Instagram</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-instagram text-danger"></i></span>
                            <input type="url" name="instagram" class="form-control" value="<?= htmlspecialchars($data['instagram']); ?>" placeholder="https://www.instagram.com/cafelink_?utm_source=qr&igsh=MWsybnd5eGZ0cW00Nw==">                        </div>
                    </div>

                    <div class="col-md-6 mb-4">
                        <label class="form-label">TikTok</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-tiktok text-dark"></i></span>
                            <input type="url" name="tiktok" class="form-control" value="<?= htmlspecialchars($data['tiktok']); ?>" placeholder="https://tiktok.com/@username">
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-4">
                        <label class="form-label">Facebook</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-facebook text-primary"></i></span>
                            <input type="text" name="facebook" class="form-control" value="<?= htmlspecialchars($data['facebook']); ?>" placeholder="Nama halaman/akun">
                        </div>
                    </div>

                    <div class="col-md-6 mb-4">
                        <label class="form-label">Website Resmi</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-link-45deg" style="color: var(--coffee-secondary);"></i></span>
                            <input type="url" name="website" class="form-control" value="<?= htmlspecialchars($data['website']); ?>" placeholder="https://www.tokomu.com">
                        </div>
                    </div>
                </div>

                <div class="mt-5 pt-3 border-top d-flex justify-content-end gap-2">
    <a href="index.php" class="btn btn-outline-secondary px-4">
        <i class="bi bi-x-circle me-1"></i> Batal
    </a>

    <button type="submit" class="btn btn-coffee px-5 shadow-sm" name="update">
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