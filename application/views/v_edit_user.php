<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Pelanggan | Citra Boutique Luxury</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root { 
            --pink-luxury: #db2777; 
            --pink-soft: #fbcfe8; 
            --pink-accent: #be185d;
            --dark-boutique: #4d0a25; 
        }
        body { 
            background: linear-gradient(135deg, #fff5f7 0%, #fbcfe8 100%); 
            font-family: 'Segoe UI', sans-serif; 
            min-height: 100vh;
            display: flex;
            align-items: center;
        }
        .card-edit {
            border: none;
            border-radius: 25px;
            box-shadow: 0 15px 35px rgba(219, 39, 119, 0.15);
            background: white;
            overflow: hidden;
            max-width: 500px;
            width: 100%;
            margin: auto;
        }
        .card-header-pink {
            background: linear-gradient(45deg, var(--pink-luxury), var(--pink-accent));
            color: white;
            padding: 30px;
            text-align: center;
            border: none;
        }
        .form-control {
            border-radius: 12px;
            border: 1px solid var(--pink-soft);
            padding: 12px 15px;
        }
        .form-control:focus {
            border-color: var(--pink-luxury);
            box-shadow: 0 0 0 0.25 dark-boutiquerem rgba(219, 39, 119, 0.1);
        }
        .btn-save {
            background: var(--pink-luxury);
            color: white;
            border-radius: 12px;
            padding: 12px;
            font-weight: bold;
            transition: 0.3s;
            border: none;
            width: 100%;
        }
        .btn-save:hover {
            background: var(--pink-accent);
            transform: translateY(-2px);
            color: white;
        }
        .btn-back {
            color: var(--pink-luxury);
            text-decoration: none;
            font-size: 0.9rem;
            transition: 0.3s;
        }
        .btn-back:hover {
            color: var(--dark-boutique);
        }
        label {
            color: var(--dark-boutique);
            font-weight: 600;
            margin-bottom: 8px;
            margin-left: 5px;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="card-edit animated fadeIn">
        <div class="card-header-pink">
            <i class="fas fa-user-edit fa-3x mb-3"></i>
            <h4 class="fw-bold m-0">Edit Profile Pelanggan</h4>
            <small class="opacity-75">Update informasi member Citra Boutique</small>
        </div>
        
        <div class="card-body p-4 p-md-5">
            <?php 
                // Deteksi ID lagi untuk form action
                $id_val = $u->id_pelanggan ?? $u->id ?? 0; 
                echo form_open('kasus/proses_edit_user'); 
            ?>
                <input type="hidden" name="id" value="<?= $id_val ?>">

                <div class="mb-3">
                    <label><i class="fas fa-tag me-2"></i>Nama Lengkap</label>
                    <input type="text" name="nama" class="form-control" 
                           value="<?= $u->nama_pembeli ?? $u->nama_pelanggan ?? $u->nama ?>" required>
                </div>

                <div class="mb-3">
                    <label><i class="fab fa-whatsapp me-2"></i>Nomor WhatsApp</label>
                    <input type="text" name="whatsapp" class="form-control" 
                           value="<?= $u->whatsapp ?? $u->telp_penerima ?? '' ?>" required>
                </div>

                <div class="mb-4">
                    <label><i class="fas fa-map-marked-alt me-2"></i>Alamat Lengkap</label>
                    <textarea name="alamat" class="form-control" rows="3" required><?= $u->alamat_lengkap ?? $u->alamat ?? '' ?></textarea>
                </div>

                <button type="submit" class="btn btn-save mb-3">
                    <i class="fas fa-save me-2"></i> Simpan Perubahan
                </button>

                <div class="text-center">
                    <a href="<?= base_url('index.php/kasus/admin_users') ?>" class="btn-back">
                        <i class="fas fa-arrow-left me-1"></i> Kembali ke Daftar Pelanggan
                    </a>
                </div>
            <?php echo form_close(); ?>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>