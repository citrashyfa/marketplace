<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin | Kelola Produk Citra Boutique</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .glass-effect { background: rgba(255, 255, 255, 0.8); backdrop-filter: blur(10px); }
        .custom-scrollbar::-webkit-scrollbar { width: 4px; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #E2E8F0; border-radius: 10px; }
    </style>
</head>
<body class="bg-[#F8FAFC] min-h-screen p-4 md:p-10">

    <div class="max-w-7xl mx-auto">
        <?php if($this->session->flashdata('success')): ?>
            <div id="notif" class="mb-8 bg-emerald-500 text-white p-5 rounded-[24px] shadow-xl shadow-emerald-100 flex items-center justify-between animate-in fade-in slide-in-from-top duration-500">
                <div class="flex items-center">
                    <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center mr-4">
                        <i class="fa fa-check text-lg"></i>
                    </div>
                    <div>
                        <p class="text-[10px] uppercase font-black opacity-80 tracking-widest">Sistem Berhasil</p>
                        <p class="font-bold"><?= $this->session->flashdata('success'); ?></p>
                    </div>
                </div>
                <button onclick="document.getElementById('notif').remove()" class="text-white/50 hover:text-white transition-colors">
                    <i class="fa fa-times"></i>
                </button>
            </div>
        <?php endif; ?>

        <div class="flex flex-wrap gap-4 mb-10 items-center bg-white p-4 rounded-[32px] shadow-sm border border-slate-100">
            <div class="flex items-center gap-2 px-4 border-r border-slate-100 mr-2">
                <div class="w-8 h-8 bg-[#C17070] rounded-lg flex items-center justify-center text-white text-xs shadow-lg shadow-pink-100">
                    <i class="fa fa-shop"></i>
                </div>
                <span class="font-black text-slate-800 tracking-tighter uppercase text-sm italic">Citra Admin</span>
            </div>
            
            <a href="<?= base_url('index.php/kasus/admin_dashboard'); ?>" class="px-5 py-2.5 text-slate-400 hover:text-[#C17070] hover:bg-pink-50 rounded-2xl text-xs font-bold transition-all flex items-center gap-2">
                <i class="fa fa-th-large"></i> Dashboard
            </a>
            <div class="px-6 py-2.5 bg-slate-900 text-white rounded-2xl text-xs font-bold flex items-center shadow-xl shadow-slate-200">
                <i class="fa fa-box mr-2 text-[#C17070]"></i> Kelola Produk
            </div>
            <a href="<?= base_url('index.php/kasus/admin_laporan'); ?>" class="px-5 py-2.5 text-slate-400 hover:text-[#C17070] hover:bg-pink-50 rounded-2xl text-xs font-bold transition-all flex items-center gap-2">
                <i class="fa fa-file-invoice"></i> Laporan
            </a>

            <a href="<?= base_url('index.php/kasus'); ?>" target="_blank" class="ml-auto px-6 py-2.5 bg-white text-[#C17070] rounded-2xl text-xs font-black border-2 border-[#C17070]/20 hover:border-[#C17070] hover:bg-[#C17070] hover:text-white transition-all duration-300">
                LANCARKAN TOKO <i class="fa fa-external-link ml-2"></i>
            </a>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
            
            <div class="lg:col-span-4 h-fit sticky top-10">
                <div class="bg-white p-8 rounded-[40px] shadow-sm border border-slate-100 relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-[#C17070]/5 rounded-full -mr-16 -mt-16"></div>
                    
                    <div class="relative">
                        <div class="flex items-center mb-8">
                            <h2 class="text-2xl font-black text-slate-800 tracking-tight">Post Item <span class="text-[#C17070]">Baru</span></h2>
                        </div>
                        
                        <form action="<?= base_url('index.php/kasus/tambah_produk'); ?>" method="POST" class="space-y-6">
                            <div>
                                <label class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-3 block">Nama Koleksi</label>
                                <input type="text" name="judul_kasus" class="w-full p-4 bg-slate-50 border-none rounded-2xl focus:ring-2 focus:ring-[#C17070] outline-none transition-all font-semibold text-slate-700 placeholder:font-normal" placeholder="Contoh: Gamis Rayon Premium" required>
                            </div>

                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-3 block">Harga Utama</label>
                                    <div class="relative">
                                        <span class="absolute left-4 top-4 text-xs font-bold text-slate-400">Rp</span>
                                        <input type="number" name="harga" class="w-full p-4 pl-10 bg-slate-50 border-none rounded-2xl focus:ring-2 focus:ring-[#C17070] outline-none transition-all font-bold text-slate-700" placeholder="0" required min="1">
                                    </div>
                                </div>
                                <div>
                                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-3 block">Diskon (%)</label>
                                    <input type="number" name="diskon" class="w-full p-4 bg-slate-50 border-none rounded-2xl focus:ring-2 focus:ring-[#C17070] outline-none transition-all font-bold text-orange-500" placeholder="0" min="0" max="100">
                                </div>
                            </div>

                            <div>
                                <label class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-3 block">Nama File Foto</label>
                                <div class="relative group">
                                    <div class="absolute left-4 top-4 text-slate-400 group-focus-within:text-[#C17070] transition-colors"><i class="fa fa-camera"></i></div>
                                    <input type="text" name="foto" class="w-full p-4 pl-12 bg-slate-50 border-none rounded-2xl focus:ring-2 focus:ring-[#C17070] outline-none transition-all font-medium text-slate-600" placeholder="baju-biru.jpg" required>
                                </div>
                                <div class="mt-3 p-3 bg-blue-50 rounded-xl border border-blue-100 flex items-start gap-3">
                                    <i class="fa fa-info-circle text-blue-500 mt-0.5"></i>
                                    <p class="text-[10px] text-blue-600 leading-relaxed font-medium">Pastikan file sudah ada di folder <code class="bg-white px-1 rounded">assets/images/</code> agar muncul di website.</p>
                                </div>
                            </div>

                            <div>
                                <label class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-3 block">Deskripsi Detail</label>
                                <textarea name="deskripsi" class="w-full p-4 bg-slate-50 border-none rounded-2xl focus:ring-2 focus:ring-[#C17070] outline-none transition-all text-sm font-medium text-slate-600" rows="4" placeholder="Sebutkan bahan, ukuran, dan keunggulan..."></textarea>
                            </div>

                            <button type="submit" class="w-full bg-[#C17070] text-white py-4 rounded-2xl font-black hover:bg-slate-900 transition-all shadow-xl shadow-pink-100 uppercase text-xs tracking-[3px] flex items-center justify-center gap-2 group">
                                POST TO CATALOG <i class="fa fa-arrow-right group-hover:translate-x-1 transition-transform"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-8 bg-white p-8 rounded-[40px] shadow-sm border border-slate-100 overflow-hidden h-fit">
                <div class="flex items-center justify-between mb-10">
                    <div>
                        <h2 class="text-2xl font-black text-slate-800 tracking-tight">Katalog <span class="text-[#C17070]">Tersimpan</span></h2>
                        <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest mt-1">Total: <?= count($produk); ?> Produk Aktif</p>
                    </div>
                    <div class="flex gap-2">
                        <button onclick="window.location.reload()" class="w-10 h-10 flex items-center justify-center border border-slate-100 rounded-xl text-slate-400 hover:text-[#C17070] transition-all">
                            <i class="fa fa-sync-alt text-xs"></i>
                        </button>
                    </div>
                </div>
                
                <div class="overflow-x-auto custom-scrollbar">
                    <table class="w-full text-left border-separate border-spacing-y-4">
                        <thead>
                            <tr class="text-slate-400 text-[10px] uppercase tracking-[0.2em]">
                                <th class="pb-2 pl-4 font-black">Informasi Produk</th>
                                <th class="pb-2 font-black text-center">Status Harga</th>
                                <th class="pb-2 font-black text-right pr-4">Opsi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(empty($produk)): ?>
                                <tr>
                                    <td colspan="3" class="py-32 text-center">
                                        <div class="w-20 h-20 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-4">
                                            <i class="fa fa-box-open text-3xl text-slate-200"></i>
                                        </div>
                                        <p class="text-slate-400 font-bold text-sm tracking-tight italic">Belum ada koleksi yang ditambahkan.</p>
                                    </td>
                                </tr>
                            <?php endif; ?>

                            <?php foreach($produk as $p): ?>
                            <tr class="group transition-all">
                                <td class="py-4 pl-4 bg-slate-50/50 rounded-l-[24px]">
                                    <div class="flex items-center">
                                        <div class="relative w-16 h-16 mr-5 shrink-0">
                                            <img src="<?= base_url('assets/images/'.$p->foto); ?>" 
                                                 class="w-full h-full object-cover rounded-[18px] border-4 border-white shadow-sm transition-transform duration-500 group-hover:scale-105"
                                                 onerror="this.src='https://ui-avatars.com/api/?name=P&background=f1f1f1&color=ccc'">
                                            <?php if($p->diskon > 0): ?>
                                                <div class="absolute -top-2 -right-2 bg-orange-500 text-white text-[8px] font-black px-2 py-1 rounded-lg shadow-lg">SALE</div>
                                            <?php endif; ?>
                                        </div>
                                        <div>
                                            <p class="font-black text-slate-800 text-sm mb-1 group-hover:text-[#C17070] transition-colors"><?= $p->judul_kasus; ?></p>
                                            <p class="text-[10px] text-slate-400 font-medium line-clamp-1 max-w-[200px]"><?= $p->deskripsi ?: 'No description provided.'; ?></p>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-4 bg-slate-50/50 text-center">
                                    <div class="flex flex-col items-center">
                                        <?php if($p->diskon > 0): ?>
                                            <div class="flex items-center gap-2 mb-1">
                                                <span class="text-[9px] text-slate-400 line-through">Rp <?= number_format($p->harga, 0, ',', '.'); ?></span>
                                                <span class="text-[9px] font-black text-orange-500 bg-orange-50 px-1.5 py-0.5 rounded">-<?= $p->diskon ?>%</span>
                                            </div>
                                            <span class="text-slate-900 text-sm font-black italic">Rp <?= number_format($p->harga - ($p->harga * $p->diskon/100), 0, ',', '.'); ?></span>
                                        <?php else: ?>
                                            <span class="text-slate-900 text-sm font-black">Rp <?= number_format($p->harga, 0, ',', '.'); ?></span>
                                            <span class="text-[9px] text-slate-300 font-bold uppercase mt-1">Normal Price</span>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td class="py-4 bg-slate-50/50 rounded-r-[24px] text-right pr-4">
                                    <div class="flex justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                        <a href="<?= base_url('index.php/kasus/edit_produk/'.$p->id); ?>" 
                                           class="w-10 h-10 flex items-center justify-center bg-white text-amber-500 rounded-xl hover:bg-amber-500 hover:text-white transition-all shadow-sm border border-amber-50">
                                            <i class="fa fa-pencil-alt text-xs"></i>
                                        </a>
                                        <a href="<?= base_url('index.php/kasus/hapus_produk/'.$p->id); ?>" 
                                           onclick="return confirm('Apakah Anda yakin ingin menghapus produk ini dari katalog?')"
                                           class="w-10 h-10 flex items-center justify-center bg-white text-red-400 rounded-xl hover:bg-red-500 hover:text-white transition-all shadow-sm border border-red-50">
                                            <i class="fa fa-trash-alt text-xs"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                
                <div class="mt-8 pt-6 border-t border-slate-50 flex justify-center">
                     <p class="text-[9px] text-slate-300 font-black uppercase tracking-[0.3em]">Management Console v1.0 • Citra Boutique</p>
                </div>
            </div>
        </div>
    </div>

</body>
</html>