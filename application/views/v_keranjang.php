<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout Premium | Citra Boutique</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #FFFBFA; color: #1A1A1A; }
        .method-card input:checked + .card-content { border-color: #C17070; background-color: #FFF5F5; }
        .method-card input:checked + .card-content .check-icon { display: flex; }
        .transition-soft { transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); }
        .modal-enter { animation: modalIn 0.4s cubic-bezier(0.16, 1, 0.3, 1); }
        @keyframes modalIn { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
        
        /* Estetika Voucher */
        .voucher-card {
            background: linear-gradient(135deg, #ffffff 0%, #fff5f5 100%);
            border: 1px solid #fee2e2;
            position: relative;
            overflow: hidden;
        }
        .voucher-card::before, .voucher-card::after {
            content: ''; position: absolute; width: 20px; height: 20px; 
            background: #FFFBFA; border-radius: 50%; top: 50%; transform: translateY(-50%);
        }
        .voucher-card::before { left: -12px; border-right: 1px solid #fee2e2; }
        .voucher-card::after { right: -12px; border-left: 1px solid #fee2e2; }

        /* Custom SweetAlert Style biar nyambung sama tema Citra Boutique */
        .swal2-popup {
            border-radius: 32px !important;
            font-family: 'Plus Jakarta Sans', sans-serif !important;
            padding: 2em !important;
        }
        .swal2-confirm {
            border-radius: 16px !important;
            padding: 12px 35px !important;
            font-weight: 800 !important;
            text-transform: uppercase !important;
            letter-spacing: 1px !important;
        }
    </style>
</head>
<body class="min-h-screen pb-32">

    <div class="bg-white/80 backdrop-blur-md border-b border-pink-50 sticky top-0 z-50">
        <div class="max-w-2xl mx-auto px-6 h-20 flex items-center justify-between">
            <a href="<?= base_url('index.php/kasus') ?>" class="w-10 h-10 flex items-center justify-center rounded-xl bg-gray-50">
                <i class="fa-solid fa-chevron-left text-gray-800"></i>
            </a>
            <h1 class="text-lg font-bold text-gray-800">Konfirmasi Pesanan</h1>
            <div class="w-10"></div>
        </div>
    </div>

    <main class="max-w-2xl mx-auto p-6">
        <?php if(!empty($isi)): ?>
            
            <div class="bg-white p-6 rounded-[28px] border border-pink-50 mb-6 shadow-sm">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Alamat Pengiriman</h3>
                    <button onclick="openAddressModal()" class="text-[10px] font-bold text-[#C17070] bg-pink-50 px-3 py-1 rounded-lg">UBAH</button>
                </div>
                <p class="text-sm font-bold"><span id="namaPenerima">Belum diisi</span> | <span id="telpPenerima" class="text-gray-500">08xxx</span></p>
                <p id="detailAlamat" class="text-xs text-gray-400 mt-1 italic">Klik ubah untuk mengisi alamat...</p>
            </div>

            <div class="space-y-3 mb-8">
                <?php 
                $total_belanja = 0;
                foreach($isi as $id => $item): 
                    $subtotal = $item['harga'] * $item['jumlah'];
                    $total_belanja += $subtotal;
                ?>
                <div class="bg-white p-4 rounded-3xl border border-pink-50 flex items-center gap-4">
                    <img src="<?= base_url('assets/images/'.$item['foto']) ?>" class="w-16 h-16 rounded-2xl object-cover bg-gray-50">
                    <div class="flex-1">
                        <h3 class="font-bold text-xs text-gray-800"><?= $item['nama'] ?></h3>
                        <p class="text-[#C17070] font-bold text-xs">Rp <?= number_format($item['harga'], 0, ',', '.') ?> <span class="text-gray-300 ml-2">x<?= $item['jumlah'] ?></span></p>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <div onclick="openVoucherModal()" class="bg-white p-5 rounded-3xl border border-pink-50 mb-8 flex items-center justify-between cursor-pointer hover:bg-pink-50 transition-soft">
                <div class="flex items-center gap-4">
                    <div class="w-10 h-10 bg-pink-100 rounded-xl flex items-center justify-center text-[#C17070]">
                        <i class="fa-solid fa-ticket-simple"></i>
                    </div>
                    <div>
                        <h4 class="text-xs font-bold text-gray-800 uppercase tracking-tighter">Voucher Belanja</h4>
                        <p id="voucherStatusLabel" class="text-[10px] text-gray-400">Pilih voucher diskon spesialmu</p>
                    </div>
                </div>
                <i class="fa-solid fa-chevron-right text-gray-300 text-xs"></i>
            </div>

            <form id="formCheckout" action="<?= base_url('index.php/kasus/checkout') ?>" method="post">
                <input type="hidden" name="nama_pembeli" id="hiddenNama">
                <input type="hidden" name="telp_penerima" id="hiddenTelp">
                <input type="hidden" name="alamat_lengkap" id="hiddenAlamat">
                <input type="hidden" name="kode_voucher" id="inputKodeVoucher">

                <div class="mb-8">
                    <h3 class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-4 ml-2">Metode Pembayaran</h3>
                    <div class="space-y-3">
                        
                        <label class="method-card cursor-pointer block group">
                            <input type="radio" name="metode_pembayaran" value="Transfer" class="hidden" checked onclick="toggleDetailBayar(true)">
                            <div class="card-content p-5 border-2 border-white bg-white rounded-[32px] transition-soft shadow-sm">
                                <div class="flex items-center justify-between mb-4">
                                    <div class="flex items-center gap-4">
                                        <div class="w-12 h-12 bg-pink-50 rounded-2xl flex items-center justify-center text-[#C17070]">
                                            <i class="fa-solid fa-building-columns text-xl"></i>
                                        </div>
                                        <div>
                                            <p class="text-xs font-bold text-gray-800">Transfer Bank / E-Wallet</p>
                                            <p class="text-[10px] text-gray-400">Proses Cepat & Aman</p>
                                        </div>
                                    </div>
                                    <div class="check-icon hidden w-6 h-6 bg-[#C17070] rounded-full items-center justify-center text-white text-[10px]">
                                        <i class="fa-solid fa-check"></i>
                                    </div>
                                </div>

                                <div id="infoRekening" class="space-y-2 pt-4 border-t border-dashed border-gray-100">
                                    <div class="flex items-center justify-between p-3 bg-blue-50/50 rounded-2xl border border-blue-100">
                                        <div class="flex items-center gap-3">
                                            <img src="https://upload.wikimedia.org/wikipedia/commons/5/5c/Bank_Central_Asia.svg" class="w-8">
                                            <span class="text-[10px] font-bold text-blue-900">1234567890</span>
                                        </div>
                                        <button type="button" onclick="salin('1234567890')" class="text-[9px] font-bold text-blue-600 bg-white px-3 py-1.5 rounded-lg border border-blue-100 shadow-sm">SALIN</button>
                                    </div>
                                    <div class="flex items-center justify-between p-3 bg-yellow-50/50 rounded-2xl border border-yellow-100">
                                        <div class="flex items-center gap-3">
                                            <img src="https://upload.wikimedia.org/wikipedia/id/thumb/f/fa/Bank_Mandiri_logo.svg/1200px-Bank_Mandiri_logo.svg.png" class="w-8">
                                            <span class="text-[10px] font-bold text-gray-800">0987654321</span>
                                        </div>
                                        <button type="button" onclick="salin('0987654321')" class="text-[9px] font-bold text-yellow-700 bg-white px-3 py-1.5 rounded-lg border border-yellow-100 shadow-sm">SALIN</button>
                                    </div>
                                    <div class="grid grid-cols-2 gap-2 mt-2">
                                        <div class="p-3 bg-gray-50 rounded-2xl flex items-center justify-between border border-gray-100">
                                            <img src="https://upload.wikimedia.org/wikipedia/commons/7/72/Logo_dana_blue.svg" class="h-4">
                                            <button type="button" onclick="salin('08123456789')" class="text-[8px] font-bold text-blue-500">SALIN</button>
                                        </div>
                                        <div class="p-3 bg-gray-50 rounded-2xl flex items-center justify-between border border-gray-100">
                                            <img src="https://upload.wikimedia.org/wikipedia/commons/e/eb/Logo_ovo_purple.svg" class="h-4">
                                            <button type="button" onclick="salin('08123456789')" class="text-[8px] font-bold text-purple-500">SALIN</button>
                                        </div>
                                    </div>

                                    <div class="p-4 bg-white rounded-3xl border-2 border-dashed border-gray-100 text-center mt-3">
                                        <p class="text-[8px] font-bold text-gray-400 uppercase mb-2">Atau Scan QRIS Semua E-Wallet</p>
                                        <img src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=CitraBoutiquePayment" class="w-24 h-24 mx-auto opacity-80">
                                    </div>

                                    <button type="button" onclick="confirmRealSubmit()" class="w-full mt-4 bg-gray-900 text-white py-4 rounded-2xl font-black text-[10px] tracking-widest uppercase shadow-lg">SAYA SUDAH BAYAR</button>
                                </div>
                            </div>
                        </label>

                        <label class="method-card cursor-pointer block group">
                            <input type="radio" name="metode_pembayaran" value="COD" class="hidden" onclick="toggleDetailBayar(false)">
                            <div class="card-content p-5 border-2 border-white bg-white rounded-[24px] flex items-center justify-between transition-soft shadow-sm">
                                <div class="flex items-center gap-4">
                                    <div class="w-12 h-12 bg-gray-50 rounded-2xl flex items-center justify-center text-[#C17070]">
                                        <i class="fa-solid fa-hand-holding-dollar text-xl"></i>
                                    </div>
                                    <div>
                                        <p class="text-xs font-bold text-gray-800">COD (Bayar di Tempat)</p>
                                        <p class="text-[10px] text-gray-400">Bayar saat paket sampai</p>
                                    </div>
                                </div>
                                <div class="check-icon hidden w-6 h-6 bg-[#C17070] rounded-full items-center justify-center text-white text-[10px]">
                                    <i class="fa-solid fa-check"></i>
                                </div>
                            </div>
                        </label>
                    </div>
                </div>

                <div class="bg-white p-8 rounded-[40px] shadow-2xl shadow-pink-200/20 border border-pink-50">
                    <div class="space-y-4 mb-8">
                        <div class="flex justify-between text-xs">
                            <span class="text-gray-400 font-bold uppercase">Subtotal</span>
                            <span class="text-gray-800 font-bold">Rp <?= number_format($total_belanja, 0, ',', '.') ?></span>
                        </div>
                        <?php $ongkir = ($total_belanja >= 150000) ? 0 : 20000; ?>
                        <div class="flex justify-between text-xs">
                            <span class="text-gray-400 font-bold uppercase">Ongkos Kirim</span>
                            <span class="text-green-500 font-black"><?= ($ongkir == 0) ? 'GRATIS' : 'Rp '.number_format($ongkir, 0, ',', '.') ?></span>
                        </div>
                        <div id="rowVoucher" class="hidden flex justify-between text-xs">
                            <span class="text-gray-400 font-bold uppercase">Diskon Voucher</span>
                            <span class="text-red-500 font-bold" id="displayPotongan">- Rp 0</span>
                        </div>
                        <div class="pt-4 border-t border-dashed border-gray-100 flex justify-between items-end">
                            <div>
                                <p class="text-[10px] font-black text-gray-400 uppercase mb-1">Total Bayar</p>
                                <p class="text-2xl font-black text-gray-900 tracking-tighter" id="displayTotalAkhir">Rp <?= number_format($total_belanja + $ongkir, 0, ',', '.') ?></p>
                            </div>
                        </div>
                    </div>
                    <button type="button" id="btnMainSubmit" onclick="confirmRealSubmit()" class="w-full bg-gray-900 text-white py-5 rounded-[24px] font-black text-xs tracking-widest uppercase flex items-center justify-center gap-3">
                        KONFIRMASI <i class="fa-solid fa-arrow-right"></i>
                    </button>
                </div>
            </form>

        <?php else: ?>
            <div class="text-center py-24">
                <i class="fa-solid fa-cart-ghost text-5xl text-pink-100 mb-4"></i>
                <h2 class="text-xl font-bold">Keranjang Kosong</h2>
                <a href="<?= base_url('index.php/kasus') ?>" class="inline-block mt-4 bg-gray-900 text-white px-8 py-3 rounded-xl font-bold text-xs uppercase">Belanja Sekarang</a>
            </div>
        <?php endif; ?>
    </main>

    <div id="voucherModal" class="hidden fixed inset-0 z-[100] flex items-end justify-center">
        <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" onclick="closeVoucherModal()"></div>
        <div class="bg-white rounded-t-[40px] p-8 w-full max-w-2xl relative z-10 modal-enter max-h-[80vh] overflow-y-auto">
            <div class="w-12 h-1.5 bg-gray-200 rounded-full mx-auto mb-6"></div>
            <h3 class="font-black text-gray-800 text-center mb-8">Pilih Voucher Diskon ✨</h3>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div onclick="pilihVoucher('PROMOSALE5', 5, '%')" class="voucher-card p-5 rounded-3xl cursor-pointer hover:scale-[1.02] transition-soft">
                    <span class="bg-green-100 text-green-600 text-[8px] font-bold px-2 py-1 rounded mb-2 inline-block uppercase">Paling Hemat</span>
                    <h4 class="font-black text-gray-800">Diskon 5%</h4>
                    <p class="text-[9px] text-gray-400 font-bold tracking-widest mt-1">KODE: PROMOSALE5</p>
                </div>

                <div onclick="pilihVoucher('SPECIAL10', 10, '%')" class="voucher-card p-5 rounded-3xl cursor-pointer hover:scale-[1.02] transition-soft">
                    <h4 class="font-black text-gray-800">Diskon 10%</h4>
                    <p class="text-[9px] text-gray-400 font-bold tracking-widest mt-1">KODE: SPECIAL10</p>
                </div>

                <div onclick="pilihVoucher('CITRA20K', 20000, 'Rp')" class="voucher-card p-5 rounded-3xl cursor-pointer hover:scale-[1.02] transition-soft">
                    <h4 class="font-black text-gray-800">Potongan Rp 20rb</h4>
                    <p class="text-[9px] text-gray-400 font-bold tracking-widest mt-1">KODE: CITRA20K</p>
                </div>

                <div onclick="pilihVoucher('PREMIUM50', 50000, 'Rp')" class="voucher-card p-5 rounded-3xl cursor-pointer hover:scale-[1.02] transition-soft">
                    <h4 class="font-black text-gray-800">Potongan Rp 50rb</h4>
                    <p class="text-[9px] text-gray-400 font-bold tracking-widest mt-1">KODE: PREMIUM50</p>
                </div>
            </div>

            <button onclick="closeVoucherModal()" class="w-full mt-8 bg-gray-50 text-gray-400 py-4 rounded-2xl font-bold text-[10px] uppercase tracking-widest">TUTUP</button>
        </div>
    </div>

    <div id="addressModal" class="hidden fixed inset-0 z-[100] flex items-center justify-center p-6">
        <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" onclick="closeAddressModal()"></div>
        <div class="bg-white rounded-[40px] p-8 max-w-sm w-full shadow-2xl relative modal-enter">
            <h3 class="font-black text-gray-800 mb-6 text-center">Update Alamat</h3>
            <div class="space-y-3">
                <input type="text" id="inputNama" placeholder="Nama Lengkap" class="w-full bg-gray-50 border-none rounded-2xl px-5 py-4 text-xs font-bold outline-none focus:ring-2 focus:ring-pink-200 transition-all">
                <input type="text" id="inputTelp" placeholder="Nomor WhatsApp" class="w-full bg-gray-50 border-none rounded-2xl px-5 py-4 text-xs font-bold outline-none focus:ring-2 focus:ring-pink-200 transition-all">
                <textarea id="inputAlamat" placeholder="Alamat Lengkap" rows="3" class="w-full bg-gray-50 border-none rounded-2xl px-5 py-4 text-xs font-bold outline-none focus:ring-2 focus:ring-pink-200 transition-all"></textarea>
            </div>
            <div class="grid grid-cols-2 gap-3 mt-6">
                <button type="button" onclick="closeAddressModal()" class="bg-gray-50 text-gray-400 py-4 rounded-2xl font-bold text-[10px] uppercase">BATAL</button>
                <button type="button" onclick="saveAlamat()" class="bg-[#C17070] text-white py-4 rounded-2xl font-bold text-[10px] uppercase">SIMPAN</button>
            </div>
        </div>
    </div>

    <script>
        const totalAwal = <?= $total_belanja ?? 0 ?>;
        const ongkir = <?= $ongkir ?? 0 ?>;

        function openVoucherModal() { document.getElementById('voucherModal').classList.remove('hidden'); }
        function closeVoucherModal() { document.getElementById('voucherModal').classList.add('hidden'); }
        function openAddressModal() { document.getElementById('addressModal').classList.remove('hidden'); }
        function closeAddressModal() { document.getElementById('addressModal').classList.add('hidden'); }

        function toggleDetailBayar(show) {
            const info = document.getElementById('infoRekening');
            const btnMain = document.getElementById('btnMainSubmit');
            if(show) {
                info.classList.remove('hidden');
                btnMain.classList.add('hidden');
            } else {
                info.classList.add('hidden');
                btnMain.classList.remove('hidden');
            }
        }

        function salin(teks) {
            navigator.clipboard.writeText(teks);
            // SweetAlert Ganti Alert Jadul
            Swal.fire({
                icon: 'success',
                title: 'Tersalin!',
                text: 'Nomor berhasil disalin ke clipboard ✨',
                timer: 1500,
                showConfirmButton: false,
                position: 'center'
            });
        }

        function pilihVoucher(kode, nominal, tipe) {
            let potongan = (tipe === '%') ? totalAwal * (nominal / 100) : nominal;
            document.getElementById('inputKodeVoucher').value = kode;
            document.getElementById('voucherStatusLabel').innerHTML = `<span class="text-[#C17070] font-bold">Voucher ${kode} Terpasang!</span>`;
            document.getElementById('rowVoucher').classList.remove('hidden');
            document.getElementById('displayPotongan').innerText = `- Rp ${potongan.toLocaleString('id-ID')}`;
            document.getElementById('displayTotalAkhir').innerText = `Rp ${(totalAwal + ongkir - potongan).toLocaleString('id-ID')}`;
            
            Swal.fire({
                icon: 'success',
                title: 'Voucher Terpasang!',
                text: `Kamu dapet potongan Rp ${potongan.toLocaleString('id-ID')} ✨`,
                showConfirmButton: false,
                timer: 1500
            });
            
            closeVoucherModal();
        }

        function saveAlamat() {
            const nama = document.getElementById('inputNama').value;
            const telp = document.getElementById('inputTelp').value;
            const alamat = document.getElementById('inputAlamat').value;
            if(nama && telp && alamat) {
                document.getElementById('namaPenerima').innerText = nama;
                document.getElementById('telpPenerima').innerText = telp;
                document.getElementById('detailAlamat').innerText = alamat;
                document.getElementById('detailAlamat').classList.remove('italic', 'text-red-400');
                document.getElementById('hiddenNama').value = nama;
                document.getElementById('hiddenTelp').value = telp;
                document.getElementById('hiddenAlamat').value = alamat;
                closeAddressModal();
            } else { 
                Swal.fire({
                    icon: 'error',
                    title: 'Waduh...',
                    text: 'Lengkapi data dulu ya! ✨',
                    confirmButtonColor: '#C17070'
                });
            }
        }

        function confirmRealSubmit() {
            if(!document.getElementById('hiddenNama').value) {
                // Modal SweetAlert Estetik di Tengah
                Swal.fire({
                    title: 'Alamat Belum Diisi!',
                    text: 'Ups! Isi alamat dulu yuk supaya belanjaanmu bisa meluncur! 🚚✨',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Isi Sekarang',
                    cancelButtonText: 'Nanti Dulu',
                    confirmButtonColor: '#C17070',
                    cancelButtonColor: '#f3f4f6',
                }).then((result) => {
                    if (result.isConfirmed) {
                        openAddressModal();
                        // Auto Focus ke input nama
                        setTimeout(() => {
                            document.getElementById('inputNama').focus();
                        }, 500);
                    }
                });
                return;
            }
            
            // Konfirmasi Akhir sebelum submit
            Swal.fire({
                title: 'Sudah Yakin?',
                text: "Pastikan alamat dan pesanan sudah benar ya!",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#1A1A1A',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, Checkout!',
                cancelButtonText: 'Cek Lagi'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('formCheckout').submit();
                }
            });
        }
        
        window.onload = function() { toggleDetailBayar(true); };
    </script>
</body>
</html>