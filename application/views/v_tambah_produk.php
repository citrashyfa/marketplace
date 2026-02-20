<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Produk Baru | Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #FDFCFB; }</style>
</head>
<body class="p-6 md:p-12">

    <div class="max-w-2xl mx-auto">
        <header class="flex items-center gap-4 mb-10">
            <a href="<?= base_url('index.php/kasus/admin_produk'); ?>" class="w-10 h-10 bg-white border border-gray-100 rounded-full flex items-center justify-center shadow-sm text-gray-400 hover:text-pink-500 transition-all">
                <i class="fa-solid fa-arrow-left"></i>
            </a>
            <h2 class="text-2xl font-black text-gray-800 tracking-tight">Tambah Produk Baru</h2>
        </header>

        <form action="<?= base_url('index.php/kasus/tambah_produk'); ?>" method="POST" enctype="multipart/form-data" class="space-y-6">
            
            <div class="bg-white p-8 rounded-[40px] border border-dashed border-pink-200 text-center transition-all hover:bg-pink-50/30">
                <input type="file" name="foto_upload" id="foto" class="hidden" required onchange="previewImage(this)">
                <label for="foto" class="cursor-pointer block">
                    <div id="preview-container" class="hidden mb-4">
                        <img id="img-preview" class="w-32 h-32 object-cover mx-auto rounded-2xl shadow-lg border-4 border-white">
                    </div>
                    <div id="upload-icon" class="text-4xl mb-2">📸</div>
                    <p class="text-xs font-bold text-[#C17070] uppercase tracking-widest">Pilih Foto Produk</p>
                </label>
            </div>

            <div class="bg-white p-8 rounded-[40px] border border-gray-100 shadow-sm space-y-5">
                <div>
                    <label class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] ml-2">Nama Koleksi</label>
                    <input type="text" name="judul_kasus" placeholder="Contoh: Blouse Silk Premium" class="w-full mt-2 px-6 py-4 bg-gray-50 border-none rounded-2xl text-sm font-bold focus:ring-2 focus:ring-pink-100 outline-none" required>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] ml-2">Harga (Rp)</label>
                        <input type="number" name="harga" placeholder="0" class="w-full mt-2 px-6 py-4 bg-gray-50 border-none rounded-2xl text-sm font-bold outline-none" required>
                    </div>
                    <div>
                        <label class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] ml-2">Diskon (%)</label>
                        <input type="number" name="diskon" value="0" class="w-full mt-2 px-6 py-4 bg-gray-50 border-none rounded-2xl text-sm font-bold outline-none">
                    </div>
                </div>

                <div>
                    <label class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] ml-2">Pilihan Ukuran</label>
                    <input type="text" name="ukuran" placeholder="Contoh: S, M, L atau 37, 38, 39" class="w-full mt-2 px-6 py-4 bg-gray-50 border-none rounded-2xl text-sm font-bold outline-none">
                    <p class="text-[9px] text-gray-400 mt-2 ml-2 italic">*Pisahkan dengan koma</p>
                </div>

                <div>
                    <label class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] ml-2">Deskripsi Produk</label>
                    <textarea name="deskripsi" rows="4" placeholder="Ceritakan detail produk..." class="w-full mt-2 px-6 py-4 bg-gray-50 border-none rounded-2xl text-sm font-bold outline-none resize-none" required></textarea>
                </div>
            </div>

            <button type="submit" class="w-full py-5 bg-gray-900 text-white rounded-[25px] text-xs font-black uppercase tracking-[0.3em] shadow-2xl active:scale-[0.98] transition-all hover:bg-pink-600">
                Simpan & Publikasikan ✨
            </button>
        </form>
    </div>

    <script>
        function previewImage(input) {
            const preview = document.getElementById('img-preview');
            const container = document.getElementById('preview-container');
            const icon = document.getElementById('upload-icon');
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    container.classList.remove('hidden');
                    icon.classList.add('hidden');
                }
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
</body>
</html>