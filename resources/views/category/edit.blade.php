<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Kategori</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-900 min-h-screen flex items-center justify-center p-6">

<div class="w-full max-w-xl bg-white rounded-3xl shadow-2xl p-8">

    <div class="mb-8">
        <h1 class="text-3xl font-extrabold text-slate-800">
            Edit <span class="text-blue-600">Kategori</span>
        </h1>
        <p class="text-slate-500 mt-2">Ubah nama kategori barang</p>
    </div>

    <form action="{{ route('category.update', $category->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-6">
            <label class="block text-sm font-bold text-slate-600 mb-2">
                Nama Kategori
            </label>

            <input type="text"
                   name="nama_kategori"
                   value="{{ $category->nama_kategori }}"
                   class="w-full border-2 border-slate-200 rounded-2xl px-5 py-4 focus:border-blue-500 outline-none"
                   required>
        </div>

        <div class="flex gap-4">

            <a href="{{ route('category.index') }}"
               class="w-full text-center bg-slate-200 hover:bg-slate-300 text-slate-700 font-bold py-4 rounded-2xl">
               Kembali
            </a>

            <button type="submit"
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-4 rounded-2xl">
                Update
            </button>

        </div>
    </form>

</div>

</body>
</html>