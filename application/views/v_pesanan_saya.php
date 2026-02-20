<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesanan Saya | Citra Boutique</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; scroll-behavior: smooth; }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .modal-blur { backdrop-filter: blur(8px); background-color: rgba(0,0,0,0.4); }
        .active-tab { color: #C17070; border-bottom: 4px solid #C17070; }
        .btn-hover { transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); }
        .btn-hover:hover { transform: translateY(-2px); }
        .stepper-active { color: #C17070; }
        
        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
        .card-animate { animation: fadeIn 0.4s ease forwards; }
        
        .rating-star { cursor: pointer; transition: color 0.2s; }
        .rating-star:hover, .rating-star.active { color: #fbbf24; }

        /* Custom SweetAlert Style agar senada dengan Citra Boutique */
        .swal2-popup { border-radius: 32px !important; font-family: 'Plus Jakarta Sans', sans-serif !important; }
        .swal2-confirm { border-radius: 12px !important; font-weight: 800 !important; text-transform: uppercase !important; letter-spacing: 1px !important; font-size: 11px !important; }
        .swal2-cancel { border-radius: 12px !important; font-weight: 800 !important; text-transform: uppercase !important; letter-spacing: 1px !important; font-size: 11px !important; }
    </style>
</head>
<body class="bg-[#F8F9FA] min-h-screen pb-32">

    <header class="bg-white sticky top-0 z-50 border-b border-gray-100 shadow-sm">
        <div class="container mx-auto px-4 md:px-8 h-20 flex items-center justify-between">
            <div class="flex items-center gap-4">
                <a href="<?= base_url('index.php/kasus') ?>" class="w-10 h-10 flex items-center justify-center rounded-full hover:bg-gray-100 transition-all">
                    <i class="fa-solid fa-arrow-left text-gray-800"></i>
                </a>
                <h1 class="text-xl font-extrabold text-gray-900 tracking-tight">Pesanan Saya</h1>
            </div>
            <div class="hidden md:block text-right">
                <span class="text-sm font-medium text-gray-500 italic">Cek status paketmu di sini ya, Kak! ✨</span>
            </div>
        </div>

        <div class="bg-white border-t border-gray-50">
            <div class="container mx-auto px-4 flex justify-start md:justify-center overflow-x-auto no-scrollbar gap-2 md:gap-8">
                <?php 
                $tabs = [
                    'semua' => 'SEMUA', 
                    'Belum_Bayar' => 'BELUM BAYAR', 
                    'Menunggu_Verifikasi' => 'VERIFIKASI', 
                    'Sedang_Dikemas' => 'DIKEMAS', 
                    'Dikirim' => 'DIKIRIM', 
                    'Selesai' => 'SELESAI',
                    'Dibatalkan' => 'DIBATALKAN'
                ]; 
                ?>
                <?php foreach($tabs as $key => $label): ?>
                    <a href="<?= base_url('index.php/kasus/pesanan_saya/'.$key) ?>" 
                       class="px-4 py-4 text-[10px] md:text-xs font-bold whitespace-nowrap transition-all <?= $status_aktif == $key ? 'active-tab' : 'text-gray-400 hover:text-gray-600 border-b-4 border-transparent' ?>">
                        <?= $label ?>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </header>

    <main class="container mx-auto px-4 md:px-8 py-8">
        
        <?php if($this->session->flashdata('success')): ?>
            <div id="flash-success" data-message="<?= $this->session->flashdata('success') ?>" class="hidden"></div>
        <?php endif; ?>

        <?php if($this->session->flashdata('error')): ?>
            <div id="flash-error" data-message="<?= $this->session->flashdata('error') ?>" class="hidden"></div>
        <?php endif; ?>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php if(!empty($pesanan)): foreach($pesanan as $p): ?>
                <div class="bg-white rounded-[32px] p-6 shadow-sm border border-gray-100 hover:shadow-md transition-all relative overflow-hidden group card-animate">
                    
                    <div class="flex justify-between items-start mb-6">
                        <div>
                            <span class="text-[10px] font-bold text-gray-400 uppercase tracking-widest block mb-1">ID Pesanan</span>
                            <span class="text-sm font-black text-gray-800">#CB-<?= $p->id ?></span>
                        </div>
                        <span class="px-3 py-1 
                            <?php 
                                if($p->status == 'Belum Bayar') echo 'bg-amber-50 text-amber-500';
                                elseif($p->status == 'Dikirim') echo 'bg-blue-50 text-blue-500';
                                elseif($p->status == 'Selesai') echo 'bg-green-50 text-green-500';
                                elseif($p->status == 'Dibatalkan') echo 'bg-red-50 text-red-400';
                                else echo 'bg-pink-50 text-[#C17070]';
                            ?> 
                            text-[9px] font-black rounded-full uppercase tracking-wider">
                            <?= str_replace('_', ' ', $p->status) ?>
                        </span>
                    </div>

                    <div class="mb-6">
                        <p class="text-[10px] text-gray-400 font-bold uppercase tracking-widest mb-2">Item Belanja:</p>
                        <div class="bg-gray-50/50 p-4 rounded-2xl border border-gray-100">
                            <div class="text-xs text-gray-600 italic leading-relaxed">
                                <?= nl2br($p->barang_teks) ?>
                            </div>
                        </div>
                        <p class="text-[9px] text-gray-400 mt-2 italic"><i class="fa-regular fa-clock mr-1"></i> Dipesan pada: <?= date('d M Y, H:i', strtotime($p->tanggal)) ?></p>
                    </div>

                    <div class="flex items-center gap-4 p-4 bg-gray-50 rounded-2xl mb-6 border border-gray-100">
                        <div class="w-10 h-10 bg-white rounded-xl flex items-center justify-center text-[#C17070] shadow-sm">
                            <i class="fa-solid <?= strtolower($p->metode_pembayaran) == 'cod' ? 'fa-hand-holding-dollar' : 'fa-wallet' ?> text-lg"></i>
                        </div>
                        <div>
                            <p class="text-[9px] text-gray-400 font-bold uppercase tracking-widest">Tagihan (<?= strtoupper($p->metode_pembayaran) ?>)</p>
                            <p class="text-lg font-black text-gray-900">Rp <?= number_format($p->total_akhir, 0, ',', '.') ?></p>
                        </div>
                    </div>

                    <?php if($p->status != 'Dibatalkan'): ?>
                    <div class="flex justify-between items-center mb-6 px-2">
                        <div class="flex flex-col items-center gap-1">
                            <div class="w-2 h-2 rounded-full <?= in_array($p->status, ['Belum Bayar','Menunggu Verifikasi','Sedang Dikemas','Dikirim','Selesai']) ? 'bg-[#C17070]' : 'bg-gray-200' ?>"></div>
                            <span class="text-[7px] font-bold text-gray-400 uppercase">Bayar</span>
                        </div>
                        <div class="h-[1px] flex-1 bg-gray-100"></div>
                        <div class="flex flex-col items-center gap-1">
                            <div class="w-2 h-2 rounded-full <?= in_array($p->status, ['Sedang Dikemas','Dikirim','Selesai']) ? 'bg-[#C17070]' : 'bg-gray-200' ?>"></div>
                            <span class="text-[7px] font-bold text-gray-400 uppercase">Proses</span>
                        </div>
                        <div class="h-[1px] flex-1 bg-gray-100"></div>
                        <div class="flex flex-col items-center gap-1">
                            <div class="w-2 h-2 rounded-full <?= in_array($p->status, ['Dikirim','Selesai']) ? 'bg-[#C17070]' : 'bg-gray-200' ?>"></div>
                            <span class="text-[7px] font-bold text-gray-400 uppercase">Kirim</span>
                        </div>
                    </div>
                    <?php endif; ?>

                    <div class="space-y-3">
                        
                        <?php if($p->status == 'Belum Bayar'): ?>
                            <?php if(strtoupper($p->metode_pembayaran) == 'COD'): ?>
                                <div class="bg-blue-50 border border-blue-100 p-4 rounded-2xl mb-2 text-center">
                                    <p class="text-[10px] text-blue-700 font-bold leading-relaxed">
                                        <i class="fa-solid fa-truck-fast mr-1"></i> Pesanan COD sedang divalidasi oleh Admin Citra Boutique.
                                    </p>
                                </div>
                            <?php else: ?>
                                <div class="text-center mb-3">
                                    <p class="text-[9px] text-red-400 font-bold uppercase tracking-wider animate-pulse">
                                        <i class="fa-solid fa-circle-exclamation mr-1"></i> Segera bayar sebelum 24 jam!
                                    </p>
                                </div>

                                <button onclick="toggleModal('modal-pay-<?= $p->id ?>')" class="w-full bg-amber-50 text-amber-700 py-3 rounded-xl text-[10px] font-black tracking-widest uppercase border border-amber-200 hover:bg-amber-100 transition-all btn-hover">
                                    <i class="fa-solid fa-qrcode mr-1"></i> LIHAT CARA BAYAR / QRIS
                                </button>

                                <form action="<?= base_url('index.php/kasus/upload_pembayaran') ?>" method="post" enctype="multipart/form-data">
                                    <input type="hidden" name="id_pesanan" value="<?= $p->id ?>">
                                    <label class="block relative cursor-pointer my-2">
                                        <input type="file" name="bukti" required class="hidden" onchange="updateFileName(this, <?= $p->id ?>)">
                                        <div id="label-file-<?= $p->id ?>" class="w-full py-3 border-2 border-dashed border-pink-100 rounded-xl text-center text-[10px] font-black text-gray-400 hover:border-[#C17070] transition-all bg-white">
                                            <i class="fa-solid fa-camera mr-2"></i> PILIH FOTO BUKTI
                                        </div>
                                    </label>
                                    <button type="submit" class="w-full bg-gray-900 text-white py-3.5 rounded-xl text-[10px] font-black tracking-widest uppercase hover:bg-[#C17070] transition-all btn-hover shadow-lg">
                                        KONFIRMASI PEMBAYARAN
                                    </button>
                                </form>
                            <?php endif; ?>

                            <button onclick="confirmCancel('<?= base_url('index.php/kasus/batal_pesanan/'.$p->id) ?>')"
                               class="block w-full text-center border border-red-50 text-red-300 py-3 rounded-xl text-[10px] font-bold uppercase tracking-widest hover:bg-red-50 hover:text-red-500 transition-all mt-2">
                                 BATALKAN PESANAN
                            </button>

                        <?php elseif($p->status == 'Menunggu Verifikasi'): ?>
                            <div class="w-full py-4 bg-amber-50 text-amber-600 rounded-xl text-[10px] font-black text-center uppercase border border-amber-100 italic">
                                <i class="fa-solid fa-hourglass-half animate-pulse mr-2"></i> Sedang Dicek Oleh Admin...
                            </div>
                            <p class="text-[9px] text-gray-400 text-center font-medium px-4 mt-2">Sabar ya kak, verifikasi biasanya memakan waktu 5-15 menit.</p>

                        <?php elseif($p->status == 'Sedang Dikemas'): ?>
                            <div class="w-full py-4 bg-blue-50 text-blue-600 rounded-xl text-[10px] font-black text-center uppercase border border-blue-100">
                                <i class="fa-solid fa-box-open mr-2"></i> Produk Sedang Disiapkan & Quality Control
                            </div>

                        <?php elseif($p->status == 'Dikirim'): ?>
                            <div class="bg-blue-50 p-4 rounded-xl mb-2 text-center border border-blue-100">
                                <p class="text-[9px] font-bold text-blue-400 uppercase tracking-tighter">Nomor Resi Pengiriman</p>
                                <div class="flex items-center justify-center gap-2 mt-1">
                                    <p class="text-xs font-black text-blue-700 uppercase">CB-EXP-<?= $p->id ?>-001</p>
                                    <button onclick="copyResi('CB-EXP-<?= $p->id ?>-001')" class="text-blue-300 hover:text-blue-700"><i class="fa-solid fa-copy text-[10px]"></i></button>
                                </div>
                            </div>
                            <button onclick="confirmFinish('<?= base_url('index.php/kasus/update_status_pesanan/'.$p->id.'/Selesai') ?>')"
                               class="block w-full text-center bg-green-500 text-white py-4 rounded-xl text-[10px] font-black tracking-widest uppercase hover:bg-green-600 shadow-md btn-hover">
                                KONFIRMASI TERIMA BARANG ✅
                            </button>

                        <?php elseif($p->status == 'Selesai'): ?>
                            <div class="w-full py-4 bg-green-50 text-green-600 rounded-xl text-[10px] font-black text-center uppercase mb-2 border border-green-100">
                                <i class="fa-solid fa-circle-check mr-2"></i> Pesanan Selesai
                            </div>
                            <button onclick="openModalUlasan(<?= $p->id ?>)" class="block w-full text-center bg-[#C17070] text-white py-3 rounded-xl text-[10px] font-black uppercase btn-hover shadow-lg shadow-pink-100 mb-2">
                                BERI ULASAN & RATING ⭐
                            </button>
                            <a href="<?= base_url('index.php/kasus') ?>" class="block w-full text-center bg-gray-100 text-gray-500 py-3 rounded-xl text-[10px] font-black uppercase btn-hover">
                                BELANJA LAGI
                            </a>

                        <?php elseif($p->status == 'Dibatalkan'): ?>
                            <div class="w-full py-4 bg-gray-100 text-gray-400 rounded-xl text-[10px] font-black text-center uppercase border border-gray-200 italic">
                                <i class="fa-solid fa-ban mr-2"></i> Pesanan Dibatalkan
                            </div>
                            <p class="text-[8px] text-gray-400 text-center mt-2 italic leading-relaxed">Jangan sedih ya kak, yuk checkout item cantik lainnya!</p>
                        <?php endif; ?>
                    </div>
                </div>

                <?php if(strtoupper($p->metode_pembayaran) != 'COD' && $p->status == 'Belum Bayar'): ?>
                <div id="modal-pay-<?= $p->id ?>" class="hidden fixed inset-0 z-[70] flex items-center justify-center px-4 modal-blur p-4">
                    <div class="bg-white w-full max-w-sm rounded-[32px] p-8 shadow-2xl scale-95 transition-all max-h-[90vh] overflow-y-auto border border-gray-100">
                        <div class="text-center mb-6">
                            <h3 class="text-lg font-black text-gray-900">Pembayaran QRIS</h3>
                            <p class="text-[10px] text-gray-400 font-bold uppercase mt-1 tracking-widest">Citra Boutique Official</p>
                        </div>
                        
                        <div class="bg-white border-4 border-gray-50 rounded-[32px] p-6 mb-6 shadow-inner flex flex-col items-center">
                            <img src="https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=Pembayaran-CB-<?= $p->id ?>-Rp<?= $p->total_akhir ?>" alt="QRIS" class="w-48 h-48 rounded-lg mb-4">
                            <p class="text-[10px] font-bold text-gray-400">ID PEMBAYARAN: CB-TRX-<?= $p->id ?></p>
                        </div>

                        <div class="bg-gray-50 rounded-2xl p-5 mb-6 space-y-4 text-xs border border-gray-100">
                            <div class="flex justify-between items-center">
                                <span class="text-gray-400 font-bold uppercase">Total Tagihan</span>
                                <span class="font-black text-xl text-[#C17070]">Rp <?= number_format($p->total_akhir, 0, ',', '.') ?></span>
                            </div>
                            <div class="pt-2 border-t border-gray-200">
                                <p class="text-[9px] text-gray-400 font-bold uppercase mb-2">Langkah Bayar:</p>
                                <ol class="text-[10px] text-gray-600 space-y-2 list-decimal ml-4 font-medium">
                                    <li>Screenshot atau simpan QR Code di atas.</li>
                                    <li>Buka aplikasi Bank (BCA, Mandiri, dll) atau E-Wallet (Gopay, OVO).</li>
                                    <li>Pilih menu <span class="font-bold">Scan QRIS</span> dan masukkan screenshot tadi.</li>
                                    <li>Lakukan pembayaran sesuai nominal.</li>
                                    <li>Upload bukti foto struk/screenshot ke tombol <span class="text-[#C17070] font-bold">PILIH FOTO BUKTI</span>.</li>
                                </ol>
                            </div>
                        </div>

                        <button onclick="toggleModal('modal-pay-<?= $p->id ?>')" class="w-full bg-gray-900 text-white py-4 rounded-2xl text-[11px] font-black uppercase tracking-widest shadow-lg shadow-gray-200">
                            OKE, SAYA MENGERTI
                        </button>
                    </div>
                </div>
                <?php endif; ?>

            <?php endforeach; else: ?>
                <div class="col-span-full text-center py-24">
                    <div class="w-32 h-32 bg-white rounded-full flex items-center justify-center mx-auto mb-6 shadow-sm text-gray-200">
                        <i class="fa-solid fa-box-open text-5xl"></i>
                    </div>
                    <h3 class="text-gray-800 font-black text-xl mb-2 italic" style="font-family: serif;">Kosong nih, Kak!</h3>
                    <p class="text-gray-400 font-medium text-sm mb-10 max-w-xs mx-auto">Yuk, isi keranjangmu dengan koleksi butik terbaik kami hari ini.</p>
                    <a href="<?= base_url('index.php/kasus') ?>" class="inline-block px-10 py-4 bg-[#C17070] text-white rounded-full text-xs font-black uppercase tracking-widest shadow-xl shadow-pink-100 hover:scale-105 transition-all">JELAJAHI KOLEKSI</a>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <div id="modal-ulasan" class="hidden fixed inset-0 z-[100] flex items-center justify-center px-4 modal-blur p-4">
        <div class="bg-white w-full max-w-sm rounded-[32px] p-8 shadow-2xl border border-gray-100">
            <div class="text-center mb-6">
                <div class="w-16 h-16 bg-pink-50 text-[#C17070] rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fa-solid fa-heart text-2xl"></i>
                </div>
                <h3 class="text-lg font-black text-gray-900">Beri Ulasan</h3>
                <p class="text-[10px] text-gray-400 font-bold uppercase mt-1 tracking-widest">Kepuasanmu Prioritas Kami</p>
            </div>

            <form action="<?= base_url('index.php/kasus/kirim_ulasan') ?>" method="post">
                <input type="hidden" name="id_pesanan" id="input_id_pesanan">
                <input type="hidden" name="id_produk" value="1"> 

                <div class="flex justify-center gap-2 mb-6 text-2xl text-gray-200">
                    <input type="hidden" name="rating" id="rating_value" value="5">
                    <i class="fa-solid fa-star rating-star active" onclick="setRating(1)"></i>
                    <i class="fa-solid fa-star rating-star active" onclick="setRating(2)"></i>
                    <i class="fa-solid fa-star rating-star active" onclick="setRating(3)"></i>
                    <i class="fa-solid fa-star rating-star active" onclick="setRating(4)"></i>
                    <i class="fa-solid fa-star rating-star active" onclick="setRating(5)"></i>
                </div>

                <textarea name="komentar" required placeholder="Tuliskan pesan kesanmu tentang produk ini ya Kak..." 
                    class="w-full bg-gray-50 border border-gray-100 rounded-2xl p-4 text-xs focus:ring-2 focus:ring-pink-200 outline-none mb-6 h-24 italic"></textarea>

                <div class="flex gap-3">
                    <button type="button" onclick="closeModalUlasan()" class="flex-1 py-4 text-[10px] font-black uppercase text-gray-400">BATAL</button>
                    <button type="submit" class="flex-[2] bg-gray-900 text-white py-4 rounded-2xl text-[10px] font-black uppercase tracking-widest shadow-lg">KIRIM ULASAN</button>
                </div>
            </form>
        </div>
    </div>

    <nav class="fixed bottom-6 left-1/2 -translate-x-1/2 w-[92%] md:w-[420px] bg-gray-900/90 backdrop-blur-xl rounded-[35px] px-8 py-5 flex justify-between items-center z-[100] shadow-2xl border border-white/10">
        <a href="<?= base_url('index.php/kasus') ?>" class="text-gray-400 hover:text-[#C17070] transition-all"><i class="fa-solid fa-house text-xl"></i></a>
        <a href="<?= base_url('index.php/kasus/keranjang') ?>" class="text-gray-400 hover:text-[#C17070] transition-all"><i class="fa-solid fa-bag-shopping text-xl"></i></a>
        <a href="<?= base_url('index.php/kasus/pesanan_saya') ?>" class="text-[#C17070] relative scale-110">
            <i class="fa-solid fa-receipt text-xl"></i>
            <span class="absolute -top-1 -right-1 w-2 h-2 bg-white rounded-full animate-ping"></span>
        </a>
        <a href="<?= base_url('index.php/kasus/profil') ?>" class="text-gray-400 hover:text-[#C17070] transition-all"><i class="fa-solid fa-user text-xl"></i></a>
    </nav>

    <script>
        // --- SWEETALERT NOTIFICATION ---
        window.onload = function() {
            const successMsg = document.getElementById('flash-success');
            const errorMsg = document.getElementById('flash-error');
            
            if(successMsg) {
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: successMsg.getAttribute('data-message'),
                    showConfirmButton: false,
                    timer: 2500
                });
            }
            if(errorMsg) {
                Swal.fire({
                    icon: 'error',
                    title: 'Waduh...',
                    text: errorMsg.getAttribute('data-message'),
                    confirmButtonColor: '#C17070'
                });
            }
        };

        // --- KONFIRMASI BATAL ---
        function confirmCancel(url) {
            Swal.fire({
                title: 'Beneran mau batal? 🥺',
                text: "Anda yakin mau dibatalkan pesanannya?...",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#aaa',
                confirmButtonText: 'Ya, Batalkan',
                cancelButtonText: 'Tutup'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = url;
                }
            })
        }

        // --- KONFIRMASI TERIMA BARANG ---
        function confirmFinish(url) {
            Swal.fire({
                title: 'Pesanan Diterima?',
                text: "Sudah terima barangnya? Pastikan semua sesuai ya Kak! ✨",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#22c55e',
                cancelButtonColor: '#aaa',
                confirmButtonText: 'Ya, Sesuai!',
                cancelButtonText: 'Belum'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = url;
                }
            })
        }

        // --- COPY RESI ---
        function copyResi(text) {
            navigator.clipboard.writeText(text).then(() => {
                const Toast = Swal.mixin({
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 2000,
                    timerProgressBar: true
                });
                Toast.fire({
                    icon: 'success',
                    title: 'Resi disalin!'
                });
            });
        }

        // --- MODAL & RATING LOGIC ---
        function toggleModal(id) {
            const modal = document.getElementById(id);
            if (modal) {
                if(modal.classList.contains('hidden')) {
                    modal.classList.remove('hidden');
                    modal.classList.add('flex');
                    document.body.style.overflow = 'hidden';
                } else {
                    modal.classList.add('hidden');
                    modal.classList.remove('flex');
                    document.body.style.overflow = 'auto';
                }
            }
        }

        function openModalUlasan(id_pesanan) {
            document.getElementById('input_id_pesanan').value = id_pesanan;
            const modal = document.getElementById('modal-ulasan');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            document.body.style.overflow = 'hidden';
        }

        function closeModalUlasan() {
            const modal = document.getElementById('modal-ulasan');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            document.body.style.overflow = 'auto';
        }

        function setRating(val) {
            document.getElementById('rating_value').value = val;
            const stars = document.querySelectorAll('.rating-star');
            stars.forEach((star, index) => {
                if (index < val) {
                    star.classList.add('text-amber-400', 'active');
                    star.classList.remove('text-gray-200');
                } else {
                    star.classList.remove('text-amber-400', 'active');
                    star.classList.add('text-gray-200');
                }
            });
        }

        function updateFileName(input, id) {
            const label = document.getElementById('label-file-' + id);
            if (input.files && input.files[0]) {
                const fileName = input.files[0].name;
                label.innerHTML = `<i class="fa-solid fa-circle-check text-green-500 mr-2"></i> ${fileName.substring(0, 15)}... SIAP!`;
                label.classList.replace('border-pink-100', 'border-green-400');
                label.classList.replace('text-gray-400', 'text-green-600');
                label.classList.add('bg-green-50');
            }
        }

        window.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                const modals = document.querySelectorAll('.modal-blur');
                modals.forEach(m => {
                    m.classList.add('hidden');
                    m.classList.remove('flex');
                });
                document.body.style.overflow = 'auto';
            }
        });
    </script>
</body>
</html>