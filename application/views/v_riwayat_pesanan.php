<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Belanja | Citra Boutique</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        /* Animasi masuk */
        @keyframes slideUp { from { opacity: 0; transform: translateY(15px); } to { opacity: 1; transform: translateY(0); } }
        .list-animate { animation: slideUp 0.4s ease forwards; }
    </style>
</head>
<body class="bg-[#F8F9FA] min-h-screen pb-32">

    <header class="bg-white sticky top-0 z-50 border-b border-gray-100 shadow-sm">
        <div class="container mx-auto px-4 md:px-8 h-20 flex items-center gap-4">
            <a href="<?= base_url('index.php/kasus/profil') ?>" class="w-10 h-10 flex items-center justify-center rounded-full hover:bg-gray-100 transition-all">
                <i class="fa-solid fa-arrow-left text-gray-800"></i>
            </a>
            <h1 class="text-xl font-extrabold text-gray-900 tracking-tight">Riwayat Belanja</h1>
        </div>
    </header>

    <main class="container mx-auto px-4 md:px-8 py-8">
        <div class="max-w-4xl mx-auto">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-sm font-black text-gray-400 uppercase tracking-[0.2em]">Pesanan Selesai</h2>
                <span class="text-[10px] font-bold text-[#C17070] bg-pink-50 px-3 py-1 rounded-full italic">Terima kasih sudah belanja, Kak! ✨</span>
            </div>

            <div class="grid grid-cols-1 gap-4">
                <?php if(!empty($riwayat)): foreach($riwayat as $r): ?>
                    <div class="bg-white rounded-3xl p-5 shadow-sm border border-gray-100 flex flex-col md:flex-row md:items-center justify-between gap-4 hover:shadow-md transition-all list-animate">
                        
                        <div class="flex items-center gap-4">
                            <div class="w-14 h-14 bg-green-50 rounded-2xl flex items-center justify-center text-green-500 relative">
                                <i class="fa-solid fa-bag-shopping text-xl"></i>
                                <span class="absolute -top-1 -right-1 flex h-3 w-3">
                                  <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                                  <span class="relative inline-flex rounded-full h-3 w-3 bg-green-500"></span>
                                </span>
                            </div>
                            <div>
                                <div class="flex items-center gap-2 mb-1">
                                    <span class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">ID #CB-<?= $r->id ?></span>
                                    <span class="text-[9px] font-bold text-gray-300">•</span>
                                    <span class="text-[9px] font-bold text-gray-400 italic"><?= date('d M Y', strtotime($r->tanggal)) ?></span>
                                </div>
                                <h3 class="text-sm font-black text-gray-800 line-clamp-1 leading-tight mb-1"><?= $r->barang_teks ?></h3>
                                <p class="text-sm font-black text-[#C17070]">Rp <?= number_format($r->total_akhir, 0, ',', '.') ?></p>
                            </div>
                        </div>

                        <div class="flex items-center justify-between md:justify-end gap-6 border-t md:border-t-0 pt-4 md:pt-0">
                            <div class="text-left md:text-right">
                                <p class="text-[9px] font-bold text-gray-400 uppercase tracking-tighter">Pembayaran</p>
                                <p class="text-[10px] font-black text-gray-700"><?= strtoupper($r->metode_pembayaran) ?></p>
                            </div>
                            
                            <div class="flex flex-col items-center">
                                <div class="px-4 py-2 bg-green-50 rounded-full text-[9px] font-black text-green-600 uppercase tracking-widest border border-green-100 flex items-center gap-2">
                                    <i class="fa-solid fa-check-double text-[8px]"></i> SELESAI
                                </div>
                            </div>

                            <a href="<?= base_url('index.php/kasus/detail_pesanan/'.$r->id) ?>" 
                               class="w-11 h-11 bg-gray-900 text-white rounded-2xl flex items-center justify-center hover:bg-[#C17070] transition-all shadow-lg shadow-gray-200">
                                <i class="fa-solid fa-chevron-right text-xs"></i>
                            </a>
                        </div>
                    </div>
                <?php endforeach; else: ?>
                    <div class="text-center py-20 bg-white rounded-[40px] border-2 border-dashed border-gray-100">
                        <div class="w-20 h-20 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fa-solid fa-receipt text-3xl text-gray-200"></i>
                        </div>
                        <h3 class="text-gray-800 font-black text-lg">Belum ada riwayat</h3>
                        <p class="text-gray-400 text-sm mb-6 max-w-[200px] mx-auto">Ayo mulai isi lemari bajumu dengan koleksi terbaru kami!</p>
                        <a href="<?= base_url('index.php/kasus') ?>" class="inline-block bg-[#C17070] text-white px-8 py-3 rounded-full text-[10px] font-black uppercase tracking-widest shadow-xl shadow-pink-100">Mulai Belanja</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </main>

    <nav class="fixed bottom-6 left-1/2 -translate-x-1/2 w-[90%] md:w-[400px] bg-gray-900/95 backdrop-blur-xl rounded-[32px] px-8 py-5 flex justify-between items-center z-50 shadow-2xl border border-white/10">
        <a href="<?= base_url('index.php/kasus') ?>" class="text-gray-500 hover:text-white transition-all"><i class="fa-solid fa-house text-lg"></i></a>
        <a href="<?= base_url('index.php/kasus/keranjang') ?>" class="text-gray-500 hover:text-white transition-all"><i class="fa-solid fa-bag-shopping text-lg"></i></a>
        <a href="<?= base_url('index.php/kasus/pesanan_saya') ?>" class="text-gray-500 hover:text-white transition-all"><i class="fa-solid fa-receipt text-lg"></i></a>
        <a href="<?= base_url('index.php/kasus/profil') ?>" class="text-[#C17070] scale-125 transition-all"><i class="fa-solid fa-user text-lg"></i></a>
    </nav>

</body>
</html>