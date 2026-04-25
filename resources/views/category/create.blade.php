<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <title>Tambah Kategori | Core Inventory</title>
    <style>
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background: #0f172a; 
        }
        .glass { 
            background: rgba(30, 41, 59, 0.7); 
            backdrop-filter: blur(16px); 
            border: 1px solid rgba(255, 255, 255, 0.1); 
        }
        .input-focus:focus { 
            border-color: #a855f7; 
            box-shadow: 0 0 15px rgba(168, 85, 247, 0.15); 
        }
    </style>
</head>
<body class="text-gray-200 antialiased flex items-center justify-center min-h-screen p-4">
    
    <div class="glass p-10 rounded-[35px] shadow-2xl w-full max-w-md relative overflow-hidden">
        <div class="absolute -top-24 -right-24 w-48 h-48 bg-purple-500/10 rounded-full blur-3xl"></div>
        <div class="absolute -bottom-24 -left-24 w-48 h-48 bg-blue-500/10 rounded-full blur-3xl"></div>

        <div class="relative">
            <div class="flex items-center gap-4 mb-10">
                <div class="w-12 h-12 bg-purple-500/20 rounded-2xl flex items-center justify-center text-purple-400 border border-purple-500/30">
                    <i class="fas fa-tags text-xl"></i>
                </div>
                <div>
                    <h2 class="text-2xl font-800 text-white leading-tight">Master Kategori</h2>
                    <p class="text-gray-400 text-[10px] font-bold tracking-widest uppercase">Klasifikasi Produk Baru</p>
                </div>
            </div>

            <form action="{{ route('category.store') }}" method="POST" class="space-y-8">
                @csrf

                <div class="space-y-3">
                    <label class="block text-sm font-bold text-gray-300 ml-1">Nama Kategori</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-gray-500">
                            <i class="fas fa-folder-plus"></i>
                        </span>
                        <input type="text" name="nama_kategori" 
                               class="w-full pl-11 pr-4 py-4 rounded-2xl bg-gray-800/50 border border-gray-700 text-white outline-none transition-all input-focus font-semibold placeholder:text-gray-600" 
                               placeholder="Contoh: Elektronik, Sparepart..." required>
                    </div>
                    <p class="text-[10px] text-gray-500 ml-1 italic font-medium">* Nama kategori akan otomatis dikonversi menjadi slug sistem.</p>
                </div>

                <div class="flex flex-col gap-3 pt-4">
                    <button type="submit" class="w-full bg-purple-600 hover:bg-purple-500 text-white py-4 rounded-2xl font-800 text-sm tracking-widest uppercase transition-all shadow-xl shadow-purple-600/20 active:scale-95">
                        Daftarkan Kategori
                    </button>
                    <a href="{{ route('dashboard') }}" class="w-full bg-gray-700/30 hover:bg-gray-700 text-center py-4 rounded-2xl font-800 text-sm tracking-widest uppercase text-gray-400 transition-all border border-gray-700 active:scale-95">
                        Kembali Ke Dashboard
                    </a>
                </div>
            </form>
        </div>
    </div>

</body>
</html>