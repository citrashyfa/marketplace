<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Produk | Citra Boutique</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-[#fdf8f8] min-h-screen flex items-center justify-center p-4">

    <div class="max-w-2xl w-full bg-white rounded-[40px] shadow-2xl overflow-hidden border border-pink-50">
        <div class="bg-[#C17070] p-10 text-white relative">
            <a href="<?= base_url('index.php/kasus/admin_produk') ?>" class="absolute top-10 left-8 bg-white/20 w-10 h-10 flex items-center justify-center rounded-full hover:bg-white/40 transition-all">
                <i class="fa-solid fa-arrow-left text-lg"></i>
            </a>
            <div class="text-center">
                <h1 class="text-2xl font-black uppercase tracking-[0.2em]">Update Produk</h1>
                <div class="h-1 w-12 bg-white/50 mx-auto mt-2 rounded-full"></div>
                <p class="text-white/80 text-sm mt-3 font-medium">ID Produk: #<?= $p->id ?></p>
            </div>
        </div>

        <form action="<?= base_url('index.php/kasus/proses_edit_produk') ?>" method="POST" class="p-10 space-y-6">
            
            <input type="hidden" name="id" value="<?= $p->id ?>">

            <div class="space-y-3">
                <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest ml-1">Nama Koleksi</label>
                <input type="text" name="judul_kasus" value="<?= $p->judul_kasus ?>" required
                       class="w-full px-6 py-4 bg-gray-50 border border-gray-100 rounded-2xl focus:ring-2 focus:ring-[#C17070] focus:bg-white outline-none transition-all font-semibold text-gray-700">
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-3">
                    <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest ml-1">Harga Retail (Rp)</label>
                    <input type="number" name="harga" value="<?= $p->harga ?>" required
                           class="w-full px-6 py-4 bg-gray-50 border border-gray-100 rounded-2xl focus:ring-2 focus:ring-[#C17070] focus:bg-white outline-none transition-all font-semibold text-gray-700">
                </div>

                <div class="space-y-3">
                    <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest ml-1">Diskon (%)</label>
                    <input type="number" name="diskon" value="<?= $p->diskon ?>" min="0" max="100"
                           class="w-full px-6 py-4 bg-gray-50 border border-gray-100 rounded-2xl focus:ring-2 focus:ring-[#C17070] focus:bg-white outline-none transition-all font-bold text-orange-500">
                </div>
            </div>

            <div class="space-y-3">
                <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest ml-1">Pilihan Ukuran</label>
                <div class="relative">
                    <input type="text" name="ukuran" value="<?= $p->ukuran ?>" 
                           placeholder="Contoh: S, M, L atau 37, 38, 39"
                           class="w-full px-6 py-4 bg-gray-50 border border-gray-100 rounded-2xl focus:ring-2 focus:ring-[#C17070] focus:bg-white outline-none transition-all font-semibold text-gray-700 pl-14">
                    <div class="absolute left-5 top-1/2 -translate-y-1/2 text-gray-300 border-r pr-3 border-gray-100">
                        <i class="fa-solid fa-ruler-combined text-lg"></i>
                    </div>
                </div>
                <p class="text-[10px] text-orange-400 font-bold italic ml-1">*Pisahkan dengan koma. Kosongkan jika tidak ada ukuran (Topi/Aksesoris).</p>
            </div>

            <div class="space-y-3">
                <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest ml-1">Deskripsi Produk</label>
                <textarea name="deskripsi" rows="3" required
                          class="w-full px-6 py-4 bg-gray-50 border border-gray-100 rounded-2xl focus:ring-2 focus:ring-[#C17070] focus:bg-white outline-none transition-all font-medium text-gray-600 leading-relaxed"><?= $p->deskripsi ?></textarea>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-end">
                <div class="space-y-3">
                    <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest ml-1">Nama File Foto</label>
                    <div class="relative">
                        <input type="text" name="foto" value="<?= $p->foto ?>" required
                               class="w-full px-6 py-4 bg-gray-50 border border-gray-100 rounded-2xl focus:ring-2 focus:ring-[#C17070] focus:bg-white outline-none transition-all font-medium text-gray-600 pl-14">
                        <div class="absolute left-5 top-1/2 -translate-y-1/2 text-gray-300 border-r pr-3 border-gray-100">
                            <i class="fa-solid fa-image text-lg"></i>
                        </div>
                    </div>
                </div>

                <div class="flex items-center gap-4 p-4 bg-pink-50/50 rounded-[24px] border border-pink-100/50">
                    <div class="relative group shrink-0">
                        <img src="<?= base_url('assets/images/'.$p->foto) ?>" 
                             class="w-16 h-16 object-cover rounded-xl shadow-lg border-2 border-white" 
                             onerror="this.src='https://ui-avatars.com/api/?name=Error&background=fce7f3&color=C17070'">
                    </div>
                    <div class="overflow-hidden">
                        <p class="text-[10px] font-black text-[#C17070] uppercase tracking-tighter">Current View</p>
                        <p class="text-[10px] text-gray-400 truncate w-24 italic"><?= $p->foto ?></p>
                    </div>
                </div>
            </div>

            <div class="pt-4">
                <button type="submit" 
                        class="w-full bg-black text-white py-5 rounded-[24px] font-black shadow-2xl hover:bg-[#C17070] transition-all flex items-center justify-center gap-4 active:scale-95 group uppercase tracking-widest text-xs">
                    <i class="fa-solid fa-wand-magic-sparkles group-hover:rotate-12 transition-all"></i> 
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>

</body>
</html>