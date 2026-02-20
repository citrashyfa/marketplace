<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $judul; ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700&family=Playfair+Display:ital,wght@0,700;1,700&display=swap" rel="stylesheet">
    <style>
        input[type="radio"]:checked + div {
            border-color: #C17070;
            background-color: #fff5f5;
            box-shadow: 0 10px 15px -3px rgba(193, 112, 112, 0.1);
        }
        input[type="radio"]:checked + div i { color: #C17070; }
        input[type="radio"]:checked + div span { color: #C17070; }
        
        /* Modal Animation */
        .modal-active { display: flex !important; animation: fadeIn 0.3s ease-out; }
        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
        
        .animate-modal { animation: slideUp 0.4s ease-out; }
        @keyframes slideUp { from { transform: translateY(20px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }

        /* Smooth Button */
        #btnSubmit:active { transform: scale(0.98); }
        .disabled-btn { background-color: #d1d5db !important; cursor: not-allowed; opacity: 0.7; }

        /* Custom SweetAlert Style */
        .swal2-popup {
            border-radius: 30px !important;
            font-family: 'Plus Jakarta Sans', sans-serif !important;
        }
    </style>
</head>
<body class="bg-gray-50 font-['Plus_Jakarta_Sans']">

    <nav class="p-8 bg-white">
        <div class="max-w-3xl mx-auto flex justify-between items-center">
            <a href="<?php echo base_url('index.php/kasus/keranjang'); ?>" class="text-[10px] font-bold uppercase tracking-[0.3em] text-gray-400 hover:text-[#C17070] transition-all flex items-center gap-2">
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="3" d="M15 19l-7-7 7-7"></path></svg>
                Kembali ke Keranjang
            </a>
        </div>
    </nav>

    <main class="max-w-3xl mx-auto px-6 py-12">
        <div class="bg-white rounded-[40px] shadow-sm p-10 border border-gray-100">
            <h1 style="font-family: 'Playfair Display', serif;" class="text-3xl font-bold italic text-gray-900 mb-2">Konfirmasi Pesanan</h1>
            <p class="text-gray-400 text-sm mb-10">Hai <strong class="text-gray-900"><?php echo $this->session->userdata('nama') ?? 'Pelanggan'; ?></strong>, lengkapi data & pilih metode pembayaran.</p>

            <form id="formCheckout" class="space-y-8">
                <div class="grid md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-[10px] font-bold uppercase tracking-widest text-gray-400 mb-2 px-1">Nama Penerima</label>
                        <input type="text" id="nama" name="nama" required 
                            value="<?php echo $this->session->userdata('nama'); ?>" 
                            class="w-full bg-gray-50 border-none rounded-2xl p-4 focus:ring-2 focus:ring-pink-100 transition-all outline-none" placeholder="Nama Anda...">
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold uppercase tracking-widest text-gray-400 mb-2 px-1">Nomor HP/WA</label>
                        <input type="tel" id="whatsapp" name="whatsapp" required 
                            value="<?php echo $this->session->userdata('whatsapp'); ?>" 
                            class="w-full bg-gray-50 border-none rounded-2xl p-4 focus:ring-2 focus:ring-pink-100 transition-all outline-none" placeholder="08...">
                    </div>
                </div>

                <div>
                    <label class="block text-[10px] font-bold uppercase tracking-widest text-gray-400 mb-2 px-1">Alamat Lengkap Pengiriman</label>
                    <textarea id="alamat" name="alamat" required rows="3" 
                        class="w-full bg-gray-50 border-none rounded-2xl p-4 focus:ring-2 focus:ring-pink-100 transition-all outline-none" 
                        placeholder="Contoh: Jl. Kasongan No. 123, Bantul, Yogyakarta..."><?php echo $this->session->userdata('alamat'); ?></textarea>
                </div>

                <div>
                    <label class="block text-[10px] font-bold uppercase tracking-widest text-gray-400 mb-4 px-1">Metode Pembayaran</label>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <label class="cursor-pointer">
                            <input type="radio" name="metode_pembayaran" value="Transfer" class="hidden" checked>
                            <div class="border-2 border-gray-100 rounded-2xl p-4 flex flex-col items-center gap-2 transition-all hover:border-[#C17070]/30 text-center h-full">
                                <i class="fa-solid fa-building-columns text-xl text-gray-300"></i>
                                <span class="text-[10px] font-bold uppercase tracking-wider text-gray-600 leading-tight">Transfer Bank</span>
                            </div>
                        </label>

                        <label class="cursor-pointer">
                            <input type="radio" name="metode_pembayaran" value="QRIS" class="hidden">
                            <div class="border-2 border-gray-100 rounded-2xl p-4 flex flex-col items-center gap-2 transition-all hover:border-[#C17070]/30 text-center h-full">
                                <i class="fa-solid fa-qrcode text-xl text-gray-300"></i>
                                <span class="text-[10px] font-bold uppercase tracking-wider text-gray-600 leading-tight">QRIS / E-Wallet</span>
                            </div>
                        </label>

                        <label class="cursor-pointer">
                            <input type="radio" name="metode_pembayaran" value="COD" class="hidden">
                            <div class="border-2 border-gray-100 rounded-2xl p-4 flex flex-col items-center gap-2 transition-all hover:border-[#C17070]/30 text-center h-full">
                                <i class="fa-solid fa-hand-holding-dollar text-xl text-gray-300"></i>
                                <span class="text-[10px] font-bold uppercase tracking-wider text-gray-600 leading-tight">COD (Bayar Ditempat)</span>
                            </div>
                        </label>
                    </div>
                </div>

                <div class="bg-pink-50 rounded-3xl p-6 my-8">
                    <h3 class="font-bold text-[#C17070] text-sm mb-4 italic">Ringkasan Belanja:</h3>
                    <ul class="space-y-3 mb-4">
                        <?php 
                        $total = 0;
                        $daftar_barang = "";
                        foreach($isi as $item): 
                            $subtotal = $item['harga'] * $item['jumlah'];
                            $total += $subtotal;
                            $daftar_barang .= "• " . $item['nama'] . " x" . $item['jumlah'] . " - Rp " . number_format($subtotal, 0, ',', '.') . "\n";
                        ?>
                        <li class="flex justify-between text-sm">
                            <span class="text-gray-600 font-medium"><?php echo $item['nama']; ?> x<?php echo $item['jumlah']; ?></span>
                            <span class="font-bold text-gray-900">Rp <?php echo number_format($subtotal, 0, ',', '.'); ?></span>
                        </li>
                        <?php endforeach; ?>
                    </ul>

                    <?php 
                    $total_akhir = $total;
                    if($this->session->userdata('diskon_voucher')): 
                        $v = $this->session->userdata('diskon_voucher');
                        $nilai_potongan = $total * ($v['potongan'] / 100);
                        $total_akhir = $total - $nilai_potongan;
                    ?>
                        <div class="border-t border-pink-100 pt-4 flex justify-between text-sm text-green-600 font-bold italic">
                            <span>Voucher: <?php echo $v['kode']; ?></span>
                            <span>- Rp <?php echo number_format($nilai_potongan, 0, ',', '.'); ?></span>
                        </div>
                    <?php endif; ?>

                    <div class="border-t border-pink-100 pt-4 flex justify-between items-center">
                        <span class="font-bold text-gray-900 text-sm">Total Pembayaran</span>
                        <span class="text-xl font-bold text-[#C17070]">Rp <?php echo number_format($total_akhir, 0, ',', '.'); ?></span>
                    </div>
                </div>

                <button type="submit" id="btnSubmit" class="w-full bg-[#C17070] text-white py-5 rounded-[25px] font-bold uppercase tracking-widest text-[11px] shadow-xl shadow-pink-100 hover:bg-[#a65d5d] transition-all flex items-center justify-center gap-3">
                    <span id="btnText">Konfirmasi Pesanan Sekarang</span>
                </button>
            </form>
        </div>
    </main>

    <div id="modalBayar" class="fixed inset-0 bg-black/60 hidden items-center justify-center z-50 p-4">
        <div class="bg-white rounded-[40px] max-w-md w-full overflow-hidden shadow-2xl animate-modal">
            <div class="p-8 text-center border-b border-gray-50">
                <h3 class="text-xl font-bold text-gray-800">Detail Pembayaran</h3>
                <p class="text-xs text-gray-400 mt-1 uppercase tracking-widest font-bold">Citra Boutique Official</p>
            </div>
            
            <div class="p-8 space-y-6">
                <div id="kontenQRIS" class="hidden text-center">
                    <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-4">Silakan Scan Kode QRIS</p>
                    <div class="bg-gray-50 p-4 rounded-3xl inline-block border-2 border-pink-50">
                        <img src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=CitraBoutiquePay" alt="QRIS" class="w-48 h-48 mx-auto">
                    </div>
                </div>

                <div id="kontenBank" class="hidden space-y-4">
                    <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest text-center mb-2">Transfer ke Rekening Berikut</p>
                    
                    <div class="flex items-center justify-between p-4 bg-blue-50 rounded-2xl border border-blue-100">
                        <div class="flex items-center gap-3">
                            <div class="bg-white px-2 py-1 rounded-md font-bold text-blue-700 text-[10px]">BCA</div>
                            <div>
                                <p class="text-sm font-bold text-gray-800" id="rekBCA">8910223344</p>
                                <p class="text-[9px] text-gray-500 uppercase font-bold">A/N CITRA BOUTIQUE</p>
                            </div>
                        </div>
                        <button onclick="salinTeks('8910223344')" class="text-[9px] font-black text-blue-600 bg-white px-3 py-1 rounded-full shadow-sm hover:bg-blue-600 hover:text-white transition-all">SALIN</button>
                    </div>

                    <div class="flex items-center justify-between p-4 bg-gray-50 rounded-2xl border border-gray-200">
                        <div class="flex items-center gap-3">
                            <div class="bg-white px-2 py-1 rounded-md font-bold text-gray-700 text-[10px]">MANDIRI</div>
                            <div>
                                <p class="text-sm font-bold text-gray-800" id="rekMandiri">137000123456</p>
                                <p class="text-[9px] text-gray-500 uppercase font-bold">A/N CITRA BOUTIQUE</p>
                            </div>
                        </div>
                        <button onclick="salinTeks('137000123456')" class="text-[9px] font-black text-gray-600 bg-white px-3 py-1 rounded-full shadow-sm hover:bg-gray-400 hover:text-white transition-all">SALIN</button>
                    </div>
                </div>

                <div class="bg-orange-50 p-4 rounded-2xl flex gap-3 items-start">
                    <span class="text-orange-400">⚠️</span>
                    <p class="text-[10px] text-orange-700 leading-relaxed font-medium">Harap simpan bukti pembayaran. Kamu wajib mengunggahnya di halaman "Pesanan Saya" setelah ini agar pesanan segera diproses.</p>
                </div>
            </div>

            <div class="p-8 bg-gray-50 flex gap-3">
                <button type="button" onclick="tutupModal()" class="flex-1 py-4 text-[11px] font-bold uppercase text-gray-400 hover:text-gray-600 transition-all">Nanti Saja</button>
                <button type="button" id="btnLanjutPesanan" class="flex-[2] bg-[#C17070] text-white py-4 rounded-2xl font-bold uppercase tracking-widest text-[11px] shadow-lg shadow-pink-100 hover:bg-[#a65d5d] transition-all">Lanjutkan Pesanan</button>
            </div>
        </div>
    </div>

    <script>
        const modal = document.getElementById('modalBayar');
        const kontenBank = document.getElementById('kontenBank');
        const kontenQRIS = document.getElementById('kontenQRIS');
        const btnSubmit = document.getElementById('btnSubmit');
        const btnLanjut = document.getElementById('btnLanjutPesanan');

        // Fungsi Salin Teks
        function salinTeks(teks) {
            navigator.clipboard.writeText(teks);
            Swal.fire({
                icon: 'success',
                title: 'Berhasil Disalin!',
                text: 'Nomor rekening ' + teks + ' siap ditempel.',
                showConfirmButton: false,
                timer: 1500,
                toast: true,
                position: 'top-end'
            });
        }

        // Fungsi Tutup Modal
        function tutupModal() {
            modal.classList.remove('modal-active');
            setTimeout(() => { modal.classList.add('hidden'); }, 200);
        }

        // Logic Submit Form
        document.getElementById('formCheckout').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const nama = document.getElementById('nama').value.trim();
            const wa = document.getElementById('whatsapp').value.trim();
            const alamat = document.getElementById('alamat').value.trim();

            if(!nama || !wa || !alamat) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Oops!',
                    text: 'Mohon lengkapi Nama, WhatsApp, dan Alamat ya!',
                    confirmButtonColor: '#C17070'
                });
                return;
            }

            const metodeTerpilih = document.querySelector('input[name="metode_pembayaran"]:checked').value;

            if(metodeTerpilih === 'COD') {
                Swal.fire({
                    title: 'Konfirmasi COD',
                    text: "Pesanan akan diproses dan kamu bayar saat barang sampai. Lanjutkan?",
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#C17070',
                    cancelButtonColor: '#aaa',
                    confirmButtonText: 'Ya, Pesan Sekarang',
                    cancelButtonText: 'Cek Lagi'
                }).then((result) => {
                    if (result.isConfirmed) { prosesSimpan(); }
                });
            } else {
                // Munculkan Modal untuk Transfer/QRIS
                modal.classList.remove('hidden');
                modal.classList.add('modal-active');
                
                if(metodeTerpilih === 'Transfer') {
                    kontenBank.classList.remove('hidden');
                    kontenQRIS.classList.add('hidden');
                } else {
                    kontenQRIS.classList.remove('hidden');
                    kontenBank.classList.add('hidden');
                }
            }
        });

        btnLanjut.addEventListener('click', function() {
            prosesSimpan();
        });

        // Fungsi AJAX Kirim ke Backend
        function prosesSimpan() {
            const btnText = document.getElementById('btnText');
            const metodeTerpilih = document.querySelector('input[name="metode_pembayaran"]:checked').value;

            // Efek Loading
            btnSubmit.disabled = true;
            btnSubmit.classList.add('disabled-btn');
            btnLanjut.disabled = true;
            btnLanjut.innerText = "Memproses...";
            btnText.innerText = "Sedang Memproses...";

            const params = new URLSearchParams();
            params.append('nama_pembeli', document.getElementById('nama').value);
            params.append('telp_penerima', document.getElementById('whatsapp').value);
            params.append('alamat_lengkap', document.getElementById('alamat').value);
            params.append('barang_teks', <?php echo json_encode($daftar_barang); ?>);
            params.append('total_akhir', "<?php echo $total_akhir; ?>");
            params.append('metode_pembayaran', metodeTerpilih); 

            fetch('<?php echo base_url("index.php/kasus/simpan_pesanan"); ?>', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: params
            })
            .then(response => response.json())
            .then(res => {
                if(res.status === 'success') {
                    Swal.fire({
                        icon: 'success',
                        title: 'Pesanan Berhasil!',
                        text: 'Terima kasih sudah berbelanja.',
                        showConfirmButton: false,
                        timer: 2000
                    }).then(() => {
                        window.location.href = "<?php echo base_url('index.php/kasus/pesanan_saya'); ?>";
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal',
                        text: (res.message || 'Coba lagi nanti.'),
                        confirmButtonColor: '#C17070'
                    });
                    resetButton();
                }
            })
            .catch(error => {
                console.error('Error:', error);
                Swal.fire({ icon: 'error', title: 'Error Server', text: 'Koneksi terputus.' });
                resetButton();
            });
        }

        function resetButton() {
            btnSubmit.disabled = false;
            btnSubmit.classList.remove('disabled-btn');
            btnLanjut.disabled = false;
            btnLanjut.innerText = "Lanjutkan Pesanan";
            document.getElementById('btnText').innerText = "Konfirmasi Pesanan Sekarang";
        }
    </script>
</body>
</html>