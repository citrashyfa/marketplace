<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Citra Boutique | Premium Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700&family=Playfair+Display:ital,wght@0,700;1,700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: radial-gradient(circle at top right, #fff5f5, #ffffff); }
        .glass { background: rgba(255, 255, 255, 0.7); backdrop-filter: blur(10px); }
        .sidebar-item:hover { transform: translateX(5px); }
    </style>
</head>
<body class="min-h-screen flex">

    <aside class="w-72 glass border-r border-pink-100 flex flex-col fixed h-full z-10">
        <div class="p-8">
            <h1 style="font-family: 'Playfair Display', serif;" class="text-[#C17070] text-2xl font-bold tracking-[0.2em]">CITRA</h1>
            <p class="text-[10px] tracking-[0.3em] text-gray-400 font-bold uppercase">Boutique System</p>
        </div>

        <nav class="flex-1 px-6 space-y-2">
            <a href="#" class="flex items-center gap-4 p-4 bg-pink-50 text-[#C17070] rounded-2xl font-bold text-sm transition-all">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                Dashboard
            </a>
            <a href="<?php echo base_url('index.php/kasus'); ?>" target="_blank" class="sidebar-item flex items-center gap-4 p-4 text-gray-400 hover:text-[#C17070] rounded-2xl transition-all text-sm font-semibold">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                Pratinjau Toko
            </a>
        </nav>

        <div class="p-6 border-t border-pink-50">
            <a href="<?php echo base_url('index.php/admin/logout'); ?>" class="flex items-center gap-4 p-4 text-red-400 hover:bg-red-50 rounded-2xl transition-all text-sm font-bold">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                LOGOUT
            </a>
        </div>
    </aside>

    <main class="flex-1 ml-72 p-12">
        <header class="flex justify-between items-center mb-12">
            <div>
                <h2 class="text-4xl font-bold text-gray-800 tracking-tight italic" style="font-family: 'Playfair Display', serif;">Koleksi Eksklusif</h2>
                <p class="text-gray-400 mt-2 text-sm">Kelola produk butik premium kamu dengan mudah.</p>
            </div>
            <a href="<?php echo base_url('index.php/admin/tambah'); ?>" class="group flex items-center gap-3 bg-[#C17070] text-white px-8 py-4 rounded-3xl font-bold text-[11px] uppercase tracking-widest shadow-2xl shadow-pink-200 hover:bg-[#A65D5D] transition-all transform hover:-translate-y-1">
                <span>+ Tambah Produk</span>
            </a>
        </header>

        <?php if($this->session->flashdata('pesan')): ?>
            <div class="mb-8 p-5 bg-white border-l-4 border-green-400 shadow-sm rounded-2xl flex items-center gap-4 animate-bounce">
                <div class="bg-green-100 p-2 rounded-full text-green-500">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"></path></svg>
                </div>
                <p class="text-sm font-bold text-gray-700 uppercase tracking-wider"><?php echo $this->session->flashdata('pesan'); ?></p>
            </div>
        <?php endif; ?>

        <div class="bg-white rounded-[40px] shadow-2xl shadow-pink-100/50 border border-white overflow-hidden">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-pink-50">
                        <th class="p-8 text-[11px] font-bold text-gray-400 uppercase tracking-widest">Detail Produk</th>
                        <th class="p-8 text-[11px] font-bold text-gray-400 uppercase tracking-widest text-center">Kategori</th>
                        <th class="p-8 text-[11px] font-bold text-gray-400 uppercase tracking-widest">Harga Jual</th>
                        <th class="p-8 text-[11px] font-bold text-gray-400 uppercase tracking-widest text-center">Tindakan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-pink-50/50">
                    <?php foreach($produk as $row): ?>
                    <tr class="group hover:bg-pink-50/10 transition-all">
                        <td class="p-8">
                            <div class="flex items-center gap-6">
                                <div class="relative">
                                    <img src="<?php echo base_url('assets/images/'.$row->foto); ?>" class="w-16 h-20 object-cover rounded-2xl shadow-lg group-hover:scale-105 transition-all duration-500" onerror="this.src='https://via.placeholder.com/100x133'">
                                    <div class="absolute -top-2 -right-2 bg-white p-1 rounded-full shadow-md text-[10px] font-bold text-pink-400">#0<?php echo $row->id; ?></div>
                                </div>
                                <div>
                                    <p class="font-bold text-gray-800 text-lg tracking-tight"><?php echo $row->judul_kasus; ?></p>
                                    <p class="text-xs text-gray-400 mt-1 uppercase tracking-tighter italic font-semibold">Premium Collection</p>
                                </div>
                            </div>
                        </td>
                        <td class="p-8 text-center">
                            <span class="px-5 py-2 glass border border-pink-100 text-[#C17070] text-[10px] font-bold rounded-full uppercase tracking-widest">
                                <?php echo $row->kategori; ?>
                            </span>
                        </td>
                        <td class="p-8">
                            <p class="font-bold text-gray-800 text-lg tracking-tighter italic">
                                Rp <?php echo number_format($row->harga, 0, ',', '.'); ?>
                            </p>
                        </td>
                        <td class="p-8">
                            <div class="flex justify-center gap-4">
                                <a href="<?php echo base_url('index.php/admin/edit/'.$row->id); ?>" class="w-11 h-11 flex items-center justify-center bg-blue-50 text-blue-400 rounded-2xl hover:bg-blue-400 hover:text-white transition-all duration-300 shadow-sm" title="Edit">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                </a>
                                <a href="<?php echo base_url('index.php/admin/hapus/'.$row->id); ?>" onclick="return confirm('Hapus produk ini dari katalog?')" class="w-11 h-11 flex items-center justify-center bg-red-50 text-red-400 rounded-2xl hover:bg-red-400 hover:text-white transition-all duration-300 shadow-sm" title="Hapus">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </main>

</body>
</html>