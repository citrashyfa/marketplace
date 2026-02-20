<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Database Pelanggan | Citra Boutique</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        :root { 
            --citra-maroon: #C17070; 
            --citra-dark: #A65D5D;
            --citra-soft: #FDF2F2;
        }
        body { background-color: #F9FAFB; font-family: 'Plus Jakarta Sans', sans-serif; }
        
        .navbar-citra { 
            background-color: var(--citra-maroon); 
            padding: 1rem 0;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        .card-custom { 
            border: none; 
            border-radius: 25px; 
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            background: white;
        }

        .user-icon {
            width: 45px; height: 45px;
            background: var(--citra-soft);
            color: var(--citra-maroon);
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-weight: 800;
        }

        /* Stats Badges */
        .order-count { background-color: #FFF0F3; color: #FF4D6D; border-radius: 8px; padding: 4px 10px; font-size: 0.8rem; font-weight: 700; display: inline-block; }
        .order-total { color: #2D6A4F; font-size: 0.85rem; font-weight: 700; display: block; margin-top: 3px; }

        .badge-aktif { background-color: #E8F5E9; color: #2E7D32; border-radius: 8px; padding: 5px 12px; font-size: 0.75rem; font-weight: 700; }
        .badge-blokir { background-color: #FFEBEE; color: #C62828; border-radius: 8px; padding: 5px 12px; font-size: 0.75rem; font-weight: 700; }
        
        .table thead th { 
            background: #FAFAFA; 
            color: #9E9E9E; 
            font-size: 0.7rem; 
            text-transform: uppercase; 
            letter-spacing: 1px;
            border: none;
            padding: 15px;
        }

        .btn-action {
            width: 32px; height: 32px;
            display: inline-flex; align-items: center; justify-content: center;
            border-radius: 8px; border: none; transition: all 0.2s;
            text-decoration: none;
        }
        .btn-edit { background: #E3F2FD; color: #1976D2; }
        .btn-block { background: #FFF3E0; color: #EF6C00; }
        .btn-unblock { background: #E8F5E9; color: #2E7D32; }
        .btn-delete { background: #FFEBEE; color: #C62828; }
        
        .btn-action:hover { transform: translateY(-2px); filter: brightness(0.9); color: inherit; }

        .citra-swal-popup { border-radius: 25px !important; }
        .citra-swal-btn { border-radius: 10px !important; padding: 10px 25px !important; }
    </style>
</head>
<body>

<nav class="navbar-citra mb-5">
    <div class="container d-flex justify-content-between align-items-center">
        <span class="text-white fw-bold fs-5"><i class="fas fa-gem me-2"></i> MANAJEMEN PELANGGAN</span>
        <a href="<?= site_url('kasus/admin_dashboard') ?>" class="btn btn-sm btn-light rounded-pill px-4 fw-bold shadow-sm" style="color: var(--citra-maroon);">
            <i class="fas fa-arrow-left me-1"></i> Dashboard
        </a>
    </div>
</nav>

<div class="container pb-5">
    <?php if($this->session->flashdata('success')): ?>
        <input type="hidden" id="flashdata-success" value="<?= $this->session->flashdata('success') ?>">
    <?php endif; ?>

    <div class="card card-custom p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="fw-bold m-0" style="color: #333;">Database Member</h4>
                <p class="text-muted small">Kelola informasi pelanggan butik anda di sini.</p>
            </div>
            <div class="badge rounded-pill px-3 py-2" style="background: var(--citra-maroon);">
                <i class="fas fa-users me-1"></i> <?= count($users) ?> Member Terdaftar
            </div>
        </div>

        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th class="ps-4">Profile</th>
                        <th>Kontak & Lokasi</th>
                        <th>Aktivitas Belanja</th>
                        <th class="text-center">Status</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($users as $u): 
                        $id_p = $u->id_pelanggan ?? $u->id ?? 0;
                        $is_blocked = (isset($u->status) && $u->status == 'Diblokir');
                    ?>
                    <tr style="border-bottom: 1px solid #F5F5F5;">
                        <td class="ps-4 py-4">
                            <div class="d-flex align-items-center">
                                <div class="user-icon me-3 shadow-sm">
                                    <?= strtoupper(substr($u->nama_pelanggan ?? $u->nama_pembeli ?? 'U', 0, 1)) ?>
                                </div>
                                <div>
                                    <div class="fw-bold text-dark"><?= $u->nama_pelanggan ?? $u->nama_pembeli ?? 'Tanpa Nama' ?></div>
                                    <div class="small text-muted">@<?= $u->username ?? 'pembeli' ?></div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="small mb-1">
                                <i class="fab fa-whatsapp text-success me-2"></i><?= $u->whatsapp ?? $u->no_telp ?? '-' ?>
                            </div>
                            <div class="small text-muted">
                                <i class="fas fa-map-marker-alt me-2" style="color: var(--citra-maroon);"></i><?= $u->alamat ?? '-' ?>
                            </div>
                        </td>
                        <td>
                            <div class="order-count">
                                <?= $u->total_order ?? '0' ?> Order
                            </div>
                            <div class="order-total">
                                Rp <?= number_format($u->total_belanja ?? 0, 0, ',', '.') ?>
                            </div>
                        </td>
                        <td class="text-center">
                            <?php if($is_blocked): ?>
                                <span class="badge-blokir">Terblokir</span>
                            <?php else: ?>
                                <span class="badge-aktif">Aktif</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-center">
                            <div class="d-flex justify-content-center gap-2">
                                <a href="<?= site_url('kasus/edit_user/'.$id_p) ?>" class="btn-action btn-edit"><i class="fas fa-pen fa-sm"></i></a>
                                
                                <?php if($is_blocked): ?>
                                    <a href="javascript:void(0)" onclick="tengahConfirm('<?= site_url('kasus/status_user/'.$id_p.'/Aktif') ?>', 'Aktifkan Akun?', 'Member ini akan bisa belanja lagi.', 'info', 'Ya, Aktifkan!')" class="btn-action btn-unblock"><i class="fas fa-lock-open fa-sm"></i></a>
                                <?php else: ?>
                                    <a href="javascript:void(0)" onclick="tengahConfirm('<?= site_url('kasus/status_user/'.$id_p.'/Diblokir') ?>', 'Blokir Akun?', 'Member tidak akan bisa akses akun.', 'warning', 'Ya, Blokir!')" class="btn-action btn-block"><i class="fas fa-lock fa-sm"></i></a>
                                <?php endif; ?>

                                <a href="javascript:void(0)" onclick="tengahConfirm('<?= site_url('kasus/hapus_user/'.$id_p) ?>', 'Hapus Permanen?', 'Data tidak bisa dikembalikan!', 'error', 'Ya, Hapus!')" class="btn-action btn-delete"><i class="fas fa-trash-alt fa-sm"></i></a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    function tengahConfirm(url, judul, teks, ikon, tombolKonfirmasi) {
        Swal.fire({
            title: judul,
            text: teks,
            icon: ikon,
            showCancelButton: true,
            confirmButtonColor: ikon === 'error' ? '#C62828' : '#C17070',
            cancelButtonColor: '#6e7881',
            confirmButtonText: tombolKonfirmasi,
            cancelButtonText: 'Batal',
            reverseButtons: true,
            customClass: { popup: 'citra-swal-popup', confirmButton: 'citra-swal-btn', cancelButton: 'citra-swal-btn' }
        }).then((result) => { if (result.isConfirmed) { window.location.href = url; } })
    }

    const flashData = document.getElementById('flashdata-success');
    if (flashData) {
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: flashData.value,
            showConfirmButton: false,
            timer: 2000,
            customClass: { popup: 'citra-swal-popup' }
        });
    }
</script>
</body>
</html>