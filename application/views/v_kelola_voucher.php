<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Voucher | Citra Boutique</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-50 min-h-screen p-4 md:p-8">

    <div class="max-w-4xl mx-auto">
        <div class="mb-10">
            <a href="<?= base_url('index.php/kasus/admin_dashboard') ?>" class="text-xs font-bold text-[#C17070] uppercase tracking-widest hover:underline">
                <i class="fa-solid fa-arrow-left mr-1"></i> Dashboard
            </a>
            <h1 class="text-4xl font-black text-gray-800 mt-2">Voucher Promo 🎟️</h1>
            <p class="text-gray-400 mt-2 text-sm">Atur kode diskon untuk menarik hati pelanggan.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <?php foreach($vouchers as $v): ?>
            <div class="bg-white border-2 border-dashed border-gray-200 p-6 rounded-[30px] relative overflow-hidden group hover:border-[#C17070] transition-all">
                <div class="absolute -right-4 -top-4 w-16 h-16 bg-[#C17070]/10 rounded-full group-hover:scale-150 transition-transform"></div>
                
                <div class="flex justify-between items-start relative z-10">
                    <div>
                        <span class="bg-black text-white text-[10px] font-black px-3 py-1 rounded-full uppercase italic">Active</span>
                        <h3 class="text-2xl font-black text-gray-800 mt-3 tracking-tighter"><?= $v['kode'] ?></h3>
                        <p class="text-sm text-gray-400 font-medium"><?= $v['ket'] ?></p>
                    </div>
                    <div class="text-right">
                        <p class="text-3xl font-black text-[#C17070]"><?= $v['potongan'] ?>%</p>
                        <p class="text-[10px] font-bold text-gray-300 uppercase">Off</p>
                    </div>
                </div>

                <div class="mt-6 flex gap-2">
                    <button class="flex-1 py-3 bg-gray-50 text-gray-500 rounded-xl font-bold text-xs hover:bg-gray-100 transition-all">
                        NONAKTIFKAN
                    </button>
                    <button class="px-4 py-3 bg-red-50 text-red-400 rounded-xl hover:bg-red-500 hover:text-white transition-all">
                        <i class="fa-solid fa-trash"></i>
                    </button>
                </div>
            </div>
            <?php endforeach; ?>

            <button class="border-2 border-dashed border-gray-200 p-6 rounded-[30px] flex flex-col items-center justify-center text-gray-300 hover:text-[#C17070] hover:border-[#C17070] transition-all min-h-[180px]">
                <i class="fa-solid fa-circle-plus text-3xl mb-2"></i>
                <span class="font-bold uppercase text-xs tracking-widest">Tambah Kode Baru</span>
            </button>
        </div>
    </div>

</body>
</html>