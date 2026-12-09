<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Toko Seafood</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 flex items-center justify-center min-h-screen p-4">
    <div class="bg-white p-8 rounded-xl shadow-md w-full max-w-md border">
        <h1 class="text-2xl font-bold text-sky-900 text-center">Login Admin</h1>
        <p class="text-xs text-slate-500 text-center mt-1 mb-6">Masuk untuk mengelola stok, penjualan & pengeluaran</p>

        @if($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-2.5 rounded text-sm mb-4">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login.post') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Email Admin</label>
                <input type="email" name="email" value="{{ old('email') }}" placeholder="admin@seafood.com" required autofocus
                       class="w-full border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-sky-600">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Password</label>
                <input type="password" name="password" placeholder="••••••••" required
                       class="w-full border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-sky-600">
            </div>
            <button type="submit" class="w-full bg-sky-800 hover:bg-sky-900 text-white font-semibold py-2.5 rounded-lg text-sm">
                Masuk Dashboard
            </button>
        </form>

        <div class="mt-6 text-center">
            <a href="{{ route('catalog') }}" class="text-xs text-slate-500 hover:text-sky-700">← Kembali ke Halaman Katalog</a>
        </div>
    </div>
</body>
</html>