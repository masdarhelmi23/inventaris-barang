<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <title>Tambah Inventaris | Core Inventory</title>

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background:
                linear-gradient(rgba(0,0,0,0.65), rgba(0,0,0,0.65)),
                url('{{ asset("bg.jpg") }}') no-repeat center center fixed;
            background-size: cover;
        }

        .glass{
            background:rgba(30,41,59,.7);
            backdrop-filter:blur(16px);
            border:1px solid rgba(255,255,255,.1);
        }

        .input-focus:focus{
            border-color:#3b82f6;
            box-shadow:0 0 15px rgba(59,130,246,.1);
        }
    </style>
</head>

<body class="text-gray-200 antialiased flex items-center justify-center min-h-screen p-4">

<div class="glass p-10 rounded-[35px] shadow-2xl w-full max-w-lg relative overflow-hidden">

    <div class="absolute -top-24 -left-24 w-48 h-48 bg-blue-500/10 rounded-full blur-3xl"></div>
    <div class="absolute -bottom-24 -right-24 w-48 h-48 bg-emerald-500/10 rounded-full blur-3xl"></div>

    <div class="relative">

        <div class="flex items-center gap-4 mb-8">
            <div class="w-12 h-12 bg-blue-500/20 rounded-2xl flex items-center justify-center text-blue-500 border border-blue-500/30">
                <i class="fas fa-plus-circle text-xl"></i>
            </div>

            <div>
                <h2 class="text-2xl font-800 text-white leading-tight">Tambah Barang</h2>
                <p class="text-gray-400 text-xs font-semibold tracking-wider uppercase">
                    Registrasi aset gudang baru
                </p>
            </div>
        </div>

        <!-- TAMBAH enctype -->
        <form action="{{ route('produk.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <!-- Nama Barang -->
            <div class="space-y-2">
                <label class="block text-sm font-bold text-gray-300 ml-1">Nama Barang</label>

                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-gray-500">
                        <i class="fas fa-box"></i>
                    </span>

                    <input type="text" name="nama_barang"
                        class="w-full pl-11 pr-4 py-3.5 rounded-2xl bg-gray-800/50 border border-gray-700 text-white outline-none transition-all input-focus font-semibold placeholder:text-gray-600"
                        placeholder="Contoh: Kertas A4" required>
                </div>
            </div>

            <!-- Stok & Harga -->
            <div class="grid grid-cols-2 gap-5">

                <div class="space-y-2">
                    <label class="block text-sm font-bold text-gray-300 ml-1">Stok Awal</label>

                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-gray-500">
                            <i class="fas fa-layer-group"></i>
                        </span>

                        <input type="number" name="stok"
                            class="w-full pl-11 pr-4 py-3.5 rounded-2xl bg-gray-800/50 border border-gray-700 text-white outline-none transition-all input-focus font-semibold"
                            placeholder="0" required>
                    </div>
                </div>

                <div class="space-y-2">
                    <label class="block text-sm font-bold text-gray-300 ml-1">Harga Beli</label>

                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-gray-500 font-bold text-xs italic">
                            Rp
                        </span>

                        <input type="number" name="harga"
                            class="w-full pl-11 pr-4 py-3.5 rounded-2xl bg-gray-800/50 border border-gray-700 text-white outline-none transition-all input-focus font-semibold"
                            placeholder="0" required>
                    </div>
                </div>

            </div>

            <!-- Upload Gambar -->
            <div class="space-y-2">
                <label class="block text-sm font-bold text-gray-300 ml-1">Upload Gambar</label>

                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-gray-500">
                        <i class="fas fa-image"></i>
                    </span>

                    <input type="file" name="gambar" accept="image/*"
                        class="w-full pl-11 pr-4 py-3 rounded-2xl bg-gray-800/50 border border-gray-700 text-gray-300 outline-none transition-all input-focus file:bg-blue-600 file:border-0 file:text-white file:px-4 file:py-2 file:rounded-xl file:mr-3">
                </div>

                <p class="text-xs text-gray-500 ml-1">Format: JPG, PNG, JPEG</p>
            </div>

            <!-- Tombol -->
            <div class="flex flex-col sm:flex-row gap-4 pt-6">

                <button type="submit"
                    class="flex-1 bg-blue-600 hover:bg-blue-500 text-white py-4 rounded-2xl font-800 text-sm tracking-widest uppercase transition-all shadow-lg shadow-blue-600/20 active:scale-95">
                    Simpan Data
                </button>

                <a href="{{ route('dashboard') }}"
                    class="flex-1 bg-gray-700/50 hover:bg-gray-700 text-center py-4 rounded-2xl font-800 text-sm tracking-widest uppercase text-gray-300 transition-all border border-gray-600 active:scale-95">
                    Batal
                </a>

            </div>

        </form>

    </div>
</div>

</body>
</html>