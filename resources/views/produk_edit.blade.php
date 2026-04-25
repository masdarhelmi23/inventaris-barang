<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <title>Update Data | Core Inventory</title>

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background:
                linear-gradient(rgba(0,0,0,0.65), rgba(0,0,0,0.65)),
                url('{{ asset("bg.jpg") }}') no-repeat center center fixed;
            background-size: cover;
        }

        .glass {
            background: rgba(30, 41, 59, 0.7);
            backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .input-focus:focus {
            border-color: #fcd34d;
            box-shadow: 0 0 15px rgba(252, 211, 77, 0.1);
        }
    </style>
</head>

<body class="text-gray-200 antialiased flex items-center justify-center min-h-screen p-4">

<div class="glass p-10 rounded-[35px] shadow-2xl w-full max-w-lg relative overflow-hidden">

    <div class="absolute -top-24 -right-24 w-48 h-48 bg-yellow-500/10 rounded-full blur-3xl"></div>
    <div class="absolute -bottom-24 -left-24 w-48 h-48 bg-blue-500/10 rounded-full blur-3xl"></div>

    <div class="relative">

        <!-- Header -->
        <div class="flex items-center gap-3 mb-8">
            <div class="w-12 h-12 bg-yellow-500/20 rounded-2xl flex items-center justify-center text-yellow-500 border border-yellow-500/30">
                <i class="fas fa-edit text-xl"></i>
            </div>

            <div>
                <h2 class="text-2xl font-800 text-white leading-tight">Update Produk</h2>
                <p class="text-gray-400 text-xs font-semibold tracking-wider uppercase">
                    Sesuaikan informasi stok gudang
                </p>
            </div>
        </div>

        <!-- Form -->
        <form action="{{ route('produk.update', $product->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- Nama Barang -->
            <div class="space-y-2">
                <label class="block text-sm font-bold text-gray-300 ml-1">Nama Barang</label>

                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-gray-500">
                        <i class="fas fa-tag"></i>
                    </span>

                    <input type="text"
                           name="nama_barang"
                           value="{{ $product->nama_barang }}"
                           class="w-full pl-11 pr-4 py-3.5 rounded-2xl bg-gray-800/50 border border-gray-700 text-white outline-none transition-all input-focus font-semibold"
                           placeholder="Masukkan nama barang..."
                           required>
                </div>
            </div>

            <!-- Tambahan Kategori -->
            <div class="space-y-2">
                <label class="block text-sm font-bold text-gray-300 ml-1">Kategori</label>

                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-gray-500">
                        <i class="fas fa-layer-group"></i>
                    </span>

                    <select name="category_id"
                            class="w-full pl-11 pr-4 py-3.5 rounded-2xl bg-gray-800/50 border border-gray-700 text-white outline-none transition-all input-focus font-semibold appearance-none"
                            required>
                        <option value="">-- Pilih Kategori --</option>

                        @foreach($categories as $category)
                            <option value="{{ $category->id }}"
                                {{ $product->category_id == $category->id ? 'selected' : '' }}>
                                {{ $category->nama_kategori }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- Stok dan Harga -->
            <div class="grid grid-cols-2 gap-5">

                <div class="space-y-2">
                    <label class="block text-sm font-bold text-gray-300 ml-1">Stok Unit</label>

                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-gray-500">
                            <i class="fas fa-cubes"></i>
                        </span>

                        <input type="number"
                               name="stok"
                               value="{{ $product->stok }}"
                               class="w-full pl-11 pr-4 py-3.5 rounded-2xl bg-gray-800/50 border border-gray-700 text-white outline-none transition-all input-focus font-semibold"
                               required>
                    </div>
                </div>

                <div class="space-y-2">
                    <label class="block text-sm font-bold text-gray-300 ml-1">Harga (Rp)</label>

                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-gray-500 font-bold text-xs italic">
                            Rp
                        </span>

                        <input type="number"
                               name="harga"
                               value="{{ $product->harga }}"
                               class="w-full pl-11 pr-4 py-3.5 rounded-2xl bg-gray-800/50 border border-gray-700 text-white outline-none transition-all input-focus font-semibold"
                               required>
                    </div>
                </div>

            </div>

            <!-- Upload Gambar -->
            <div class="space-y-2">
                <label class="block text-sm font-bold text-gray-300 ml-1">Upload Gambar Baru</label>

                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-gray-500">
                        <i class="fas fa-image"></i>
                    </span>

                    <input type="file"
                           name="gambar"
                           accept="image/*"
                           class="w-full pl-11 pr-4 py-3 rounded-2xl bg-gray-800/50 border border-gray-700 text-gray-300 outline-none transition-all input-focus file:bg-yellow-500 file:border-0 file:text-gray-900 file:px-4 file:py-2 file:rounded-xl file:mr-3">
                </div>

                <p class="text-xs text-gray-500 ml-1">
                    Kosongkan jika tidak ingin mengganti gambar
                </p>
            </div>

            <!-- Preview Gambar Lama -->
            @if($product->gambar)
            <div class="space-y-2">
                <label class="block text-sm font-bold text-gray-300 ml-1">Gambar Saat Ini</label>

                <img src="{{ asset('storage/' . $product->gambar) }}"
                     class="w-32 h-32 object-cover rounded-2xl border border-gray-700 shadow-lg">
            </div>
            @endif

            <!-- Tombol -->
            <div class="flex flex-col sm:flex-row gap-4 pt-6">

                <button type="submit"
                        class="flex-1 bg-yellow-500 hover:bg-yellow-400 text-gray-900 py-4 rounded-2xl font-800 text-sm tracking-widest uppercase transition-all shadow-lg shadow-yellow-500/20 active:scale-95">
                    Simpan Perubahan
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