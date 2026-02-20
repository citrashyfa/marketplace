<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Citra Boutique | Premium Collection</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;800&family=Playfair+Display:ital,wght@1,900&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #FFFBFA; color: #4A4A4A; scroll-behavior: smooth; }
        .font-luxury { font-family: 'Playfair Display', serif; }
        .glass-white { background: rgba(255, 255, 255, 0.8); backdrop-filter: blur(20px); }
        .card-pro { background: white; border: 1px solid #FFF0F0; transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275); }
        .card-pro:hover { transform: translateY(-10px); box-shadow: 0 20px 40px rgba(255, 182, 193, 0.2); border-color: #FFD1D1; }
        .no-scrollbar::-webkit-scrollbar { display: none; }
    </style>
</head>
<body class="antialiased">

    <nav class="fixed top-0 w-full z-50 glass-white border-b border-pink-50">
        <div class="max-w-7xl mx-auto px-6 h-20 flex items-center justify-between">
            <h1 class="font-luxury text-2xl italic font-black text-[#C17070] tracking-tighter">Citra.</h1>
            
            <div class="flex items-center gap-5">
                <?php if($this->session->userdata('user_id')): ?>
                    <div class="hidden md:block text-right mr-2">
                        <p class="text-[9px] font-bold text-gray-400 uppercase tracking-widest">Selamat Datang,</p>
                        <p class="text-[11px] font-black text-[#C17070] uppercase"><?= $this->session->userdata('nama'); ?></p>
                    </div>
                <?php else: ?>
                    <a href="<?= base_url('index.php/kasus/login_customer'); ?>" class="hidden md:block text-[10px] font-black uppercase tracking-widest text-gray-400 hover:text-[#C17070] transition-colors">Sign In</a>
                    <a href="<?= base_url('index.php/kasus/daftar'); ?>" class="hidden md:block bg-gray-900 text-white px-5 py-2 rounded-full text-[9px] font-black uppercase tracking-widest hover:bg-[#C17070] transition-all">Join</a>
                <?php endif; ?>

                <a href="<?= base_url('index.php/kasus/keranjang'); ?>" class="relative p-2 bg-pink-50 rounded-full text-[#C17070] hover:bg-pink-100 transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                    <span class="absolute -top-1 -right-1 bg-[#C17070] text-white text-[9px] font-black w-5 h-5 rounded-full flex items-center justify-center border-2 border-white">
                        <?= count($this->session->userdata('keranjang') ?? []); ?>
                    </span>
                </a>

                <?php if($this->session->userdata('user_id')): ?>
                    <a href="<?= base_url('index.php/kasus/logout'); ?>" class="p-2 text-gray-400 hover:text-red-500 transition-colors" title="Logout">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <section class="pt-28 px-6">
        <div class="relative w-full h-[450px] rounded-[50px] overflow-hidden shadow-2xl shadow-pink-100">
            <img src="https://images.unsplash.com/photo-1490481651871-ab68de25d43d?auto=format&fit=crop&w=1500&q=80" class="w-full h-full object-cover" alt="Banner Luxury">
            <div class="absolute inset-0 bg-gradient-to-r from-white/90 via-white/30 to-transparent flex flex-col justify-center p-12">
                <span class="text-[10px] font-black uppercase tracking-[0.4em] text-[#C17070] mb-4">New Collection 2026</span>
                <h2 class="font-luxury text-5xl md:text-7xl italic text-gray-800 leading-tight mb-8 shadow-sm">Gaya Mewah <br> Tanpa Mahal.</h2>
                <a href="#shop" class="w-fit bg-[#C17070] text-white px-10 py-4 rounded-full text-[10px] font-black uppercase tracking-widest shadow-lg shadow-pink-200 hover:scale-105 transition-all">Mulai Belanja</a>
            </div>
        </div>
    </section>

    <div class="px-6 mt-12 overflow-x-auto no-scrollbar flex gap-4">
        <button class="px-8 py-4 bg-[#C17070] text-white rounded-full text-[10px] font-black uppercase tracking-widest shadow-md whitespace-nowrap">Semua Koleksi</button>
        <button class="px-8 py-4 bg-white text-gray-400 rounded-full text-[10px] font-black uppercase tracking-widest border border-pink-50 hover:text-[#C17070] whitespace-nowrap transition-all">Terbaru</button>
        <button class="px-8 py-4 bg-white text-gray-400 rounded-full text-[10px] font-black uppercase tracking-widest border border-pink-50 hover:text-[#C17070] whitespace-nowrap transition-all">Best Seller</button>
    </div>

    <main id="shop" class="px-6 py-16 mb-20">
        <div class="mb-12 text-center">
            <h3 class="font-luxury text-4xl italic text-gray-800">Our Signature</h3>
            <p class="text-[10px] text-gray-400 uppercase tracking-[0.3em] mt-2 font-bold underline decoration-pink-200 underline-offset-8">Koleksi pilihan terbaik untukmu</p>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
            <?php foreach($produk as $p): ?>
            <div class="card-pro p-3 rounded-[40px]">
                <a href="<?= base_url('index.php/kasus/detail/'.$p->id); ?>">
                    <div class="aspect-[4/5] rounded-[32px] overflow-hidden mb-5 bg-pink-50/30 relative">
                        <?php 
                            $foto_path = 'assets/images/' . $p->foto;
                            if (!empty($p->foto) && file_exists(FCPATH . $foto_path)) {
                                $gambar_tampil = base_url($foto_path);
                            } else {
                                $gambar_tampil = "https://ui-avatars.com/api/?name=" . urlencode($p->judul_kasus) . "&background=FFD1D1&color=C17070&size=500&font-size=0.35&bold=true";
                            }
                        ?>
                        <img src="<?= $gambar_tampil ?>" class="w-full h-full object-cover" alt="<?= $p->judul_kasus ?>">
                        
                        <?php if($p->diskon > 0): ?>
                        <div class="absolute top-4 left-4 bg-white/90 backdrop-blur-md px-4 py-2 rounded-2xl text-[10px] font-black text-[#C17070] shadow-sm">
                            -<?= $p->diskon ?>%
                        </div>
                        <?php endif; ?>
                    </div>
                    
                    <div class="px-3 pb-3">
                        <h4 class="text-sm font-bold text-gray-800 truncate"><?= $p->judul_kasus ?></h4>
                        <div class="flex items-center justify-between mt-3">
                            <div class="flex flex-col">
                                <span class="text-[10px] text-gray-400 line-through">Rp <?= number_format($p->harga, 0, ',', '.') ?></span>
                                <span class="text-sm font-black text-[#C17070]">Rp <?= number_format($p->harga - ($p->harga * $p->diskon/100), 0, ',', '.'); ?></span>
                            </div>
                            <div class="w-9 h-9 bg-gray-900 rounded-full flex items-center justify-center text-white hover:bg-[#C17070] transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M12 4v16m8-8H4" stroke-width="3" stroke-linecap="round"></path></svg>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            <?php endforeach; ?>
        </div>
    </main>

    <div class="fixed bottom-8 left-1/2 -translate-x-1/2 w-[95%] max-w-md h-20 bg-white/95 backdrop-blur-3xl rounded-full shadow-[0_20px_50px_rgba(193,112,112,0.3)] z-50 flex items-center justify-around px-2 border border-white/50">
        <a href="<?= base_url('index.php/kasus'); ?>" class="p-4 text-[#C17070] scale-110 transition-transform active:scale-90">
            <svg class="w-7 h-7" fill="currentColor" viewBox="0 0 24 24"><path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"></path></svg>
        </a>
        <a href="<?= base_url('index.php/kasus/keranjang'); ?>" class="p-4 text-gray-300 hover:text-[#C17070] transition-all active:scale-90">
            <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
        </a>
        <a href="<?= base_url('index.php/kasus/pesanan_saya'); ?>" class="p-4 text-gray-300 hover:text-[#C17070] transition-all active:scale-90">
            <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
        </a>
        <a href="<?= base_url('index.php/kasus/profil'); ?>" class="p-4 text-gray-300 hover:text-[#C17070] transition-all active:scale-90">
            <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
        </a>
    </div>

</body>
</html>