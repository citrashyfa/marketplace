<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Penjualan | Citra Boutique</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-50 min-h-screen p-4 md:p-8">

    <div class="max-w-5xl mx-auto">
        <div class="flex justify-between items-center mb-8">
            <div>
                <a href="<?= base_url('index.php/kasus/admin_dashboard') ?>" class="text-xs font-bold text-[#C17070] uppercase tracking-widest hover:underline">
                    <i class="fa-solid fa-arrow-left mr-1"></i> Dashboard
                </a>
                <h1 class="text-3xl font-black text-gray-800 mt-2">Laporan Keuangan 📈</h1>
            </div>
            <button onclick="window.print()" class="bg-white border-2 border-gray-200 px-6 py-3 rounded-2xl font-bold text-gray-600 hover:bg-gray-100 transition-all flex items-center gap-2">
                <i class="fa-solid fa-print"></i> Cetak Laporan
            </button>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-10">
            <div class="bg-[#C17070] p-8 rounded-[35px] text-white shadow-xl shadow-red-100">
                <p class="text-white/70 font-bold uppercase text-xs tracking-widest mb-2">Total Omzet Keseluruhan</p>
                <h2 class="text-4xl font-black">Rp <?= number_format($total_omzet, 0, ',', '.') ?></h2>
                <div class="mt-4 py-2 px-4 bg-white/20 rounded-xl inline-block text-xs font-medium">
                    <i class="fa-solid fa-wallet mr-2"></i> Update Otomatis
                </div>
            </div>

            <div class="bg-black p-8 rounded-[35px] text-white shadow-xl shadow-gray-200">
                <p class="text-gray-400 font-bold uppercase text-xs tracking-widest mb-2">Jumlah Transaksi</p>
                <h2 class="text-4xl font-black"><?= count($laporan) ?> <span class="text-xl font-normal text-gray-500 italic text-sm">Pesanan</span></h2>
                <div class="mt-4 py-2 px-4 bg-gray-800 rounded-xl inline-block text-xs font-medium text-gray-400">
                    <i class="fa-solid fa-chart-line mr-2"></i> Performa Penjualan
                </div>
            </div>
        </div>

        <div class="bg-white rounded-[40px] shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-8 border-b border-gray-50 bg-gray-50/50">
                <h3 class="font-bold text-gray-800">Riwayat Transaksi Terperinci</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="text-xs font-bold text-gray-400 uppercase tracking-widest border-b border-gray-100">
                            <th class="px-8 py-5">Tanggal</th>
                            <th class="px-8 py-5">Nama Pelanggan</th>
                            <th class="px-8 py-5">Metode</th>
                            <th class="px-8 py-5">Total Bayar</th>
                            <th class="px-8 py-5 text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        <?php foreach($laporan as $l): ?>
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-8 py-6 text-sm font-medium text-gray-500">
                                <?= date('d M Y', strtotime($l->tanggal)) ?>
                            </td>
                            <td class="px-8 py-6">
                                <div class="font-bold text-gray-800"><?= $l->nama_pembeli ?></div>
                            </td>
                            <td class="px-8 py-6 text-xs font-bold text-gray-400 uppercase">
                                <?= $l->metode_pembayaran ?>
                            </td>
                            <td class="px-8 py-6">
                                <span class="font-black text-gray-800 text-base">Rp <?= number_format($l->total_akhir, 0, ',', '.') ?></span>
                            </td>
                            <td class="px-8 py-6 text-center">
                                <?php 
                                    $warna = ($l->status == 'Selesai') ? 'bg-green-100 text-green-600' : 'bg-orange-100 text-orange-600';
                                ?>
                                <span class="<?= $warna ?> px-4 py-2 rounded-full text-[10px] font-black uppercase">
                                    <?= $l->status ?>
                                </span>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            
            <?php if(empty($laporan)): ?>
            <div class="p-20 text-center">
                <i class="fa-solid fa-receipt text-5xl text-gray-100 mb-4"></i>
                <p class="text-gray-400 font-medium italic">Belum ada data transaksi untuk dilaporkan.</p>
            </div>
            <?php endif; ?>
        </div>
        
        <p class="text-center text-gray-300 text-[10px] mt-8 uppercase tracking-[0.3em]">Citra Boutique Internal Report Management System © 2026</p>
    </div>

</body>
</html>