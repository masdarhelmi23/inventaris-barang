<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Inventaris Barang</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
        }
        .glass {
            background: rgba(31, 41, 55, 0.7);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        /* Memastikan tidak ada margin default yang mengganggu centering */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
    </style>
</head>
<body class="bg-[#0f172a] flex items-center justify-center min-h-screen w-full relative overflow-hidden">
    
    <div class="absolute top-[-10%] left-[-10%] w-[50%] h-[50%] bg-blue-600/20 rounded-full blur-[120px] pointer-events-none"></div>
    <div class="absolute bottom-[-10%] right-[-10%] w-[50%] h-[50%] bg-purple-600/20 rounded-full blur-[120px] pointer-events-none"></div>

    <div class="glass p-10 rounded-[2.5rem] shadow-2xl w-full max-w-md z-10 mx-4 border border-white/5 relative">
        
        <div class="text-center mb-10">
            <div class="inline-flex items-center justify-center w-20 h-20 bg-gradient-to-tr from-blue-600 to-indigo-600 rounded-3xl mb-6 shadow-xl shadow-blue-500/30 transform hover:rotate-6 transition-transform duration-300">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                </svg>
            </div>
            <h2 class="text-3xl font-extrabold text-white tracking-tight">Selamat Datang</h2>
            <p class="text-gray-400 mt-2 text-sm uppercase tracking-widest font-medium">
                Sistem Manajemen <span class="text-blue-400">Inventaris Barang</span>
            </p>
        </div>

        @if($errors->any())
            <div class="mb-6 p-4 bg-red-500/10 border border-red-500/50 rounded-2xl text-red-400 text-sm animate-pulse text-center">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ url('login') }}" method="POST" class="space-y-6">
            @csrf
            
            <div class="group">
                <label class="block text-xs font-bold text-gray-400 mb-2 uppercase tracking-[0.1em] ml-1">Email Address</label>
                <input type="email" name="email" 
                    class="w-full px-5 py-4 rounded-2xl bg-gray-900/50 border border-gray-700 text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-300 outline-none placeholder-gray-600 group-hover:border-gray-500" 
                    placeholder="admin@email.com" 
                    required 
                    autofocus>
            </div>

            <div class="group">
                <label class="block text-xs font-bold text-gray-400 mb-2 uppercase tracking-[0.1em] ml-1">Password</label>
                <input type="password" name="password" 
                    class="w-full px-5 py-4 rounded-2xl bg-gray-900/50 border border-gray-700 text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-300 outline-none placeholder-gray-600 group-hover:border-gray-500" 
                    placeholder="••••••••" 
                    required>
            </div>

            <button type="submit" 
                class="w-full bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-500 hover:to-indigo-500 text-white font-bold py-4 rounded-2xl shadow-lg shadow-blue-500/25 transform transition active:scale-[0.97] hover:shadow-blue-500/40 duration-200 mt-4">
                Masuk ke Panel
            </button>
        </form>

        <div class="mt-12 pt-8 border-t border-white/5 text-center">
            <p class="text-gray-500 text-[10px] uppercase tracking-[0.3em] font-bold">
                &copy; 2026 Inventaris Barang
            </p>
        </div>
    </div>

</body>
</html>