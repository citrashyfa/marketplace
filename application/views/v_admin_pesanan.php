<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $judul; ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Fraunces:ital,wght@1,700;1,900&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #fff; }
        .font-luxury { font-family: 'Fraunces', serif; }
        .card-luxe { border-radius: 35px; border: 1px solid #F3F4F6; background: white; }
        .status-badge { padding: 4px 12px; border-radius: 99px; font-size: 10px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.05em; }
        /* Custom scrollbar untuk tab agar rapi di HP */
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
</head>
<body class="bg-[#FCFBFA] pb-20">

    <header class="bg-white px-6 py-8 flex items-center justify-between border-b border-gray-50">
        <div class="flex flex-col">
            <span class="text-[9px] font-extrabold text-[#C17070] tracking-[0.3em] uppercase mb-0.5">Administrator</span>
            <h1 class="font-luxury text-3xl font-black italic text-gray-900 tracking-tighter">Orders.</h1>
        </div>
        <div class="flex gap-2">
             <a href="<?php echo base_url('index.php/kasus'); ?>" class="bg-gray-900 text-white p-3 rounded-full shadow-lg shadow-gray-200">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" stroke-width="2"></path></svg>
            </a>
        </div>
    </header>

    <div class="px-6 mt-8">
        <?php if($this->session->flashdata('success')): ?>
        <div class="bg-[#FFF5F5] text-[#C17070] p-4 rounded-2xl mb-8 border border-[#FFE4E4] font-bold text-xs flex items-center gap-2">
            ✨ <?php echo $this->session->flashdata('success'); ?>
        </div>
        <?php endif; ?>

        <div class="flex overflow-x-auto no-scrollbar gap-2 mb-8 pb-2">
            <a href="<?php echo base_url('index.php/kasus/admin_pesanan'); ?>" 
               class="whitespace-nowrap px-6 py-3 rounded-full text-[10px] font-black uppercase tracking-widest transition-all <?php echo !$status_aktif ? 'bg-gray-900 text-white shadow-xl shadow-gray-200' : 'bg-white text-gray-400 border border-gray-100'; ?>">
               Semua
            </a>
            <a href="<?php echo base_url('index.php/kasus/admin_pesanan?status=Menunggu Konfirmasi'); ?>" 
               class="whitespace-nowrap px-6 py-3 rounded-full text-[10px] font-black uppercase tracking-widest transition-all <?php echo $status_aktif == 'Menunggu Konfirmasi' ? 'bg-amber-400 text-white shadow-xl shadow-amber-100' : 'bg-white text-gray-400 border border-gray-100'; ?>">
               ⏳ Menunggu
            </a>
            <a href="<?php echo base_url('index.php/kasus/admin_pesanan?status=Diproses'); ?>" 
               class="whitespace-nowrap px-6 py-3 rounded-full text-[10px] font-black uppercase tracking-widest transition-all <?php echo $status_aktif == 'Diproses' ? 'bg-indigo-500 text-white shadow-xl shadow-indigo-100' : 'bg-white text-gray-400 border border-gray-100'; ?>">
               ⚙️ Diproses
            </a>
            <a href="<?php echo base_url('index.php/kasus/admin_pesanan?status=Dikirim'); ?>" 
               class="whitespace-nowrap px-6 py-3 rounded-full text-[10px] font-black uppercase tracking-widest transition-all <?php echo $status_aktif == 'Dikirim' ? 'bg-blue-500 text-white shadow-xl shadow-blue-100' : 'bg-white text-gray-400 border border-gray-100'; ?>">
               🚚 Dikirim
            </a>
            <a href="<?php echo base_url('index.php/kasus/admin_pesanan?status=Selesai'); ?>" 
               class="whitespace-nowrap px-6 py-3 rounded-full text-[10px] font-black uppercase tracking-widest transition-all <?php echo $status_aktif == 'Selesai' ? 'bg-emerald-500 text-white shadow-xl shadow-emerald-100' : 'bg-white text-gray-400 border border-gray-100'; ?>">
               ✅ Selesai
            </a>
        </div>

        <div class="space-y-6">
            <?php foreach($semua_pesanan as $p): ?>
            <div class="card-luxe p-6 shadow-sm shadow-gray-100">
                <div class="flex justify-between items-start mb-6">
                    <div>
                        <h3 class="text-sm font-black text-gray-900"><?php echo strtoupper($p->nama_pembeli); ?></h3>
                        <p class="text-[10px] text-gray-400 font-bold uppercase tracking-widest mt-1"><?php echo date('d M Y • H:i', strtotime($p->tanggal_pesan)); ?></p>
                    </div>
                    <?php 
                        $color = "bg-amber-50 text-amber-600 border-amber-100";
                        if($p->status == 'Diproses') $color = "bg-indigo-50 text-indigo-600 border-indigo-100";
                        if($p->status == 'Dikirim') $color = "bg-blue-50 text-blue-600 border-blue-100";
                        if($p->status == 'Selesai') $color = "bg-emerald-50 text-emerald-600 border-emerald-100";
                        if($p->status == 'Dibatalkan') $color = "bg-rose-50 text-rose-600 border-rose-100";
                    ?>
                    <span class="status-badge border <?php echo $color; ?>">
                        <?php echo $p->status; ?>
                    </span>
                </div>

                <div class="bg-gray-50 rounded-[24px] p-5 mb-6">
                    <p class="text-[11px] font-bold text-gray-400 uppercase tracking-widest mb-2">Item Details</p>
                    <div class="text-xs font-medium text-gray-700 leading-relaxed">
                        <?php 
                            $bersih = str_replace('?', '', $p->barang_teks);
                            echo nl2br($bersih); 
                        ?>
                    </div>
                    <div class="mt-4 pt-4 border-t border-gray-100 text-[10px] text-gray-400">
                        📍 <?php echo $p->alamat_kirim; ?>
                    </div>
                </div>

                <div class="flex items-center justify-between mb-8">
                    <div>
                        <p class="text-[9px] font-bold text-gray-400 uppercase">Total Payment</p>
                        <p class="text-xl font-black text-[#C17070]">Rp <?php echo number_format($p->total_akhir, 0, ',', '.'); ?></p>
                    </div>
                    <div class="flex gap-2">
                        <a href="<?php echo base_url('index.php/kasus/cetak_invoice/'.$p->id); ?>" target="_blank" class="p-3 bg-gray-50 rounded-full text-gray-400 hover:text-gray-600">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" stroke-width="2"></path></svg>
                        </a>
                        <?php if($p->status != 'Dibatalkan'): ?>
                        <a href="<?php echo base_url('index.php/kasus/batalkan_pesanan/'.$p->id); ?>" onclick="return confirm('Batalkan pesanan?')" class="p-3 bg-rose-50 rounded-full text-rose-400 hover:bg-rose-100">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M6 18L18 6M6 6l12 12" stroke-width="2"></path></svg>
                        </a>
                        <?php endif; ?>
                    </div>
                </div>

                <form action="<?php echo base_url('index.php/kasus/update_status_pesanan/'.$p->id); ?>" method="POST" class="space-y-3">
                    <div class="flex gap-3">
                        <select name="status" class="flex-1 bg-gray-50 border-none rounded-2xl px-4 py-3 text-[11px] font-bold uppercase tracking-widest text-gray-600 focus:ring-2 focus:ring-pink-100">
                            <option value="Menunggu Konfirmasi" <?php echo ($p->status == 'Menunggu Konfirmasi') ? 'selected' : ''; ?>>Menunggu</option>
                            <option value="Diproses" <?php echo ($p->status == 'Diproses') ? 'selected' : ''; ?>>Diproses</option>
                            <option value="Dikirim" <?php echo ($p->status == 'Dikirim') ? 'selected' : ''; ?>>Dikirim</option>
                            <option value="Selesai" <?php echo ($p->status == 'Selesai') ? 'selected' : ''; ?>>Selesai</option>
                            <option value="Dibatalkan" <?php echo ($p->status == 'Dibatalkan') ? 'selected' : ''; ?>>Dibatalkan</option>
                        </select>
                        <input type="text" name="nomor_resi" placeholder="Resi No..." value="<?php echo $p->nomor_resi; ?>" class="flex-1 bg-gray-50 border-none rounded-2xl px-4 py-3 text-[11px] font-bold text-gray-600 focus:ring-2 focus:ring-pink-100">
                    </div>
                    <button type="submit" class="w-full bg-[#C17070] text-white py-4 rounded-2xl text-[10px] font-black uppercase tracking-[0.2em] shadow-lg shadow-pink-100 active:scale-95 transition-all">
                        Update Status & Tracking
                    </button>
                </form>
            </div>
            <?php endforeach; ?>

            <?php if(empty($semua_pesanan)): ?>
            <div class="py-20 text-center">
                <div class="mb-4 flex justify-center">
                    <svg class="w-16 h-16 text-gray-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0a2 2 0 01-2 2H6a2 2 0 01-2-2m16 0h-1.5M4 13H5.5m1.5 7h10m-8-3l2 2 4-4" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg>
                </div>
                <p class="font-luxury text-xl italic text-gray-300">No orders found in this category.</p>
                <a href="<?php echo base_url('index.php/kasus/admin_pesanan'); ?>" class="text-[10px] font-bold text-[#C17070] uppercase mt-4 inline-block tracking-widest underline">Show All Orders</a>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="h-20"></div>

</body>
</html>