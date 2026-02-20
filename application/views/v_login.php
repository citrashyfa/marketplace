<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin | Citra Boutique</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700&family=Playfair+Display:ital,wght@0,700;1,700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .bg-pattern {
            background-color: #ffffff;
            background-image: radial-gradient(#fce7f3 1.1px, transparent 1.1px), radial-gradient(#fce7f3 1.1px, #ffffff 1.1px);
            background-size: 44px 44px;
            background-position: 0 0, 22px 22px;
        }
    </style>
</head>
<body class="bg-pattern min-h-screen flex items-center justify-center p-6">

    <div class="max-w-4xl w-full flex bg-white rounded-[50px] shadow-2xl shadow-pink-200/50 overflow-hidden border border-white">
        
        <div class="hidden lg:flex lg:w-1/2 bg-[#C17070] relative items-center justify-center p-12 overflow-hidden">
            <div class="absolute inset-0 opacity-20 bg-[url('https://images.unsplash.com/photo-1558769132-cb1aea458c5e?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80')] bg-cover bg-center"></div>
            <div class="relative z-10 text-center">
                <h1 style="font-family: 'Playfair Display', serif;" class="text-white text-5xl font-bold mb-4 italic tracking-widest">Citra</h1>
                <div class="h-1 w-20 bg-white mx-auto mb-6 rounded-full"></div>
                <p class="text-pink-100 text-xs uppercase tracking-[0.5em] font-medium leading-relaxed">The Art of Premium Fashion</p>
            </div>
            <div class="absolute -bottom-20 -left-20 w-64 h-64 bg-pink-400/20 rounded-full blur-3xl"></div>
        </div>

        <div class="w-full lg:w-1/2 p-12 md:p-16 lg:p-20 flex flex-col justify-center bg-white/50 backdrop-blur-sm">
            <div class="mb-10 text-center lg:text-left">
                <h2 class="text-3xl font-bold text-gray-800 tracking-tight">Selamat Datang</h2>
                <p class="text-gray-400 mt-2 text-sm">Silakan masuk ke panel kendali admin.</p>
            </div>

            <?php if($this->session->flashdata('error')): ?>
                <div class="bg-rose-50 text-rose-500 p-4 rounded-2xl text-[11px] font-bold mb-6 border border-rose-100 animate-bounce text-center">
                    ⚠️ <?php echo $this->session->flashdata('error'); ?>
                </div>
            <?php endif; ?>

            <form action="<?php echo base_url('index.php/kasus/proses_login'); ?>" method="POST" class="space-y-6">
                <div class="space-y-2">
                    <label class="text-[10px] font-bold text-[#C17070] uppercase tracking-widest ml-5">Username</label>
                    <div class="relative">
                        <input type="text" name="username" required 
                               class="w-full px-8 py-5 bg-gray-50 border-none rounded-[25px] focus:ring-2 focus:ring-pink-200 text-sm transition-all outline-none" 
                               placeholder="Masukkan username">
                    </div>
                </div>

                <div class="space-y-2">
                    <label class="text-[10px] font-bold text-[#C17070] uppercase tracking-widest ml-5">Password</label>
                    <div class="relative">
                        <input type="password" name="password" required 
                               class="w-full px-8 py-5 bg-gray-50 border-none rounded-[25px] focus:ring-2 focus:ring-pink-200 text-sm transition-all outline-none" 
                               placeholder="••••••••">
                    </div>
                </div>

                <div class="pt-4">
                    <button type="submit" 
                            class="w-full bg-[#C17070] text-white py-5 rounded-[25px] font-bold uppercase tracking-[0.3em] text-[11px] shadow-xl shadow-pink-200 hover:bg-[#A65D5D] transition-all transform hover:-translate-y-1 active:scale-95">
                        Masuk Sekarang
                    </button>
                </div>
            </form>

            <footer class="mt-12 text-center text-gray-400 text-[10px] uppercase tracking-widest font-semibold">
                &copy; 2026 Citra Boutique Premium System
            </footer>
        </div>
    </div>

</body>
</html>