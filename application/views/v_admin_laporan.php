<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Boutique Control Panel | Citra Boutique</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Montserrat:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        :root {
            --gold: #c5a059;
            --dark: #1e1e26;
            --soft-bg: #f4f7f6;
            --accent: #ff6b6b;
            --success-soft: #e8f5e9;
        }

        body { font-family: 'Montserrat', sans-serif; background: var(--soft-bg); color: #333; }
        
        .top-nav {
            background: white;
            padding: 15px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 15px rgba(0,0,0,0.05);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .brand { font-family: 'Playfair Display', serif; font-size: 1.5rem; color: var(--dark); }

        .stat-card {
            background: white;
            border-radius: 20px;
            padding: 20px;
            display: flex;
            align-items: center;
            border: none;
            box-shadow: 0 5px 15px rgba(0,0,0,0.02);
            margin-bottom: 30px;
            transition: 0.3s;
            height: 100px;
        }
        .stat-card:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0,0,0,0.05); }
        
        .stat-icon {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
            font-size: 1.2rem;
        }

        .main-card {
            background: white;
            border-radius: 25px;
            border: none;
            box-shadow: 0 10px 40px rgba(0,0,0,0.03);
            overflow: hidden;
            margin-bottom: 50px;
        }

        .table thead th {
            background: #fafafa;
            border: none;
            padding: 20px;
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: #aaa;
        }

        .table td { padding: 25px 20px; vertical-align: middle !important; border-top: 1px solid #f8f8f8; }

        .need-attention { background-color: #fff9eb !important; transition: 0.3s; }

        .pay-badge { padding: 8px 15px; border-radius: 10px; font-size: 0.7rem; font-weight: 700; display: inline-block; }
        .pay-tf { background: #eef2ff; color: #4338ca; border: 1px solid #e0e7ff; }
        .pay-cod { background: #fff7ed; color: #9a3412; border: 1px solid #ffedd5; }

        .btn-view-proof { font-size: 10px; text-decoration: underline; color: var(--gold); cursor: pointer; font-weight: 600; transition: 0.2s; }
        .btn-view-proof:hover { color: #8a6d3b; }

        .btn-quick-confirm {
            font-size: 9px;
            padding: 2px 8px;
            border-radius: 5px;
            margin-left: 5px;
            vertical-align: middle;
        }

        .btn-manage {
            background: var(--dark);
            color: white;
            border-radius: 12px;
            padding: 8px 20px;
            font-size: 0.8rem;
            border: none;
            transition: 0.3s;
        }
        .btn-manage:hover { background: #444; color: white; transform: translateY(-2px); }

        .address-text { font-size: 0.75rem; color: #888; margin-top: 5px; line-height: 1.4; }
        .product-tag { background: #fdfaf5; border-left: 3px solid var(--gold); padding: 10px; border-radius: 8px; font-size: 0.8rem; }

        .blink { animation: blinker 1.5s linear infinite; }
        @keyframes blinker { 50% { opacity: 0.4; } }

        @media print { .no-print { display: none !important; } .container-fluid { padding: 0 !important; } .main-card { box-shadow: none; border: 1px solid #eee; } }
    </style>
</head>
<body>

<?php 
    // Logika Hitung Statistik
    $total_pesanan = count($laporan);
    $done = 0;
    $fail = 0;
    $omzet = 0;
    foreach($laporan as $l) {
        if($l->status == 'Selesai') $done++;
        if($l->status == 'Dibatalkan') $fail++;
        // Hitung omzet hanya dari pesanan yang tidak dibatalkan
        if($l->status != 'Dibatalkan' && $l->status != 'Menunggu Pembayaran') {
            $omzet += $l->total_akhir;
        }
    }
?>

<div class="top-nav no-print">
    <div class="brand">Citra Boutique <span style="font-weight: 300; font-size: 1rem;">| Admin Panel</span></div>
    <div>
        <a href="<?= base_url('index.php/kasus/admin_dashboard') ?>" class="btn btn-light btn-sm rounded-pill px-4 mr-2 border">Dashboard</a>
        <button onclick="window.print()" class="btn btn-dark btn-sm rounded-pill px-4"><i class="fas fa-print mr-2"></i>Print Report</button>
    </div>
</div>

<div class="container-fluid py-4 px-lg-5">
    
    <div class="row no-print">
        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-icon bg-warning text-white shadow-sm"><i class="fas fa-wallet"></i></div>
                <div><div class="text-muted small font-weight-bold">Estimasi Omzet</div><div class="h6 m-0 font-weight-bold">Rp <?= number_format($omzet, 0, ',', '.'); ?></div></div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-icon bg-primary text-white shadow-sm"><i class="fas fa-shopping-cart"></i></div>
                <div><div class="text-muted small font-weight-bold">Total Order</div><div class="h5 m-0 font-weight-bold"><?= $total_pesanan; ?></div></div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-icon bg-success text-white shadow-sm"><i class="fas fa-check-circle"></i></div>
                <div><div class="text-muted small font-weight-bold">Selesai</div><div class="h5 m-0 font-weight-bold"><?= $done; ?></div></div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-icon bg-danger text-white shadow-sm"><i class="fas fa-times-circle"></i></div>
                <div><div class="text-muted small font-weight-bold">Dibatalkan</div><div class="h5 m-0 font-weight-bold text-danger"><?= $fail; ?></div></div>
            </div>
        </div>
    </div>

    <div class="main-card">
        <div class="px-4 py-3 bg-white border-bottom d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-dark uppercase" style="letter-spacing: 1px;">Log Transaksi Terkini</h6>
            <span class="badge badge-light border text-muted px-3 py-2 no-print" style="font-size: 9px;">DATABASE SYNC ACTIVE</span>
        </div>
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th width="50">ID</th>
                        <th>Pelanggan & Alamat</th>
                        <th>Detail Produk</th>
                        <th>Pembayaran & Bukti</th>
                        <th>Status</th>
                        <th class="text-center no-print">Kelola</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($laporan)): ?>
                        <tr><td colspan="6" class="text-center py-5 text-muted italic">Belum ada data pesanan masuk.</td></tr>
                    <?php else: ?>
                        <?php foreach($laporan as $row): 
                            // 1. Ambil file bukti (kolom 'file')
                            $has_proof = !empty($row->file); 
                            
                            // 2. Logic Atensi (Muncul kedap-kedip jika ada bukti tapi belum di-finish)
                            $is_active = ($row->status != 'Selesai' && $row->status != 'Dibatalkan');
                            $need_check = ($has_proof && $is_active);
                        ?>
                        <tr class="<?= $need_check ? 'need-attention' : '' ?>">
                            <td class="text-muted font-weight-bold small">#<?= $row->id; ?></td>
                            <td>
                                <div class="font-weight-bold text-dark"><?= $row->nama_pembeli ?? $row->username ?? 'Customer'; ?></div>
                                <div class="small text-success font-weight-bold mt-1">
                                    <i class="fab fa-whatsapp"></i> <?= $row->telp_penerima ?? $row->whatsapp ?? '-'; ?>
                                </div>
                                <div class="address-text mt-2">
                                    <i class="fas fa-map-marker-alt text-danger mr-1"></i> 
                                    <?= $row->alamat_penerima ?? $row->alamat_lengkap ?? 'Alamat tidak lengkap'; ?>
                                </div>
                            </td>
                            <td>
                                <div class="product-tag">
                                    <i class="fas fa-tag mr-2 text-warning opacity-50"></i><?= $row->barang_teks; ?>
                                </div>
                            </td>
                            <td>
                                <?php if(strtolower($row->metode_pembayaran) == 'cod'): ?>
                                    <span class="pay-badge pay-cod"><i class="fas fa-truck mr-1"></i> COD</span>
                                <?php else: ?>
                                    <span class="pay-badge pay-tf"><i class="fas fa-university mr-1"></i> TRANSFER</span>
                                    
                                    <div class="mt-2">
                                        <?php if($has_proof): ?>
                                            <a href="<?= base_url('uploads/'.$row->file) ?>" target="_blank" class="btn-view-proof">
                                                <i class="fas fa-image mr-1"></i>Lihat Bukti
                                            </a>
                                            
                                            <?php if($need_check): ?>
                                                <span class="badge badge-danger blink ml-1" style="font-size: 8px;">NEW PROOF</span>
                                                <?php if($row->status == 'Menunggu Pembayaran'): ?>
                                                <a href="<?= base_url('index.php/kasus/update_status_pesanan/'.$row->id.'/Sedang%20Dikemas') ?>" class="btn btn-outline-success btn-quick-confirm" title="Konfirmasi & Kemas">
                                                    <i class="fas fa-check"></i>
                                                </a>
                                                <?php endif; ?>
                                            <?php endif; ?>

                                        <?php else: ?>
                                            <span class="d-block small text-danger font-weight-bold"><i class="fas fa-exclamation-circle mr-1"></i>Belum Kirim Bukti</span>
                                        <?php endif; ?>
                                    </div>
                                <?php endif; ?>
                                <div class="font-weight-bold mt-2 text-dark">Rp <?= number_format($row->total_akhir, 0, ',', '.'); ?></div>
                            </td>
                            <td>
                                <?php 
                                    $s = $row->status;
                                    $c = "badge-warning"; 
                                    if($s == 'Selesai') $c = "badge-success text-white"; 
                                    if($s == 'Dikirim') $c = "badge-info text-white"; 
                                    if($s == 'Dibatalkan') $c = "badge-danger text-white"; 
                                    if($s == 'Sedang Dikemas') $c = "badge-primary text-white"; 
                                ?>
                                <span class="badge badge-pill <?= $c; ?> px-3 py-2" style="font-size: 10px; min-width: 80px;"><?= $s; ?></span>
                                <div class="small text-muted mt-2" style="font-size: 9px;"><?= date('d M Y | H:i', strtotime($row->tanggal)); ?></div>
                            </td>
                            <td class="text-center no-print">
                                <?php if($s == 'Selesai' || $s == 'Dibatalkan'): ?>
                                    <i class="fas fa-lock text-muted opacity-50"></i>
                                <?php else: ?>
                                    <div class="dropdown">
                                        <button class="btn-manage dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                            Update
                                        </button>
                                        <div class="dropdown-menu dropdown-menu-right shadow border-0" style="border-radius: 12px; font-size: 0.8rem;">
                                            <a class="dropdown-item py-2" href="<?= base_url('index.php/kasus/update_status_pesanan/'.$row->id.'/Sedang%20Dikemas') ?>"><i class="fas fa-box mr-2 text-warning"></i> Kemas Barang</a>
                                            <a class="dropdown-item py-2" href="<?= base_url('index.php/kasus/update_status_pesanan/'.$row->id.'/Dikirim') ?>"><i class="fas fa-shipping-fast mr-2 text-info"></i> Input Resi & Kirim</a>
                                            <div class="dropdown-divider"></div>
                                            <a class="dropdown-item py-2 text-success font-weight-bold" href="<?= base_url('index.php/kasus/update_status_pesanan/'.$row->id.'/Selesai') ?>"><i class="fas fa-check-double mr-2"></i> Selesaikan Order</a>
                                            <a class="dropdown-item py-2 text-danger" href="<?= base_url('index.php/kasus/update_status_pesanan/'.$row->id.'/Dibatalkan') ?>" onclick="return confirm('Batalkan pesanan ini?')"><i class="fas fa-ban mr-2"></i> Batalkan Pesanan</a>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>