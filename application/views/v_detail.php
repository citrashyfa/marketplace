<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $produk->judul_kasus ?> | Citra Boutique</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;800&family=Playfair+Display:ital,wght@1,900&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #fff; scroll-behavior: smooth; }
        .font-luxury { font-family: 'Playfair Display', serif; }
        .sticky-bottom { position: fixed; bottom: 0; width: 100%; background: white; border-top: 1px solid #f3f4f6; z-index: 40; }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        /* Tambahan Animasi Smooth */
        .fade-in-up { animation: fadeInUp 0.6s ease-out; }
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body class="antialiased pb-40">

    <nav class="fixed top-0 w-full z-50 bg-white/80 backdrop-blur-md px-6 h-20 flex items-center justify-between border-b border-pink-50">
        <a href="<?= base_url('index.php/kasus'); ?>" class="w-10 h-10 bg-gray-50 rounded-full flex items-center justify-center text-gray-800 shadow-sm hover:bg-[#C17070] hover:text-white transition-all">
            <i class="fa-solid fa-chevron-left"></i>
        </a>
        <h2 class="font-luxury italic text-xl text-[#C17070]">Citra Detail</h2>
        <div class="w-10"></div> 
    </nav>

    <main class="max-w-7xl mx-auto md:flex md:gap-12 pt-28 px-6">
        
        <div class="w-full md:w-1/2 fade-in-up">
            <div class="aspect-[3/4] rounded-[40px] overflow-hidden bg-gray-50 shadow-sm border border-pink-50 relative">
                <?php 
                    $foto_path = 'assets/images/' . $produk->foto;
                    if (!empty($produk->foto) && file_exists(FCPATH . $foto_path)) {
                        $img_url = base_url($foto_path);
                    } else {
                        $img_url = "https://ui-avatars.com/api/?name=" . urlencode($produk->judul_kasus) . "&background=FFD1D1&color=C17070&size=800&font-size=0.3&bold=true";
                    }
                ?>
                <?php if($produk->diskon > 0): ?>
                <div class="absolute top-6 left-6 z-10 bg-[#C17070] text-white px-4 py-2 rounded-2xl font-black text-[10px] tracking-widest shadow-lg">
                    OFF <?= $produk->diskon ?>%
                </div>
                <?php endif; ?>

                <img src="<?= $img_url ?>" class="w-full h-full object-cover hover:scale-105 transition-transform duration-700" alt="<?= $produk->judul_kasus ?>">
            </div>
        </div>

        <div class="py-8 md:py-0 md:flex-1 fade-in-up">
            <div class="mb-8">
                <span class="text-[10px] font-black uppercase tracking-[0.3em] text-[#C17070] mb-2 block">Premium Collection</span>
                <h1 class="text-4xl font-extrabold text-gray-900 tracking-tight leading-tight"><?= $produk->judul_kasus ?></h1>
                
                <div class="flex items-center gap-4 mt-6">
                    <span class="text-3xl font-black text-[#C17070]">
                        Rp <?= number_format($produk->harga - ($produk->harga * $produk->diskon/100), 0, ',', '.') ?>
                    </span>
                    <?php if($produk->diskon > 0): ?>
                        <div class="flex flex-col">
                            <span class="text-sm text-gray-400 line-through font-medium">Rp <?= number_format($produk->harga, 0, ',', '.') ?></span>
                            <span class="text-red-500 text-[10px] font-black uppercase tracking-tighter">Hemat <?= $produk->diskon ?>%</span>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="space-y-8">
                <div>
                    <h3 class="text-sm font-black text-gray-800 uppercase tracking-widest mb-3">Deskripsi Produk</h3>
                    <p class="text-gray-500 text-sm leading-relaxed italic border-l-4 border-pink-100 pl-4">
                        <?= !empty($produk->deskripsi) ? $produk->deskripsi : "Koleksi pilihan terbaik dari Citra Boutique. Didesain dengan bahan premium untuk kenyamanan maksimal." ?>
                    </p>
                </div>

                <div class="flex flex-wrap gap-3">
                    <div class="flex items-center gap-3 p-4 bg-green-50/50 border border-green-100 rounded-[24px]">
                        <div class="w-2.5 h-2.5 bg-green-500 rounded-full animate-ping"></div>
                        <span class="text-[10px] font-black text-green-700 uppercase tracking-[0.2em]">Stok Tersedia ✨</span>
                    </div>
                    <div class="flex items-center gap-2 p-4 bg-gray-50 border border-gray-100 rounded-[24px]">
                        <i class="fa-solid fa-shield-check text-blue-500 text-xs"></i>
                        <span class="text-[10px] font-black text-gray-600 uppercase tracking-tighter">Original Quality</span>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4 py-6 border-y border-gray-50">
                    <div class="flex items-center gap-3">
                        <i class="fa-solid fa-truck-fast text-[#C17070]"></i>
                        <span class="text-[10px] font-bold text-gray-400 uppercase">Kiriman Cepat</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <i class="fa-solid fa-arrows-rotate text-[#C17070]"></i>
                        <span class="text-[10px] font-bold text-gray-400 uppercase">Garansi Retur</span>
                    </div>
                </div>

                <div class="mt-12 pt-8 border-t border-gray-100">
                    <div class="flex items-center justify-between mb-8">
                        <h3 class="text-sm font-black text-gray-800 uppercase tracking-widest">Ulasan Pelanggan</h3>
                        <span class="text-[10px] font-bold text-[#C17070] bg-pink-50 px-3 py-1 rounded-full italic">
                            <?= isset($ulasan) ? count($ulasan) : '0' ?> Reviews
                        </span>
                    </div>

                    <?php if(!empty($ulasan)): ?>
                        <div class="space-y-6">
                            <?php foreach($ulasan as $u): ?>
                            <?php 
                                $nama_fix = $u->nama_pembeli ?? $u->nama ?? 'Pelanggan';
                                $isi_fix = $u->isi_ulasan ?? $u->komentar ?? 'Produk sangat bagus!';
                                $rating_fix = $u->rating ?? 5;
                            ?>
                            <div class="bg-gray-50/50 p-6 rounded-[30px] border border-gray-100">
                                <div class="flex justify-between items-start mb-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 bg-[#C17070] text-white rounded-full flex items-center justify-center text-xs font-black">
                                            <?= substr($nama_fix, 0, 1) ?>
                                        </div>
                                        <div>
                                            <p class="text-xs font-bold text-gray-800"><?= $nama_fix ?></p>
                                            <p class="text-[9px] text-gray-400 uppercase tracking-tighter">
                                                <?= isset($u->tanggal) ? date('d M Y', strtotime($u->tanggal)) : date('d M Y') ?>
                                            </p>
                                        </div>
                                    </div>
                                    <div class="flex text-yellow-400 text-[8px] gap-0.5">
                                        <?php for($i=1; $i<=5; $i++): ?>
                                            <i class="<?= $i <= $rating_fix ? 'fa-solid' : 'fa-regular' ?> fa-star"></i>
                                        <?php endfor; ?>
                                    </div>
                                </div>
                                <p class="text-xs text-gray-600 leading-relaxed italic">
                                    "<?= $isi_fix ?>"
                                </p>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-8 bg-pink-50/20 rounded-[30px] border border-dashed border-pink-100">
                            <p class="text-gray-400 text-[11px] italic font-medium uppercase tracking-widest">Belum ada ulasan untuk produk ini.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </main>

    <div class="sticky-bottom px-6 py-6 md:px-12">
        <div class="max-w-7xl mx-auto flex gap-4">
            <a href="https://wa.me/6285602727695?text=Halo Citra, saya mau tanya produk <?= $produk->judul_kasus ?>" target="_blank" class="w-16 h-16 border border-pink-100 rounded-[24px] flex items-center justify-center text-green-500 hover:bg-green-50 transition-all shadow-sm">
                <i class="fa-brands fa-whatsapp text-2xl"></i>
            </a>
            
            <a href="<?= base_url('index.php/kasus/tambah_ke_keranjang/'.$produk->id) ?>" 
               onclick="this.innerHTML='Processing... <i class=\'fa-solid fa-spinner animate-spin ml-2\'></i>'"
               class="flex-1 bg-black text-white h-16 rounded-[24px] flex items-center justify-center gap-3 font-black text-xs tracking-[0.2em] hover:bg-[#C17070] transition-all shadow-xl shadow-pink-100 active:scale-95 uppercase">
                Masukkan Keranjang <i class="fa-solid fa-bag-shopping ml-2"></i>
            </a>
        </div>
    </div>

    <?php if($this->session->flashdata('success')): ?>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        Swal.fire({
            title: 'Berhasil!',
            text: '<?= $this->session->flashdata('success') ?>',
            icon: 'success',
            confirmButtonColor: '#C17070',
            border: 'none',
            padding: '2em',
            customClass: {
                popup: 'rounded-[32px]',
                confirmButton: 'rounded-full px-8 py-3 text-xs uppercase tracking-widest font-black'
            }
        });
    </script>
    <?php endif; ?>

</body>
</html>