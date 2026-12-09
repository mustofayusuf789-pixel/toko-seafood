<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - Seafood Muara Angke</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 min-h-screen flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-lg max-w-md w-full p-8 space-y-6">
        <div class="text-center">
            <h1 class="text-2xl font-extrabold text-sky-900">Daftar Akun Baru</h1>
            <p class="text-xs text-slate-500 mt-1">Registrasi Akun Armada / Staf Pengiriman</p>
        </div>

        @if($errors->any())
            <div class="bg-rose-50 border border-rose-300 text-rose-700 text-xs px-4 py-3 rounded-lg">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('register.post') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="text-xs font-semibold text-slate-700">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name') }}" placeholder="Contoh: Bang Udin" required
                       class="w-full border border-slate-300 rounded-lg px-3.5 py-2.5 text-sm mt-1 focus:outline-none focus:border-sky-600">
            </div>

            <div>
                <label class="text-xs font-semibold text-slate-700">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" placeholder="contoh@email.com" required
                       class="w-full border border-slate-300 rounded-lg px-3.5 py-2.5 text-sm mt-1 focus:outline-none focus:border-sky-600">
            </div>

            <div>
                <label class="text-xs font-semibold text-slate-700">Password (min. 6 karakter)</label>
                <input type="password" name="password" placeholder="••••••••" required
                       class="w-full border border-slate-300 rounded-lg px-3.5 py-2.5 text-sm mt-1 focus:outline-none focus:border-sky-600">
            </div>

            <div>
                <label class="text-xs font-semibold text-slate-700">Konfirmasi Password</label>
                <input type="password" name="password_confirmation" placeholder="••••••••" required
                       class="w-full border border-slate-300 rounded-lg px-3.5 py-2.5 text-sm mt-1 focus:outline-none focus:border-sky-600">
            </div>

            <button type="submit" class="w-full bg-sky-800 hover:bg-sky-900 text-white font-semibold py-2.5 rounded-lg text-sm transition">
                Daftar Sekarang
            </button>
        </form>

        <div class="text-center space-y-2 border-t border-slate-200 pt-4">
            <p class="text-xs text-slate-600">
                Sudah punya akun?
                <a href="{{ route('login') }}" class="text-sky-700 font-bold hover:underline">Login di sini</a>
            </p>
            <div>
                <a href="{{ route('catalog') }}" class="text-xs text-slate-400 hover:text-slate-600">← Kembali ke Halaman Katalog</a>
            </div>
        </div>
    </div>
</body>
</html>