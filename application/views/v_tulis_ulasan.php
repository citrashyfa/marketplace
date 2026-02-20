<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kasih Ulasan | Citra Boutique</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;700;800&display=swap" rel="stylesheet">
    <style>body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #FFFBFA; }</style>
</head>
<body class="flex items-center justify-center min-h-screen p-6">

    <div class="w-full max-w-md bg-white rounded-[50px] p-10 shadow-2xl shadow-pink-100 border border-pink-50 text-center">
        <div class="w-20 h-20 bg-pink-50 rounded-full flex items-center justify-center mx-auto mb-6 text-3xl">⭐</div>
        <h2 class="text-2xl font-black text-gray-800 tracking-tighter mb-2">Gimana Barangnya?</h2>
        <p class="text-xs text-gray-400 mb-8 font-medium">Ulasanmu sangat berharga bagi kami dan calon pembeli lainnya ✨</p>

        <form action="<?= base_url('index.php/kasus/tambah_ulasan'); ?>" method="POST" class="space-y-6">
            <input type="hidden" name="id_produk" value="<?= $id_produk; ?>">
            
            <div class="flex justify-center gap-2">
                <select name="bintang" class="bg-pink-50 border-none rounded-2xl px-6 py-4 text-pink-500 font-black outline-none appearance-none cursor-pointer">
                    <option value="5">⭐⭐⭐⭐⭐ (Sempurna)</option>
                    <option value="4">⭐⭐⭐⭐ (Bagus)</option>
                    <option value="3">⭐⭐⭐ (Cukup)</option>
                    <option value="2">⭐⭐ (Kurang)</option>
                    <option value="1">⭐ (Buruk)</option>
                </select>
            </div>

            <textarea name="komentar" placeholder="Tulis pengalamanmu pakai produk ini..." 
                class="w-full h-32 p-6 rounded-[30px] bg-gray-50 border-none text-sm focus:ring-2 focus:ring-pink-200 outline-none transition-all" required></textarea>

            <button type="submit" 
                class="w-full bg-gray-900 text-white py-5 rounded-3xl text-[10px] font-black uppercase tracking-[0.2em] shadow-xl hover:bg-[#C17070] transition-all transform hover:-translate-y-1">
                Kirim Ulasan Cantik
            </button>
            
            <a href="<?= base_url('index.php/kasus/pesanan_saya'); ?>" class="block text-[10px] font-bold text-gray-300 uppercase tracking-widest mt-4">Nanti Saja</a>
        </form>
    </div>

</body>
</html>