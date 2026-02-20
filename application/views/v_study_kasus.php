<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Citra Boutique - Luxury Collection</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;1,700&family=Plus+Jakarta+Sans:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #FFF9F9; }
        .brand-font { font-family: 'Playfair Display', serif; }
        .hide-scrollbar::-webkit-scrollbar { display: none; }
        .hide-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
</head>
<body>

    <header class="bg-white/80 backdrop-blur-md sticky top-0 z-50 border-b border-pink-50 shadow-sm">
        <div class="max-w-6xl mx-auto py-6 px-4 text-center">
            <h1 class="brand-font text-[#C17070] text-4xl tracking-widest uppercase">Citra</h1>
            <p class="text-[9px] text-gray-400 mt-2 uppercase tracking-[5px]">Exclusive Boutique</p>
            
            <div class="max-w-md mx-auto mt-6 relative">
                <input type="text" id="searchInput" placeholder="Cari koleksi favoritmu..." 
                       class="w-full bg-pink-50/50 border border-pink-100 rounded-full py-2 px-10 text-xs focus:outline-none focus:ring-1 focus:ring-[#C17070] text-gray-600 italic">
                <div class="absolute left-4 top-2.5">
                    <svg class="w-3.5 h-3.5 text-[#D4A5A5]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                </div>
            </div>

            <div class="flex justify-center gap-3 mt-6 overflow-x-auto hide-scrollbar pb-2" id="filterButtons">
                <button class="filter-btn px-6 py-2 rounded-full bg-[#C17070] text-white text-[10px] font-bold uppercase tracking-widest shadow-md">All</button>
                <button class="filter-btn px-6 py-2 rounded-full bg-white text-[#C17070] border border-pink-100 text-[10px] font-bold uppercase tracking-widest hover:bg-pink-50 transition-all">Baju</button>
                <button class="filter-btn px-6 py-2 rounded-full bg-white text-[#C17070] border border-pink-100 text-[10px] font-bold uppercase tracking-widest hover:bg-pink-50 transition-all">Sandal</button>
                <button class="filter-btn px-6 py-2 rounded-full bg-white text-[#C17070] border border-pink-100 text-[10px] font-bold uppercase tracking-widest hover:bg-pink-50 transition-all">Sepatu</button>
            </div>
        </div>
    </header>

    <main class="max-w-6xl mx-auto p-4 md:p-8">
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 md:gap-8" id="productGrid">
            
            <?php if(!empty($kasus_terlaris)): ?>
                <?php foreach ($kasus_terlaris as $item): ?>
                    <div class="product-card group block bg-white rounded-[32px] overflow-hidden shadow-sm hover:shadow-2xl hover:shadow-pink-100 transition-all duration-500 border border-pink-50">
                        
                        <a href="<?php echo base_url('index.php/kasus/detail/'.$item->id); ?>" class="relative aspect-[3/4] overflow-hidden block bg-[#FDF2F2]">
                            <img src="<?php echo base_url("assets/images/" . $item->foto); ?>" 
                                 loading="lazy"
                                 class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700"
                                 onerror="this.onerror=null;this.src='https://via.placeholder.com/400x533?text=Citra+Collection'">
                            
                            <div class="absolute top-4 right-4 bg-white/90 backdrop-blur-sm px-3 py-1 rounded-full shadow-sm">
                                <span class="text-[9px] text-[#C17070] font-bold uppercase tracking-wider">New</span>
                            </div>
                        </a>
                        
                        <div class="p-5 text-center">
                            <span class="category-label inline-block bg-pink-50 text-[#C17070] text-[8px] font-bold uppercase tracking-[2px] px-3 py-1 rounded-full mb-3">
                                <?php echo !empty($item->kategori) ? trim($item->kategori) : 'Koleksi'; ?>
                            </span>

                            <h2 class="product-title brand-font text-sm text-gray-800 line-clamp-1 mb-2 italic">
                                <?php echo $item->judul_kasus; ?>
                            </h2>
                            
                            <p class="text-[#C17070] font-bold text-md mb-4">
                                Rp <?php echo number_format($item->harga, 0, ',', '.'); ?>
                            </p>

                            <?php 
                                $nomor_wa = "628123456789"; 
                                $pesan_wa = "Halo Citra Boutique ✨\n\nSaya tertarik dengan produk ini:\n*Produk:* " . $item->judul_kasus . "\n*Harga:* Rp " . number_format($item->harga, 0, ',', '.') . "\n\nApakah stoknya masih tersedia?";
                                $url_wa = "https://wa.me/" . $nomor_wa . "?text=" . urlencode($pesan_wa);
                            ?>

                            <a href="<?php echo $url_wa; ?>" target="_blank" 
                               class="inline-flex items-center justify-center w-full py-2.5 bg-[#C17070] text-white text-[9px] font-bold uppercase tracking-widest rounded-xl hover:bg-[#A65D5D] transition-all shadow-sm">
                                <svg class="w-3 h-3 mr-2 fill-current" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.246 2.248 3.484 5.232 3.484 8.412-.003 6.557-5.338 11.892-11.893 11.892-1.997-.001-3.951-.5-5.688-1.448l-6.309 1.656zm6.29-4.143c1.589.943 3.169 1.419 4.747 1.42h.005c5.421 0 9.832-4.41 9.835-9.831.002-2.628-1.023-5.1-2.885-6.963-1.862-1.865-4.334-2.889-6.96-2.891h-.005c-5.423 0-9.833 4.41-9.836 9.832-.001 1.732.455 3.422 1.32 4.904l-.434 1.586 1.583-.415z"/></svg>
                                Pesan Sekarang
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-span-full py-24 text-center">
                    <p class="text-gray-300 italic text-lg brand-font">Koleksi eksklusif sedang disiapkan...</p>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <footer class="max-w-6xl mx-auto py-12 text-center border-t border-pink-50 mt-10">
        <p class="text-[10px] text-gray-400 tracking-[4px] uppercase font-semibold">© 2026 Citra Boutique Center</p>
    </footer>

    <script>
        const searchInput = document.getElementById('searchInput');
        const filterButtons = document.querySelectorAll('.filter-btn');
        const cards = document.querySelectorAll('.product-card');

        function filterProducts() {
            const searchTerm = searchInput.value.toLowerCase().trim();
            // Cari tombol yang saat ini berwarna pink (aktif)
            const activeBtn = document.querySelector('.filter-btn.bg-\\[\\#C17070\\]');
            const activeCategory = activeBtn ? activeBtn.innerText.toLowerCase().trim() : 'all';

            cards.forEach(card => {
                const title = card.querySelector('.product-title').innerText.toLowerCase();
                const category = card.querySelector('.category-label').innerText.toLowerCase().trim();
                
                const matchesSearch = title.includes(searchTerm);
                const matchesCategory = (activeCategory === 'all' || category === activeCategory);

                if (matchesSearch && matchesCategory) {
                    card.style.display = 'block';
                } else {
                    card.style.display = 'none';
                }
            });
        }

        searchInput.addEventListener('input', filterProducts);

        filterButtons.forEach(btn => {
            btn.addEventListener('click', () => {
                // Hapus warna pink dari semua tombol
                filterButtons.forEach(b => {
                    b.classList.remove('bg-[#C17070]', 'text-white', 'shadow-md');
                    b.classList.add('bg-white', 'text-[#C17070]');
                });
                // Tambah warna pink ke tombol yang diklik
                btn.classList.remove('bg-white', 'text-[#C17070]');
                btn.classList.add('bg-[#C17070]', 'text-white', 'shadow-md');
                
                filterProducts();
            });
        });
    </script>
</body>
</html>