<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pesanan | Citra Boutique</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background-color: #fff5f7; font-family: 'Poppins', sans-serif; color: #4a4a4a; }
        .navbar-brand { color: #d63384 !important; font-weight: bold; font-style: italic; }
        .card { border: none; border-radius: 20px; box-shadow: 0 10px 30px rgba(214, 51, 132, 0.1); }
        /* Perbaikan: Gunakan site_url agar tidak error Not Found */
        .btn-back { background: #fff; border: 2px solid #d63384; color: #d63384; border-radius: 50px; padding: 8px 25px; transition: 0.3s; cursor: pointer; }
        .btn-back:hover { background: #d63384; color: #fff; }
        .status-badge { background: #fce4ec; color: #d63384; padding: 5px 15px; border-radius: 50px; font-weight: 600; font-size: 0.9rem; }
        .total-box { background: #fce4ec; border-radius: 15px; padding: 20px; margin-top: 20px; }
        .text-accent { color: #d63384; font-weight: bold; }
        hr { border-top: 2px dashed #fce4ec; opacity: 1; }
        .info-label { font-size: 0.75rem; color: #9e9e9e; text-uppercase: uppercase; letter-spacing: 1px; }
        .action-link { font-size: 0.85rem; color: #d63384; text-decoration: none; font-weight: 600; }
        .action-link:hover { text-decoration: underline; }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="mb-4 d-flex align-items-center justify-content-between">
                <a href="<?= site_url('kasus/pesanan_saya'); ?>" class="btn-back text-decoration-none">
                    <i class="fas fa-arrow-left me-2"></i> Kembali
                </a>
                <h4 class="navbar-brand mb-0">Citra Detail</h4>
            </div>

            <div class="card p-4">
                <div class="text-center mb-4">
                    <i class="fas fa-receipt fa-3x text-accent mb-3"></i>
                    <h5 class="fw-bold text-dark">Rincian Pesanan</h5>
                    <span class="status-badge">#CB/<?= date('y/m', strtotime($p->tanggal)); ?>/<?= $p->id; ?></span>
                </div>

                <hr>

                <div class="row mb-3">
                    <div class="col-6">
                        <div class="info-label">Nama Pembeli</div>
                        <div class="fw-bold"><?= $p->nama_pembeli; ?></div>
                    </div>
                    <div class="col-6 text-end">
                        <div class="info-label">Tanggal Pesan</div>
                        <div class="fw-bold small"><?= date('d M Y, H:i', strtotime($p->tanggal)); ?></div>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-6 text-muted small text-uppercase">Status Pesanan</div>
                    <div class="col-6 text-end">
                        <?php 
                            $bg = 'bg-warning';
                            if($p->status == 'Selesai') $bg = 'bg-success';
                            if($p->status == 'Dibatalkan') $bg = 'bg-danger';
                        ?>
                        <span class="badge <?= $bg; ?> text-white px-3 py-2 rounded-pill"><?= $p->status; ?></span>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-6 text-muted small text-uppercase">Metode Bayar</div>
                    <div class="col-6 text-end fw-bold text-dark"><?= $p->metode_pembayaran ?? 'Transfer Bank'; ?></div>
                </div>

                <div class="row mb-3">
                    <div class="col-12 text-muted small text-uppercase mb-2">Item Pesanan</div>
                    <div class="col-12 p-3 bg-light rounded-3 border-start border-4 border-pink" style="border-color: #d63384 !important;">
                        <div class="d-flex align-items-start">
                            <i class="fas fa-shopping-bag mt-1 me-3 text-accent"></i> 
                            <span class="small fw-medium"><?= $p->barang_teks; ?></span>
                        </div>
                    </div>
                </div>

                <div class="total-box text-center shadow-sm">
                    <div class="text-muted small text-uppercase mb-1">Total yang Dibayar</div>
                    <h3 class="text-accent fw-bold mb-0">Rp <?= number_format($p->total_akhir, 0, ',', '.'); ?></h3>
                </div>

                <div class="mt-4 d-flex justify-content-between align-items-center bg-white p-2 rounded-pill border">
                    <a href="javascript:window.print()" class="action-link ms-3">
                        <i class="fas fa-print me-1"></i> Cetak Nota
                    </a>
                    <a href="https://wa.me/6285602727695?text=Halo%20Admin%2C%20saya%20ingin%20tanya%20pesanan%20%23<?= $p->id; ?>" target="_blank" class="action-link me-3 text-success">
                        <i class="fab fa-whatsapp me-1"></i> Hubungi Admin
                    </a>
                </div>

                <div class="mt-4 text-center">
                    <p class="small text-muted mb-0">Terima kasih telah berbelanja di</p>
                    <h6 class="navbar-brand">Citra Boutique</h6>
                    <p style="font-size: 0.7rem;" class="text-muted mt-2">Simpan halaman ini sebagai bukti transaksi resmi Anda.</p>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>