<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Citra Boutique</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&family=Playfair+Display:ital,wght@1,900&display=swap" rel="stylesheet">
    <style>
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background: url('https://images.unsplash.com/photo-1441984969133-3e24d1730660?q=80&w=2070') no-repeat center center fixed;
            background-size: cover;
        }
        .font-luxury { font-family: 'Playfair Display', serif; }
        .glass-box { 
            background: rgba(255, 255, 255, 0.75); 
            backdrop-filter: blur(20px); 
            border: 1px solid rgba(255, 255, 255, 0.3);
        }
        .input-pro {
            background: rgba(255, 255, 255, 0.5);
            border: 1px solid #FFF0F0;
            transition: all 0.3s ease;
        }
        .input-pro:focus {
            border-color: #C17070;
            background: white;
            box-shadow: 0 0 15px rgba(193, 112, 112, 0.1);
        }
    </style>
</head>
<body class="h-screen flex items-center justify-center px-6">

    <a href="<?= base_url('index.php/kasus'); ?>" class="fixed top-8 left-8 w-12 h-12 glass-box rounded-full flex items-center justify-center text-gray-800 shadow-lg hover:bg-[#C17070] hover:text-white transition-all z-50">
        <i class="fa-solid fa-arrow-left"></i>
    </a>

    <div class="glass-box w-full max-w-md p-10 rounded-[50px] shadow-2xl">
        <div class="text-center mb-10">
            <h1 class="font-luxury text-4xl italic font-black text-[#C17070] tracking-tighter mb-2">Citra.</h1>
            <p class="text-[10px] font-black uppercase tracking-[0.4em] text-gray-400">Premium Fashion Experience</p>
        </div>

        <?php if($this->session->flashdata('error')): ?>
            <div class="mb-6 bg-red-50 text-red-600 text-[10px] font-bold p-4 rounded-2xl text-center border border-red-100 animate-bounce">
                <i class="fa-solid fa-circle-exclamation mr-2"></i> <?= $this->session->flashdata('error'); ?>
            </div>
        <?php endif; ?>

        <?php if($this->session->flashdata('success')): ?>
            <div class="mb-6 bg-green-50 text-green-600 text-[10px] font-bold p-4 rounded-2xl text-center border border-green-100">
                <i class="fa-solid fa-circle-check mr-2"></i> <?= $this->session->flashdata('success'); ?>
            </div>
        <?php endif; ?>

        <form action="<?= base_url('index.php/kasus/proses_login_customer'); ?>" method="POST" class="space-y-6">
            <div>
                <label class="text-[10px] font-black uppercase tracking-widest text-gray-400 ml-4 mb-2 block">Username</label>
                <input type="text" name="username" required 
                    class="input-pro w-full px-6 py-4 rounded-3xl text-sm outline-none font-semibold text-gray-700" 
                    placeholder="Masukkan username...">
            </div>

            <div>
                <label class="text-[10px] font-black uppercase tracking-widest text-gray-400 ml-4 mb-2 block">Password</label>
                <div class="relative">
                    <input type="password" name="password" id="loginPassword" required 
                        class="input-pro w-full px-6 py-4 rounded-3xl text-sm outline-none font-semibold text-gray-700 pr-14" 
                        placeholder="••••••••">
                    <button type="button" id="toggleLoginPassword" class="absolute right-6 top-1/2 -translate-y-1/2 text-gray-400 hover:text-[#C17070] transition-colors">
                        <i class="fa-solid fa-eye-slash" id="eyeIcon"></i>
                    </button>
                </div>
            </div>

            <div class="pt-4">
                <button type="submit" 
                    class="w-full bg-gray-900 text-white py-5 rounded-3xl text-[10px] font-black uppercase tracking-[0.2em] shadow-xl hover:bg-[#C17070] transition-all transform hover:-translate-y-1 active:scale-95">
                    Sign In <i class="fa-solid fa-arrow-right-to-bracket ml-2"></i>
                </button>
            </div>
        </form>

        <div class="mt-10 text-center">
            <p class="text-[10px] text-gray-400 font-bold uppercase tracking-widest">
                Belum punya akun? 
                <a href="<?= base_url('index.php/kasus/daftar'); ?>" class="text-[#C17070] hover:underline font-black">Daftar Sekarang</a>
            </p>
        </div>
    </div>

    <div class="fixed bottom-6 left-1/2 -translate-x-1/2 bg-black/80 backdrop-blur-md px-6 py-3 rounded-full hidden md:block border border-white/10">
        <p class="text-[9px] text-white/60 font-medium">
            <span class="text-pink-400 font-black tracking-widest uppercase mr-2">Tips Admin:</span> 
            Gunakan username <span class="text-white">admin citra</span> dan password <span class="text-white">12345</span>
        </p>
    </div>

    <script>
        const passwordInput = document.getElementById('loginPassword');
        const toggleButton = document.getElementById('toggleLoginPassword');
        const eyeIcon = document.getElementById('eyeIcon');

        toggleButton.addEventListener('click', function() {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            
            // Ganti icon
            eyeIcon.classList.toggle('fa-eye');
            eyeIcon.classList.toggle('fa-eye-slash');
        });
    </script>

</body>
</html>