<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Koleksi | Citra Boutique</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700;800&family=Fraunces:ital,wght@1,700;1,900&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #fff; color: #1a1a1a; }
        .font-luxury { font-family: 'Fraunces', serif; }
        .img-main { width: 100%; aspect-ratio: 3/4; object-fit: cover; border-radius: 0 0 60px 60px; }
        
        /* State tombol saat aktif/terpilih */
        .variant-btn.active {
            border-color: #C17070 !important;
            background-color: #FFF5F5 !important;
            color: #C17070 !important;
            transform: scale(1.1);
        }
        
        .variant-btn { border: 2px solid #f3f4f6; transition: all 0.3s ease; cursor: pointer; outline: none; }
        .glass-header { background: rgba(255, 255, 255, 0.6); backdrop-filter: blur(15px); }
        .bottom-bar { background: rgba(255, 255, 255, 0.9); backdrop-filter: blur(20px); border-top: 1px solid #f3f4f6; }
        .fade-in-up { animation: fadeInUp 0.8s ease-out; }
        @keyframes fadeInUp { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }
    </style>
</head>
<body class="pb-40">

    <nav class="fixed top-0 left-0 right-0 z-50 px-6 py-6 flex justify-between items-center">
        <button onclick="history.back()" class="w-12 h-12 glass-header rounded-full flex items-center justify-center shadow-lg border border-white/40">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M15 19l-7-7 7-7" stroke-width="2.5"></path></svg>
        </button>
        <button class="w-12 h-12 glass-header rounded-full flex items-center justify-center shadow-lg border border-white/40 text-red-400">
            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
        </button>
    </nav>

    <div class="relative w-full">
        <img src="<?= base_url('assets/images/'.$produk->foto); ?>" class="img-main shadow-2xl">
        <div class="absolute bottom-8 left-0 right-0 flex justify-center gap-2">
            <div class="w-8 h-1 bg-white rounded-full shadow-sm"></div>
            <div class="w-2 h-1 bg-white/50 rounded-full shadow-sm"></div>
        </div>
    </div>

    <div class="px-8 mt-10 fade-in-up">
        <div class="flex justify-between items-start mb-6">
            <div class="max-w-[70%]">
                <span class="text-[10px] font-extrabold text-[#C17070] uppercase tracking-[0.4em] mb-2 block">Premium Collection</span>
                <h1 class="font-luxury text-3xl font-black text-gray-900 leading-tight italic lowercase first-letter:uppercase">
                    <?= $produk->judul_kasus; ?>
                </h1>
            </div>
            <div class="text-right">
                <p class="text-xl font-black text-[#C17070]">Rp<?= number_format($produk->harga, 0, ',', '.'); ?></p>
                <p class="text-[10px] font-bold text-gray-400 uppercase mt-1">Ready Stock</p>
            </div>
        </div>

        <hr class="border-gray-50 mb-8">

        <form action="<?= base_url('index.php/kasus/tambah_keranjang/'.$produk->id); ?>" method="post">
            <input type="hidden" name="size" id="selected_size" value="" required>
            <input type="hidden" name="id" value="<?= $produk->id; ?>">

            <div class="mb-10">
                <h3 class="text-[11px] font-black uppercase text-gray-400 tracking-widest mb-5">Pilih Variasi</h3>
                <div class="flex flex-wrap gap-3">
                    <?php 
                    $nama_item = strtolower($produk->judul_kasus);
                    
                    if (preg_match('/sepatu|sandal|heels|flat|sneakers|boots|wedges/', $nama_item)): 
                        for($s=36; $s<=41; $s++): ?>
                            <button type="button" onclick="setSize('<?= $s; ?>', this)" class="variant-btn w-12 h-12 rounded-xl font-bold text-sm flex items-center justify-center">
                                <?= $s; ?>
                            </button>
                        <?php endfor; ?>

                    <?php elseif (preg_match('/tas|bag|dompet|pouch|aksesoris/', $nama_item)): ?>
                        <button type="button" onclick="setSize('All Size', this)" class="variant-btn px-6 py-3 rounded-xl font-bold text-xs uppercase">
                            All Size / One Size
                        </button>

                    <?php else: ?>
                        <?php $size_baju = ['S', 'M', 'L', 'XL']; 
                        foreach($size_baju as $sz): ?>
                            <button type="button" onclick="setSize('<?= $sz; ?>', this)" class="variant-btn w-12 h-12 rounded-xl font-bold text-sm flex items-center justify-center">
                                <?= $sz; ?>
                            </button>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>

            <div class="mb-12">
                <h3 class="text-[11px] font-black uppercase text-gray-400 tracking-widest mb-4">Deskripsi</h3>
                <p class="text-xs text-gray-400 leading-relaxed italic text-justify">
                    <?= $produk->deskripsi; ?>. Koleksi eksklusif Citra Boutique dengan bahan kualitas terbaik menjamin kenyamanan dan kemewahan.
                </p>
            </div>

            <div class="grid grid-cols-2 gap-4 mb-10">
                <div class="flex items-center gap-3 p-4 bg-[#FFF5F5] rounded-3xl">
                    <span class="text-lg">✨</span>
                    <span class="text-[9px] font-bold text-[#C17070] uppercase tracking-tighter">Original Product</span>
                </div>
                <div class="flex items-center gap-3 p-4 bg-gray-50 rounded-3xl">
                    <span class="text-lg">🚚</span>
                    <span class="text-[9px] font-bold text-gray-500 uppercase tracking-tighter">Fast Shipping</span>
                </div>
            </div>

            <div class="fixed bottom-0 left-0 right-0 h-32 bottom-bar px-8 flex items-center gap-5 z-50">
                <a href="<?= base_url('index.php/kasus/keranjang'); ?>" class="relative w-16 h-16 rounded-[24px] border-2 border-gray-100 flex items-center justify-center text-gray-800">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" stroke-width="2"></path></svg>
                </a>
                <button type="submit" class="flex-1 h-16 bg-gray-900 text-white rounded-[24px] font-black text-[11px] uppercase tracking-[0.2em] shadow-xl active:scale-95 transition-all">
                    Add To Bag
                </button>
            </div>
        </form>
    </div>

    <script>
        function setSize(val, el) {
            // Isi value ke hidden input
            document.getElementById('selected_size').value = val;
            
            // Hapus class active dari semua tombol
            document.querySelectorAll('.variant-btn').forEach(btn => {
                btn.classList.remove('active');
            });
            
            // Tambahkan class active ke tombol yang diklik
            el.classList.add('active');
        }
    </script>

</body>
</html>