<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Executive Dashboard | Citra Boutique</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #F9FAFB; }
        ::-webkit-scrollbar { width: 5px; }
        ::-webkit-scrollbar-thumb { background: #E5E7EB; border-radius: 10px; }
        .status-pulse { animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite; }
        @keyframes pulse { 0%, 100% { opacity: 1; } 50% { opacity: .5; } }

        @media print {
            aside, .no-print, .btn-action, button { display: none !important; }
            main { padding: 0 !important; margin: 0 !important; width: 100% !important; }
            body { background-color: white; }
            .bg-white { box-shadow: none !important; border: 1px solid #eee !important; }
            .rounded-\[40px\] { border-radius: 10px !important; }
            .print-header { display: block !important; }
        }
        .print-header { display: none; text-align: center; margin-bottom: 30px; border-bottom: 2px solid #333; padding-bottom: 10px; }
        
        /* Tambahan Style untuk Card Voucher */
        .voucher-card {
            background: linear-gradient(135deg, #C17070 0%, #a65d5d 100%);
        }
    </style>
</head>
<body class="flex bg-gray-50 min-h-screen">

    <?php 
        // LOGIKA PENGHITUNG NOTIFIKASI (Menghitung pesanan yang butuh verifikasi)
        $jml_notif = 0;
        if(!empty($pesanan_terbaru)) {
            foreach($pesanan_terbaru as $row) {
                if($row->status == 'Menunggu Verifikasi') $jml_notif++;
            }
        }
    ?>

    <aside class="w-64 bg-white border-r border-gray-100 hidden md:flex flex-col sticky top-0 h-screen no-print">
        <div class="p-8">
            <h1 class="text-xl font-black text-[#C17070] tracking-tighter uppercase italic">Citra Admin</h1>
        </div>
        
        <nav class="px-4 flex-1 space-y-2">
            <a href="<?= base_url('index.php/kasus/admin_dashboard'); ?>" class="flex items-center gap-3 px-4 py-3 bg-pink-50 text-[#C17070] rounded-2xl font-bold text-sm transition-all shadow-sm">
                <i class="fa-solid fa-chart-line"></i> Dashboard
            </a>
            
            <a href="<?= base_url('index.php/kasus/admin_produk'); ?>" class="flex items-center gap-3 px-4 py-3 text-gray-400 hover:bg-gray-50 hover:text-[#C17070] rounded-2xl font-bold text-sm transition-all">
                <i class="fa-solid fa-box"></i> Produk
            </a>
            
            <a href="<?= base_url('index.php/kasus/admin_users'); ?>" class="flex items-center gap-3 px-4 py-3 text-gray-400 hover:bg-gray-50 hover:text-[#C17070] rounded-2xl font-bold text-sm transition-all">
                <i class="fa-solid fa-users"></i> Manajemen User
            </a>

            <a href="<?= base_url('index.php/kasus/admin_voucher'); ?>" class="flex items-center gap-3 px-4 py-3 text-gray-400 hover:bg-gray-50 hover:text-[#C17070] rounded-2xl font-bold text-sm transition-all">
                <i class="fa-solid fa-ticket"></i> Voucher/Promo
            </a>

            <a href="<?= base_url('index.php/kasus/admin_laporan'); ?>" class="flex items-center justify-between px-4 py-3 text-gray-400 hover:bg-gray-50 hover:text-[#C17070] rounded-2xl font-bold text-sm transition-all">
                <div class="flex items-center gap-3">
                    <i class="fa-solid fa-file-invoice"></i> Laporan
                </div>
                <?php if($jml_notif > 0): ?>
                <span class="bg-red-500 text-white text-[10px] w-5 h-5 flex items-center justify-center rounded-full animate-bounce shadow-lg shadow-red-200">
                    <?= $jml_notif ?>
                </span>
                <?php endif; ?>
            </a>

            <a href="<?= base_url('index.php/kasus'); ?>" target="_blank" class="flex items-center gap-3 px-4 py-3 text-gray-400 hover:bg-gray-50 hover:text-gray-600 rounded-2xl font-bold text-sm transition-all border-t border-gray-50 pt-5">
                <i class="fa-solid fa-globe"></i> Lihat Toko
            </a>
        </nav>

        <div class="p-4 border-t border-gray-50">
            <a href="<?= base_url('index.php/kasus/logout'); ?>" class="flex items-center gap-3 px-4 py-3 text-red-400 hover:bg-red-50 rounded-2xl font-bold text-sm transition-all">
                <i class="fa-solid fa-power-off"></i> Logout
            </a>
        </div>
    </aside>

    <main class="flex-1 p-6 md:p-12 overflow-y-auto">
        <div class="print-header">
            <h1 class="text-2xl font-black uppercase">Laporan Transaksi Citra Boutique</h1>
            <p class="text-sm">Tanggal Cetak: <?= date('d F Y H:i'); ?></p>
        </div>

        <?php if($this->session->flashdata('success')): ?>
        <div class="mb-6 p-4 bg-green-50 border border-green-100 text-green-600 rounded-2xl text-sm font-bold flex items-center gap-3 no-print animate-pulse">
            <i class="fa-solid fa-circle-check"></i> <?= $this->session->flashdata('success'); ?>
        </div>
        <?php endif; ?>

        <header class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-10">
            <div>
                <h2 class="text-3xl font-extrabold text-gray-800 tracking-tight">Executive Dashboard</h2>
                <p class="text-gray-400 text-sm font-medium">Selamat datang kembali, <span class="text-[#C17070] font-bold"><?= $this->session->userdata('nama') ?></span> ✨</p>
            </div>
            <div class="flex gap-3 no-print">
                <a href="<?= base_url('index.php/kasus/export_excel'); ?>" class="bg-green-600 text-white px-6 py-3 rounded-2xl font-bold text-sm shadow-lg hover:bg-green-700 transition-all flex items-center gap-2">
                    <i class="fa-solid fa-file-excel"></i> Export Excel
                </a>
                
                <button onclick="window.print()" class="bg-[#C17070] text-white px-6 py-3 rounded-2xl font-bold text-sm shadow-lg hover:bg-[#a65d5d] transition-all flex items-center gap-2">
                    <i class="fa-solid fa-print"></i> Cetak Laporan
                </button>
                <button onclick="window.location.reload()" class="bg-white border border-gray-200 text-gray-500 p-3 rounded-2xl hover:bg-gray-50 transition-all">
                    <i class="fa-solid fa-rotate"></i>
                </button>
            </div>
        </header>

        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-10">
            <div class="bg-white p-8 rounded-[35px] shadow-sm border border-gray-100 group hover:border-[#C17070] transition-all">
                <div class="w-10 h-10 bg-green-50 rounded-xl flex items-center justify-center mb-4 text-xl">💰</div>
                <p class="text-gray-400 text-[10px] font-black uppercase tracking-widest mb-1">Total Omzet</p>
                <h3 class="text-2xl font-black text-gray-800">Rp <?= number_format($total_duit, 0, ',', '.'); ?></h3>
                <p class="text-[10px] text-green-500 font-bold mt-2 italic">Pesanan Selesai</p>
            </div>

            <div class="bg-white p-8 rounded-[35px] shadow-sm border border-gray-100 group hover:border-[#C17070] transition-all">
                <div class="w-10 h-10 bg-blue-50 rounded-xl flex items-center justify-center mb-4 text-xl">👗</div>
                <p class="text-gray-400 text-[10px] font-black uppercase tracking-widest mb-1">Produk</p>
                <h3 class="text-2xl font-black text-gray-800"><?= $jml_produk ?> <span class="text-gray-300 text-sm font-normal">Items</span></h3>
                <p class="text-[10px] text-blue-500 font-bold mt-2 italic">Aktif di Katalog</p>
            </div>

            <div class="bg-white p-8 rounded-[35px] shadow-sm border border-gray-100 group hover:border-[#C17070] transition-all relative">
                <div class="w-10 h-10 bg-orange-50 rounded-xl flex items-center justify-center mb-4 text-xl">🛍️</div>
                <p class="text-gray-400 text-[10px] font-black uppercase tracking-widest mb-1">Total Order</p>
                <h3 class="text-2xl font-black text-gray-800"><?= $jml_order ?> <span class="text-gray-300 text-sm font-normal">Order</span></h3>
                <p class="text-[10px] text-orange-500 font-bold mt-2 italic">Semua Riwayat</p>
                
                <?php if($jml_notif > 0): ?>
                <div class="absolute top-5 right-5 flex items-center gap-1 bg-red-50 px-2 py-1 rounded-lg">
                    <span class="w-2 h-2 bg-red-500 rounded-full status-pulse"></span>
                    <span class="text-[9px] font-bold text-red-600"><?= $jml_notif ?> BARU</span>
                </div>
                <?php endif; ?>
            </div>

            <div class="bg-white p-8 rounded-[35px] shadow-sm border border-gray-100 group hover:border-red-400 transition-all">
                <div class="w-10 h-10 bg-red-50 rounded-xl flex items-center justify-center mb-4 text-xl">🚫</div>
                <p class="text-gray-400 text-[10px] font-black uppercase tracking-widest mb-1">Dibatalkan</p>
                <h3 class="text-2xl font-black text-red-600">
                    <?php 
                        $batal_count = 0;
                        if(!empty($pesanan_terbaru)){
                            foreach($pesanan_terbaru as $count) { if($count->status == 'Dibatalkan') $batal_count++; }
                        }
                        echo $batal_count;
                    ?>
                </h3>
                <p class="text-[10px] text-red-400 font-bold mt-2 italic">Pesanan Gagal</p>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-10">
            <div class="bg-white p-8 rounded-[40px] shadow-sm border border-gray-100">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="font-black text-gray-800 uppercase tracking-tighter">Customer Paling Royal</h3>
                    <a href="<?= base_url('index.php/kasus/admin_users'); ?>" class="text-[10px] font-bold text-[#C17070] hover:underline uppercase">Lihat Semua User</a>
                </div>
                <div class="space-y-4">
                    <?php if(!empty($pelanggan_royal)): ?>
                        <?php foreach($pelanggan_royal as $pr): ?>
                        <div class="flex items-center justify-between p-4 bg-gray-50 rounded-2xl hover:bg-pink-50 transition-all cursor-pointer">
                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 bg-[#C17070] text-white rounded-full flex items-center justify-center font-bold">
                                    <?= substr($pr->nama_pembeli, 0, 1) ?>
                                </div>
                                <div>
                                    <h4 class="font-bold text-gray-800 text-sm"><?= $pr->nama_pembeli ?></h4>
                                    <p class="text-[10px] text-gray-400 font-medium"><?= $pr->whatsapp ?></p>
                                </div>
                            </div>
                            <div class="text-right">
                                <p class="text-xs font-black text-gray-800">Member</p>
                                <p class="text-[9px] text-green-500 font-bold italic"><?= $pr->status ?></p>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="flex items-center justify-between p-4 bg-gray-50 rounded-2xl hover:bg-pink-50 transition-all cursor-pointer">
                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 bg-[#C17070] text-white rounded-full flex items-center justify-center font-bold">A</div>
                                <div>
                                    <h4 class="font-bold text-gray-800 text-sm">ACitra</h4>
                                    <p class="text-[10px] text-gray-400 font-medium">citra@email.com</p>
                                </div>
                            </div>
                            <div class="text-right">
                                <p class="text-xs font-black text-gray-800">12x Order</p>
                                <p class="text-[9px] text-green-500 font-bold italic">Total: Rp 4.200.000</p>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="bg-white p-8 rounded-[40px] shadow-sm border border-gray-100">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="font-black text-gray-800 uppercase tracking-tighter">Promo & Voucher Aktif</h3>
                    <a href="<?= base_url('index.php/kasus/admin_voucher'); ?>" class="bg-[#C17070] text-white px-4 py-2 rounded-xl text-[9px] font-black shadow-md hover:bg-[#a65d5d]">BUAT VOUCHER</a>
                </div>
                <div class="space-y-3">
                    <div class="voucher-card p-4 rounded-3xl text-white relative overflow-hidden group">
                        <div class="relative z-10">
                            <p class="text-[9px] font-black uppercase tracking-widest opacity-80">DISKON KHUSUS</p>
                            <h4 class="text-xl font-black">LEBARAN CANTIK</h4>
                            <p class="text-[10px] font-bold mt-1">Potongan Rp 50.000 • Min. Belanja Rp 500k</p>
                        </div>
                        <div class="mt-4 flex justify-between items-center relative z-10">
                            <span class="bg-white/20 px-3 py-1 rounded-lg text-[9px] font-mono font-bold tracking-widest border border-white/30">CITRABTK50</span>
                            <span class="text-[9px] font-bold italic">Berakhir: 30 April</span>
                        </div>
                        <i class="fa-solid fa-ticket absolute -right-4 -bottom-4 text-6xl text-white/10 -rotate-12 group-hover:scale-110 transition-transform"></i>
                    </div>

                    <a href="<?= base_url('index.php/kasus/admin_voucher'); ?>" class="block border-2 border-dashed border-gray-100 p-4 rounded-3xl hover:border-[#C17070] transition-colors cursor-pointer group">
                        <div class="flex justify-between items-center">
                            <div>
                                <h4 class="font-bold text-gray-400 group-hover:text-[#C17070] text-sm italic tracking-tight">Voucher Pengguna Baru</h4>
                                <p class="text-[10px] text-gray-300 font-medium">Diskon 10% untuk transaksi pertama</p>
                            </div>
                            <i class="fa-solid fa-circle-plus text-gray-200 group-hover:text-[#C17070] text-xl"></i>
                        </div>
                    </a>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-[40px] shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-8 border-b border-gray-50 flex justify-between items-center bg-white">
                <div>
                    <h3 class="font-black text-gray-800 uppercase tracking-tighter">Log Pesanan Terbaru</h3>
                    <p class="text-[10px] text-gray-400 font-bold uppercase mt-1">Kelola transaksi pelanggan di sini</p>
                </div>
                <span class="no-print text-[10px] font-bold bg-gray-100 px-3 py-1 rounded-full text-gray-500 uppercase">Live Update</span>
            </div>
            
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50/50">
                            <th class="px-8 py-5 text-[10px] font-black text-gray-400 uppercase tracking-widest">Customer</th>
                            <th class="px-8 py-5 text-[10px] font-black text-gray-400 uppercase tracking-widest">Nominal</th>
                            <th class="px-8 py-5 text-[10px] font-black text-gray-400 uppercase tracking-widest text-center">Metode</th>
                            <th class="px-8 py-5 text-[10px] font-black text-gray-400 uppercase tracking-widest text-center">Status</th>
                            <th class="px-8 py-5 text-[10px] font-black text-gray-400 uppercase tracking-widest text-center no-print">Tindakan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        <?php if(empty($pesanan_terbaru)): ?>
                            <tr>
                                <td colspan="5" class="px-8 py-20 text-center text-gray-300 font-bold italic text-sm">Belum ada pesanan masuk...</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach($pesanan_terbaru as $p): ?>
                            <tr class="hover:bg-gray-50/30 transition-colors group">
                                <td class="px-8 py-6">
                                    <p class="font-bold text-gray-800 text-sm italic"><?= $p->nama_pembeli ?></p>
                                    <p class="text-[10px] text-gray-400 font-medium tracking-tight">ID: #CB-<?= $p->id ?> • <?= date('d M, H:i', strtotime($p->tanggal)) ?></p>
                                </td>
                                <td class="px-8 py-6">
                                    <p class="font-black text-gray-700 text-sm">Rp <?= number_format($p->total_akhir, 0, ',', '.') ?></p>
                                </td>
                                <td class="px-8 py-6 text-center">
                                    <span class="text-[10px] font-black <?= (strtolower($p->metode_pembayaran) == 'cod') ? 'text-orange-600' : 'text-blue-600' ?>">
                                        <?= strtoupper($p->metode_pembayaran) ?>
                                    </span>
                                    <?php if(!empty($p->bukti_transfer)): ?>
                                        <a href="<?= base_url('uploads/'.$p->bukti_transfer) ?>" target="_blank" class="block text-[9px] font-bold text-indigo-400 underline no-print mt-1 hover:text-indigo-600">Lihat Bukti</a>
                                    <?php endif; ?>
                                </td>
                                <td class="px-8 py-6 text-center">
                                    <?php 
                                        $status_class = "bg-gray-100 text-gray-500";
                                        if($p->status == 'Menunggu Verifikasi') $status_class = "bg-purple-100 text-purple-600 font-bold border border-purple-200 status-pulse";
                                        if($p->status == 'Sedang Dikemas') $status_class = "bg-orange-100 text-orange-600";
                                        if($p->status == 'Dikirim') $status_class = "bg-blue-100 text-blue-600";
                                        if($p->status == 'Selesai') $status_class = "bg-green-100 text-green-600";
                                        if($p->status == 'Dibatalkan') $status_class = "bg-red-50 text-red-500 ring-1 ring-red-200";
                                    ?>
                                    <span class="px-4 py-1.5 rounded-full text-[9px] font-black uppercase <?= $status_class ?>">
                                        <?= $p->status ?>
                                    </span>
                                </td>
                                <td class="px-8 py-6 text-center no-print">
                                    <div class="flex justify-center gap-2">
                                        <?php if($p->status == 'Menunggu Verifikasi'): ?>
                                            <a href="<?= base_url('index.php/kasus/update_status_pesanan/'.$p->id.'/Sedang%20Dikemas') ?>" class="bg-green-500 text-white px-4 py-2 rounded-xl text-[9px] font-black hover:bg-green-600 transition-all shadow-md">VERIFIKASI</a>
                                        <?php elseif($p->status == 'Sedang Dikemas'): ?>
                                            <a href="<?= base_url('index.php/kasus/update_status_pesanan/'.$p->id.'/Dikirim') ?>" class="bg-indigo-500 text-white px-4 py-2 rounded-xl text-[9px] font-black hover:bg-indigo-600 transition-all shadow-md">KIRIM BARANG</a>
                                        <?php elseif($p->status == 'Dibatalkan'): ?>
                                            <span class="text-[10px] text-red-300 italic font-bold tracking-widest uppercase">Cancelled</span>
                                        <?php else: ?>
                                            <span class="text-[10px] text-gray-300 italic font-bold tracking-widest uppercase">Processed</span>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            
            <div class="p-6 bg-gray-50/50 border-t border-gray-50 text-center">
                <p class="text-[10px] text-gray-400 font-bold uppercase tracking-[0.2em]">Citra Boutique Internal Management System</p>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</body>
</html>