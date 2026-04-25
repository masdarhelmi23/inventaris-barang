<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <title>Sistem Manajemen Inventaris | Core Inventory</title>

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background:
                linear-gradient(rgba(0,0,0,0.72), rgba(0,0,0,0.78)),
                url('{{ asset("bg.jpg") }}') no-repeat center center fixed;
            background-size: cover;
        }

        .glass {
            background: rgba(15, 23, 42, 0.72);
            backdrop-filter: blur(14px);
            border: 1px solid rgba(255,255,255,0.08);
        }

        .glass-soft {
            background: rgba(255,255,255,0.05);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.06);
        }

        .gradient-blue {
            background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
        }

        .gradient-purple {
            background: linear-gradient(135deg, #a855f7 0%, #7e22ce 100%);
        }

        .gradient-green {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        }

        .gradient-orange {
            background: linear-gradient(135deg, #f97316 0%, #ea580c 100%);
        }

        .scrollbar-hide::-webkit-scrollbar {
            display: none;
        }

        .scrollbar-hide {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }

        .animate-float {
            animation: float 5s ease-in-out infinite;
        }

        @keyframes float {
            0%,100% { transform: translateY(0px); }
            50% { transform: translateY(-8px); }
        }

        .table-row:hover {
            transform: scale(1.002);
            background: rgba(255,255,255,0.03);
        }
    </style>
</head>

<body class="text-gray-200 antialiased">

    <nav class="glass sticky top-0 z-50 px-4 md:px-6 py-4 shadow-2xl">
        <div class="container mx-auto flex justify-between items-center gap-4">

            <div class="flex items-center gap-3 min-w-0">
                <div class="w-11 h-11 gradient-blue rounded-2xl flex items-center justify-center shadow-lg shadow-blue-500/30 shrink-0 animate-float">
                    <i class="fas fa-warehouse text-white"></i>
                </div>
                <h1 class="text-sm sm:text-xl font-extrabold tracking-tight text-white truncate">
                    CORE <span class="text-blue-500">INVENTORY</span>
                </h1>
            </div>

            <div class="flex items-center gap-2 sm:gap-4 shrink-0">
                <div class="hidden sm:flex items-center gap-2 border-r border-white/10 pr-4 mr-2">
                    <a href="{{ route('category.index') }}" 
                       class="flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-bold transition-all {{ request()->routeIs('category.*') ? 'bg-purple-500 text-white shadow-lg shadow-purple-500/20' : 'text-gray-400 hover:text-white hover:bg-white/5' }}">
                        <i class="fas fa-tags"></i> KATEGORI
                    </a>
                    <a href="{{ route('dashboard') }}" 
                       class="flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-bold transition-all {{ request()->routeIs('dashboard') ? 'bg-blue-500 text-white shadow-lg shadow-blue-500/20' : 'text-gray-400 hover:text-white hover:bg-white/5' }}">
                        <i class="fas fa-box"></i> PRODUK
                    </a>
                </div>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                        class="bg-red-500/10 hover:bg-red-500 text-red-500 hover:text-white px-4 sm:px-5 py-2 rounded-xl text-[11px] sm:text-xs font-bold transition-all duration-300 border border-red-500/20 shadow-lg">
                        LOGOUT <i class="fas fa-power-off ml-2"></i>
                    </button>
                </form>
            </div>

        </div>
    </nav>

    <div class="container mx-auto mt-8 md:mt-12 px-4 pb-20">

        <div class="grid grid-cols-1 md:grid-cols-4 gap-5 mb-10">
            <div class="glass-soft rounded-3xl p-6 shadow-xl border border-white/5">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="text-[11px] uppercase tracking-widest text-gray-400 font-bold">Total Barang</p>
                        <h3 class="text-3xl font-black text-white mt-2">{{ $products->count() }}</h3>
                    </div>
                    <div class="w-12 h-12 gradient-blue rounded-2xl flex items-center justify-center shadow-lg">
                        <i class="fas fa-box text-white"></i>
                    </div>
                </div>
            </div>

            <div class="glass-soft rounded-3xl p-6 shadow-xl border border-white/5">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="text-[11px] uppercase tracking-widest text-gray-400 font-bold">Kategori</p>
                        <h3 class="text-3xl font-black text-white mt-2">{{ $products->groupBy('category_id')->count() }}</h3>
                    </div>
                    <div class="w-12 h-12 gradient-purple rounded-2xl flex items-center justify-center shadow-lg">
                        <i class="fas fa-tags text-white"></i>
                    </div>
                </div>
            </div>

            <div class="glass-soft rounded-3xl p-6 shadow-xl border border-white/5">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="text-[11px] uppercase tracking-widest text-gray-400 font-bold">Stok Rendah</p>
                        <h3 class="text-3xl font-black text-white mt-2 text-orange-400">{{ $products->where('stok','<',10)->count() }}</h3>
                    </div>
                    <div class="w-12 h-12 gradient-orange rounded-2xl flex items-center justify-center shadow-lg">
                        <i class="fas fa-triangle-exclamation text-white"></i>
                    </div>
                </div>
            </div>

            <div class="glass-soft rounded-3xl p-6 shadow-xl border border-white/5">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="text-[11px] uppercase tracking-widest text-gray-400 font-bold">Gudang Aktif</p>
                        <h3 class="text-3xl font-black text-white mt-2">100%</h3>
                    </div>
                    <div class="w-12 h-12 gradient-green rounded-2xl flex items-center justify-center shadow-lg">
                        <i class="fas fa-chart-line text-white"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="flex flex-col md:flex-row justify-between md:items-end gap-6 mb-10">
            <div>
                <span class="text-blue-500 font-bold tracking-widest text-xs uppercase">Dashboard Utama</span>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-white mt-1">Stok Barang Gudang</h2>
                <p class="text-gray-400 mt-2 text-sm">Manajemen inventaris, pemantauan stok, dan klasifikasi produk.</p>
            </div>

            <div class="flex flex-col sm:flex-row items-center gap-3 w-full md:w-auto">
                <a href="{{ route('produk.create') }}"
                    class="bg-blue-600 hover:bg-blue-500 text-white px-6 py-3.5 rounded-2xl transition-all shadow-xl shadow-blue-600/20 flex items-center justify-center gap-3 font-bold text-sm w-full sm:w-auto active:scale-95">
                    <i class="fas fa-plus"></i> Tambah Barang Baru
                </a>
            </div>
        </div>

        @if(session('success'))
        <div class="flex items-center gap-3 bg-emerald-500/10 border border-emerald-500/50 text-emerald-400 p-4 rounded-2xl mb-8 animate-pulse">
            <i class="fas fa-check-circle"></i>
            <span class="font-semibold text-sm">{{ session('success') }}</span>
        </div>
        @endif

        <div class="glass rounded-3xl overflow-hidden shadow-2xl border border-white/5">
            <div class="overflow-x-auto scrollbar-hide">
                <table class="w-full text-left min-w-[850px]">
                    <thead>
                        <tr class="bg-gray-800/40 text-gray-400 uppercase text-[10px] tracking-widest font-bold border-b border-white/5">
                            <th class="px-6 md:px-8 py-5">Gambar</th>
                            <th class="px-6 md:px-8 py-5">Nama Barang</th>
                            <th class="px-6 md:px-8 py-5">Kategori</th>
                            <th class="px-6 md:px-8 py-5">Stok</th>
                            <th class="px-6 md:px-8 py-5">Harga Satuan</th>
                            <th class="px-6 md:px-8 py-5 text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-700/50">
                        @foreach ($products as $item)
                        <tr class="table-row transition-all duration-300 group">
                            <td class="px-6 md:px-8 py-6">
                                @if($item->gambar)
                                    <img src="{{ asset('storage/' . $item->gambar) }}"
                                        class="w-14 h-14 rounded-xl object-cover border border-gray-700 shadow-xl group-hover:border-blue-500/50 transition-all">
                                @else
                                    <div class="w-14 h-14 rounded-xl bg-gray-800 flex items-center justify-center border border-gray-700 text-gray-600">
                                        <i class="fas fa-image"></i>
                                    </div>
                                @endif
                            </td>

                            <td class="px-6 md:px-8 py-6">
                                <span class="font-semibold text-white tracking-wide">{{ $item->nama_barang }}</span>
                            </td>

                            <td class="px-6 md:px-8 py-6">
                                <span class="px-3 py-1 bg-purple-500/10 text-purple-400 border border-purple-500/20 rounded-lg text-[10px] font-bold uppercase tracking-tight">
                                    {{ $item->category->nama_kategori ?? 'Umum' }}
                                </span>
                            </td>

                            <td class="px-6 md:px-8 py-6">
                                <div class="flex items-center gap-2">
                                    <span class="text-lg font-bold">{{ $item->stok }}</span>
                                    @if($item->stok < 10)
                                        <span class="bg-red-500/20 text-red-500 text-[9px] px-2 py-0.5 rounded-md font-black uppercase animate-pulse">Low</span>
                                    @endif
                                </div>
                            </td>

                            <td class="px-6 md:px-8 py-6">
                                <span class="text-blue-400 font-extrabold tracking-tighter">
                                    Rp {{ number_format($item->harga, 0, ',', '.') }}
                                </span>
                            </td>

                            <td class="px-6 md:px-8 py-6">
                                <div class="flex justify-center items-center gap-3">
                                    <a href="{{ route('produk.edit', $item->id) }}"
                                        class="p-2.5 bg-white/5 text-yellow-500 hover:bg-yellow-500 hover:text-white rounded-xl transition-all shadow-lg active:scale-90"
                                        title="Edit">
                                        <i class="fas fa-pen-to-square"></i>
                                    </a>

                                    <form action="{{ route('produk.destroy', $item->id) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="p-2.5 bg-white/5 text-red-500 hover:bg-red-500 hover:text-white rounded-xl transition-all shadow-lg active:scale-90"
                                            onclick="return confirm('Hapus data barang ini?')" title="Hapus">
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

            @if($products->isEmpty())
            <div class="py-24 text-center">
                <div class="w-20 h-20 bg-gray-800/50 rounded-full flex items-center justify-center mx-auto mb-4 border border-white/5 shadow-inner">
                    <i class="fas fa-inbox text-3xl text-gray-600"></i>
                </div>
                <p class="text-gray-500 font-medium tracking-wide text-sm">Gudang inventaris saat ini masih kosong.</p>
            </div>
            @endif
        </div>

        <footer class="mt-16 text-center">
            <p class="text-gray-600 text-[10px] font-bold tracking-[0.2em] uppercase">
                &copy; 2026 Digital Inventory System • Versi 1.0 • Built with Laravel
            </p>
        </footer>
    </div>

</body>
</html>