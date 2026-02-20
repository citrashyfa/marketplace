<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Galeri | Citra Boutique</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #FFFBFA; }
        .card-luxury { transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275); }
        .card-luxury:hover { transform: translateY(-10px); }
    </style>
</head>
<body class="min-h-screen p-6 md:p-12">

    <div class="max-w-6xl mx-auto">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-12 gap-6">
            <div>
                <a href="<?= base_url('index.php/kasus/admin_dashboard') ?>" class="group text-[10px] font-black text-[#C17070] uppercase tracking-[0.2em] flex items-center gap-2">
                    <i class="fa-solid fa-arrow-left transition-transform group-hover:-translate-x-1"></i> Kembali ke Dashboard
                </a>
                <h1 class="text-4xl font-black text-gray-800 mt-3 tracking-tighter">Koleksi Galeri ✨</h1>
                <p class="text-gray-400 text-sm mt-1">Kelola stok baju butikmu di sini.</p>
            </div>
            
            <a href="<?= base_url('index.php/kasus/tambah_produk') ?>" class="bg-black text-white px-8 py-4 rounded-2xl font-bold shadow-xl shadow-gray-200 hover:bg-[#C17070] transition-all flex items-center gap-3 active:scale-95">
                <i class="fa-solid fa-plus text-xs"></i> Item Baru
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-10">
            <?php foreach($produk as $p): ?>
            <div class="card-luxury bg-white rounded-[40px] overflow-hidden shadow-[0_10px_30px_rgba(0,0,0,0.03)] border border-pink-50 group">
                
                <div class="relative h-72 w-full overflow-hidden bg-pink-50/30">
                    <?php 
                        $foto_path = 'assets/images/' . $p->foto;
                        if (!empty($p->foto) && file_exists(FCPATH . $foto_path)) {
                            $img_url = base_url($foto_path);
                        } else {
                            // Placeholder jika foto tidak ada
                            $img_url = "https://ui-avatars.com/api/?name=" . urlencode($p->judul_kasus) . "&background=FFD1D1&color=C17070&size=500&font-size=0.35&bold=true";
                        }
                    ?>
                    <img src="<?= $img_url ?>" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                    
                    <?php if($p->diskon > 0): ?>
                        <div class="absolute top-5 left-5 bg-white/90 backdrop-blur-md text-[#C17070] text-[10px] font-black px-4 py-2 rounded-2xl shadow-sm">
                            -<?= $p->diskon ?>%
                        </div>
                    <?php endif; ?>
                </div>

                <div class="p-8">
                    <h3 class="text-xl font-bold text-gray-800 mb-2 truncate"><?= $p->judul_kasus ?></h3>
                    <div class="flex flex-col mb-6">
                        <span class="text-[10px] text-gray-300 line-through">Rp <?= number_format($p->harga, 0, ',', '.') ?></span>
                        <span class="text-[#C17070] font-black text-xl italic">
                            Rp <?= number_format($p->harga - ($p->harga * $p->diskon/100), 0, ',', '.') ?>
                        </span>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <a href="<?= base_url('index.php/kasus/edit_produk/'.$p->id) ?>" class="flex items-center justify-center gap-2 py-4 bg-gray-50 text-gray-500 rounded-2xl font-bold text-[10px] tracking-widest hover:bg-black hover:text-white transition-all uppercase">
                            <i class="fa-solid fa-pen-to-square"></i> Edit
                        </a>
                        <a href="<?= base_url('index.php/kasus/hapus_produk/'.$p->id) ?>" onclick="return confirm('Yakin ingin menghapus produk ini?')" class="flex items-center justify-center gap-2 py-4 bg-red-50 text-red-400 rounded-2xl font-bold text-[10px] tracking-widest hover:bg-red-500 hover:text-white transition-all uppercase">
                            <i class="fa-solid fa-trash-can"></i> Hapus
                        </a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <?php if(empty($produk)): ?>
            <div class="text-center py-32 bg-white rounded-[50px] border-2 border-dashed border-pink-100 mt-10">
                <div class="w-20 h-20 bg-pink-50 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fa-solid fa-box-open text-3xl text-[#C17070]"></i>
                </div>
                <p class="text-gray-400 font-medium tracking-tight">Belum ada koleksi baju di galeri.<br>Yuk tambah koleksi pertamamu!</p>
            </div>
        <?php endif; ?>
    </div>

</body>
</html>