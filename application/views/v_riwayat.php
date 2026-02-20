<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $judul; ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700&family=Playfair+Display:ital,wght@0,700;1,700&display=swap" rel="stylesheet">
</head>
<body class="bg-gray-50 font-['Plus_Jakarta_Sans']">

    <nav class="p-8 bg-white shadow-sm">
        <div class="max-w-4xl mx-auto flex justify-between items-center">
            <a href="<?php echo base_url('index.php/kasus'); ?>" class="text-[10px] font-bold uppercase tracking-[0.3em] text-gray-400 hover:text-[#C17070] transition-all flex items-center gap-2">
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="3" d="M15 19l-7-7 7-7"></path></svg>
                Kembali Belanja
            </a>
            <h2 style="font-family: 'Playfair Display', serif;" class="text-xl font-bold italic text-slate-800">Riwayat Belanja</h2>
        </div>
    </nav>

    <main class="max-w-4xl mx-auto px-6 py-12">
        <div class="space-y-6">
            <?php if(empty($riwayat)): ?>
                <div class="text-center py-20 bg-white rounded-[40px] shadow-sm border border-dashed border-gray-200">
                    <p class="text-gray-400 italic">Kamu belum pernah berbelanja di sini.</p>
                </div>
            <?php else: ?>
                <?php foreach($riwayat as $r): ?>
                <div class="bg-white rounded-[32px] shadow-sm p-8 border border-gray-100 hover:shadow-md transition-shadow">
                    <div class="flex flex-wrap justify-between items-start gap-4">
                        <div>
                            <span class="text-[10px] font-bold text-gray-300 uppercase tracking-widest">
                                Tanggal Pesanan: <?php echo date('d M Y, H:i', strtotime($r->tanggal_pesan)); ?>
                            </span>
                            
                            <div class="mt-2 flex items-center gap-2">
                                <?php 
                                    $status_class = "bg-amber-50 text-amber-600 border-amber-100";
                                    if($r->status == 'Dikirim') $status_class = "bg-blue-50 text-blue-600 border-blue-100";
                                    if($r->status == 'Selesai') $status_class = "bg-emerald-50 text-emerald-600 border-emerald-100";
                                ?>
                                <span class="px-3 py-1 rounded-full text-[9px] font-bold uppercase border <?php echo $status_class; ?>">
                                    <?php echo $r->status; ?>
                                </span>
                            </div>
                        </div>
                        <div class="text-right">
                            <span class="text-xs text-gray-400">Total Pembayaran:</span>
                            <div class="text-xl font-bold text-[#C17070]">Rp <?php echo number_format($r->total_akhir, 0, ',', '.'); ?></div>
                            
                            <a href="<?php echo base_url('index.php/kasus/cetak_invoice/'.$r->id); ?>" target="_blank" class="mt-3 inline-flex items-center gap-2 text-[10px] font-bold text-gray-400 hover:text-[#C17070] transition-colors uppercase tracking-widest">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                                Cetak Nota
                            </a>
                        </div>
                    </div>

                    <div class="mt-6 pt-6 border-t border-gray-50 flex flex-col md:flex-row gap-8">
                        <div class="flex-1">
                            <h4 class="text-[10px] font-bold uppercase text-gray-400 mb-3 tracking-widest">Barang yang dibeli:</h4>
                            <div class="text-sm text-gray-600 leading-relaxed italic bg-slate-50 p-4 rounded-2xl border border-slate-100">
                                <?php echo nl2br($r->barang_teks); ?>
                            </div>
                        </div>

                        <div class="flex-1">
                            <h4 class="text-[10px] font-bold uppercase text-gray-400 mb-3 tracking-widest">Informasi Pengiriman:</h4>
                            <div class="bg-gray-50 rounded-2xl p-4 border border-gray-100">
                                <p class="text-[11px] text-gray-500 leading-relaxed mb-4">
                                    📍 <?php echo $r->alamat_kirim; ?>
                                </p>
                                
                                <?php if(!empty($r->nomor_resi)): ?>
                                    <div class="bg-white p-3 rounded-xl border border-blue-100 shadow-sm">
                                        <p class="text-[10px] font-bold text-blue-400 uppercase tracking-tighter mb-1">Nomor Resi (Kurir):</p>
                                        <div class="flex items-center justify-between">
                                            <span class="text-sm font-bold text-slate-800 tracking-widest"><?php echo $r->nomor_resi; ?></span>
                                            <a href="https://www.cekresi.com/?noresi=<?php echo $r->nomor_resi; ?>" target="_blank" class="text-[10px] font-bold text-blue-600 hover:underline">Lacak Paket</a>
                                        </div>
                                    </div>
                                <?php else: ?>
                                    <div class="flex items-center gap-2 text-gray-400">
                                        <svg class="w-3 h-3 animate-pulse" fill="currentColor" viewBox="0 0 20 20"><path d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z"></path></svg>
                                        <p class="text-[10px] italic">Sedang disiapkan oleh Citra Boutique...</p>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </main>

</body>
</html>