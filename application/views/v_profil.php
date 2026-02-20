<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya | Citra Boutique</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <style>
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background: linear-gradient(135deg, #FFF5F5 0%, #F0E4E4 100%);
        }
        .profile-card {
            animation: slideUp 0.6s cubic-bezier(0.16, 1, 0.3, 1);
        }
        @keyframes slideUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .btn-hover { transition: all 0.3s ease; }
        .btn-hover:hover { transform: translateY(-3px); box-shadow: 0 10px 20px -10px rgba(0,0,0,0.2); }
        
        /* Custom SweetAlert Style */
        .swal2-popup { border-radius: 32px !important; font-family: 'Plus Jakarta Sans', sans-serif !important; }
        .swal2-confirm { border-radius: 12px !important; font-weight: 800 !important; text-transform: uppercase !important; font-size: 11px !important; }
        .swal2-cancel { border-radius: 12px !important; font-weight: 800 !important; text-transform: uppercase !important; font-size: 11px !important; }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-6">

    <div class="max-w-md w-full bg-white rounded-[40px] shadow-[0_20px_50px_rgba(0,0,0,0.05)] p-10 text-center relative overflow-hidden profile-card border border-white/50">
        
        <div class="absolute top-0 left-0 w-full h-32 bg-gradient-to-b from-pink-50 to-transparent -z-0"></div>

        <div class="relative z-10">
            <div class="relative inline-block mb-6">
                <div class="w-28 h-28 bg-[#C17070] rounded-full mx-auto flex items-center justify-center text-5xl shadow-2xl text-white ring-4 ring-white">
                    <i class="fa-solid fa-user-tie"></i>
                </div>
                <div class="absolute bottom-1 right-1 w-8 h-8 bg-green-500 border-4 border-white rounded-full"></div>
            </div>

            <h2 class="text-2xl font-black text-gray-800 mb-1 tracking-tight">
                <?= isset($nama) ? $nama : 'User'; ?>
            </h2>

            <div class="inline-block px-4 py-1.5 bg-pink-50 rounded-full mb-8">
                <p class="text-[10px] font-black text-[#C17070] uppercase tracking-[0.2em]">
                    <i class="fa-solid fa-crown mr-1"></i> <?= isset($role) ? $role : 'Customer'; ?>
                </p>
            </div>
            
            <div class="space-y-4">
                <a href="<?= base_url('index.php/kasus/pesanan_saya') ?>" class="group flex items-center justify-between w-full py-4 px-6 bg-gray-900 text-white rounded-2xl font-black text-[11px] uppercase tracking-widest transition-all btn-hover">
                    <span class="flex items-center">
                        <i class="fa-solid fa-box-archive mr-3 text-lg text-pink-300"></i>
                        Lihat Pesanan Saya
                    </span>
                    <i class="fa-solid fa-chevron-right text-[10px] group-hover:translate-x-1 transition-transform"></i>
                </a>

                <a href="<?= base_url('index.php/kasus') ?>" class="group flex items-center justify-between w-full py-4 px-6 bg-gray-100 text-gray-500 rounded-2xl font-black text-[11px] uppercase tracking-widest hover:bg-gray-200 transition-all btn-hover">
                    <span class="flex items-center">
                        <i class="fa-solid fa-house-chimney mr-3 text-lg"></i>
                        Kembali ke Toko
                    </span>
                </a>
                
                <div class="pt-4 border-t border-gray-100 mt-6">
                    <button onclick="confirmLogout('<?= base_url('index.php/kasus/logout') ?>')" 
                       class="flex items-center justify-center w-full py-4 bg-red-50 text-red-500 rounded-2xl font-black text-[11px] uppercase tracking-widest hover:bg-red-100 transition-all">
                        <i class="fa-solid fa-power-off mr-2"></i> Keluar / Logout
                    </button>
                </div>
            </div>

            <p class="mt-8 text-[10px] font-bold text-gray-300 uppercase tracking-widest">
                Citra Boutique &copy; 2026
            </p>
        </div>
    </div>

    <nav class="fixed bottom-6 left-1/2 -translate-x-1/2 w-[92%] md:w-[420px] bg-gray-900/90 backdrop-blur-xl rounded-[35px] px-8 py-5 flex justify-between items-center z-[100] shadow-2xl border border-white/10">
        <a href="<?= base_url('index.php/kasus') ?>" class="text-gray-400 hover:text-[#C17070] transition-all"><i class="fa-solid fa-house text-xl"></i></a>
        <a href="<?= base_url('index.php/kasus/keranjang') ?>" class="text-gray-400 hover:text-[#C17070] transition-all"><i class="fa-solid fa-bag-shopping text-xl"></i></a>
        <a href="<?= base_url('index.php/kasus/pesanan_saya') ?>" class="text-gray-400 hover:text-[#C17070] transition-all"><i class="fa-solid fa-receipt text-xl"></i></a>
        <a href="<?= base_url('index.php/kasus/profil') ?>" class="text-[#C17070] scale-110"><i class="fa-solid fa-user text-xl"></i></a>
    </nav>

    <script>
        // Fungsi Konfirmasi Logout pakai SweetAlert2
        function confirmLogout(url) {
            Swal.fire({
                title: 'Mau keluar, Kak?',
                text: "Pastikan keranjangmu sudah di-checkout ya! ✨",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#C17070',
                cancelButtonColor: '#aaa',
                confirmButtonText: 'Ya, Logout',
                cancelButtonText: 'Batal',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    // Beri efek loading sebentar biar keren
                    Swal.fire({
                        title: 'Sampai Jumpa!',
                        text: 'Sedang mengeluarkan akun...',
                        timer: 1500,
                        showConfirmButton: false,
                        didOpen: () => {
                            Swal.showLoading()
                        }
                    });
                    setTimeout(() => {
                        window.location.href = url;
                    }, 1500);
                }
            })
        }
    </script>

</body>
</html>