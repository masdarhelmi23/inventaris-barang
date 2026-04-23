<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <title>Sistem Manajemen Inventaris</title>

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
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .gradient-blue {
            background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
        }

        .scrollbar-hide::-webkit-scrollbar {
            display: none;
        }

        .scrollbar-hide {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
    </style>
</head>

<body class="text-gray-200 antialiased">

    <!-- Navbar -->
    <nav class="glass sticky top-0 z-50 px-4 md:px-6 py-4">
        <div class="container mx-auto flex justify-between items-center gap-4">

            <div class="flex items-center gap-3 min-w-0">
                <div class="w-10 h-10 gradient-blue rounded-xl flex items-center justify-center shadow-lg shadow-blue-500/30 shrink-0">
                    <i class="fas fa-warehouse text-white"></i>
                </div>

                <h1 class="text-sm sm:text-xl font-800 tracking-tight text-white truncate">
                    CORE <span class="text-blue-500">INVENTORY</span>
                </h1>
            </div>

            <div class="flex items-center gap-4 shrink-0">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                        class="bg-red-500/10 hover:bg-red-500 text-red-500 hover:text-white px-4 sm:px-5 py-2 rounded-xl text-[11px] sm:text-xs font-bold transition-all duration-300 border border-red-500/20">
                        LOGOUT <i class="fas fa-power-off ml-2"></i>
                    </button>
                </form>
            </div>

        </div>
    </nav>

    <!-- Content -->
    <div class="container mx-auto mt-8 md:mt-12 px-4 pb-20">

        <!-- Header -->
        <div class="flex flex-col md:flex-row justify-between md:items-end gap-6 mb-10">

            <div>
                <span class="text-blue-500 font-bold tracking-widest text-xs uppercase">
                    Dashboard Utama
                </span>

                <h2 class="text-2xl sm:text-3xl font-800 text-white mt-1">
                    Stok Barang Gudang
                </h2>
            </div>

            <a href="{{ route('produk.create') }}"
                class="bg-blue-600 hover:bg-blue-500 text-white px-6 py-3.5 rounded-2xl transition-all shadow-xl shadow-blue-600/20 flex items-center justify-center gap-3 font-bold text-sm w-full md:w-auto">
                <i class="fas fa-plus"></i> Tambah Barang Baru
            </a>

        </div>

        <!-- Alert -->
        @if(session('success'))
        <div class="flex items-center gap-3 bg-emerald-500/10 border border-emerald-500/50 text-emerald-400 p-4 rounded-2xl mb-8">
            <i class="fas fa-check-circle"></i>
            <span class="font-semibold text-sm">{{ session('success') }}</span>
        </div>
        @endif

        <!-- Table -->
        <div class="glass rounded-3xl overflow-hidden shadow-2xl">

            <div class="overflow-x-auto scrollbar-hide">
                <table class="w-full text-left min-w-[700px]">

                    <thead>
                        <tr class="bg-gray-800/40 text-gray-400 uppercase text-[10px] tracking-widest font-bold">
                            <th class="px-6 md:px-8 py-5">Gambar</th>
                            <th class="px-6 md:px-8 py-5">Nama Barang</th>
                            <th class="px-6 md:px-8 py-5">Stok</th>
                            <th class="px-6 md:px-8 py-5">Harga Satuan</th>
                            <th class="px-6 md:px-8 py-5 text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-700/50">

                        @foreach ($products as $item)
                        <tr class="hover:bg-white/5 transition-colors group">

                            <!-- Gambar -->
                            <td class="px-6 md:px-8 py-6">
                                @if($item->gambar)
                                    <img src="{{ asset('storage/' . $item->gambar) }}"
                                        class="w-14 h-14 rounded-xl object-cover border border-gray-700">
                                @else
                                    <div class="w-14 h-14 rounded-xl bg-gray-800 flex items-center justify-center border border-gray-700">
                                        <i class="fas fa-image text-gray-600"></i>
                                    </div>
                                @endif
                            </td>

                            <!-- Nama -->
                            <td class="px-6 md:px-8 py-6">
                                <span class="font-600 text-white">{{ $item->nama_barang }}</span>
                            </td>

                            <!-- Stok -->
                            <td class="px-6 md:px-8 py-6">
                                <div class="flex items-center gap-2">
                                    <span class="text-lg font-bold">{{ $item->stok }}</span>

                                    @if($item->stok < 10)
                                    <span class="bg-red-500/20 text-red-500 text-[10px] px-2 py-0.5 rounded-md font-bold uppercase">
                                        Low
                                    </span>
                                    @endif
                                </div>
                            </td>

                            <!-- Harga -->
                            <td class="px-6 md:px-8 py-6">
                                <span class="text-blue-400 font-700">
                                    Rp {{ number_format($item->harga, 0, ',', '.') }}
                                </span>
                            </td>

                            <!-- Aksi -->
                            <td class="px-6 md:px-8 py-6">
                                <div class="flex justify-center items-center gap-3">

                                    <a href="{{ route('produk.edit', $item->id) }}"
                                        class="p-2.5 bg-gray-700/50 text-yellow-500 hover:bg-yellow-500 hover:text-white rounded-xl transition-all"
                                        title="Edit">
                                        <i class="fas fa-pen-to-square"></i>
                                    </a>

                                    <form action="{{ route('produk.destroy', $item->id) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                            class="p-2.5 bg-gray-700/50 text-red-500 hover:bg-red-500 hover:text-white rounded-xl transition-all"
                                            onclick="return confirm('Hapus data ini?')" title="Hapus">
                                            <i class="fas fa-trash-can"></i>
                                        </button>
                                    </form>

                                </div>
                            </td>

                        </tr>
                        @endforeach

                    </tbody>
                </table>
            </div>

            <!-- Empty -->
            @if($products->isEmpty())
            <div class="py-24 text-center">

                <div class="w-20 h-20 bg-gray-800 rounded-full flex items-center justify-center mx-auto mb-4 border border-gray-700">
                    <i class="fas fa-inbox text-3xl text-gray-600"></i>
                </div>

                <p class="text-gray-500 font-medium tracking-wide text-sm">
                    Gudang inventaris saat ini masih kosong.
                </p>

            </div>
            @endif

        </div>

        <!-- Footer -->
        <footer class="mt-16 text-center">
            <p class="text-gray-600 text-xs font-bold tracking-widest uppercase">
                &copy; 2026 Digital Inventory System &bull; Versi 1.0
            </p>
        </footer>

    </div>

</body>
</html>