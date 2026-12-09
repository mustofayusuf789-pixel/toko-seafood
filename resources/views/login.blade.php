<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Seafood Muara Angke</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 min-h-screen flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-lg max-w-md w-full p-8 space-y-6">
        <div class="text-center">
            <h1 class="text-2xl font-extrabold text-sky-900">Masuk ke Sistem</h1>
            <p class="text-xs text-slate-500 mt-1">Pusat Grosir & Eceran Seafood Muara Angke</p>
        </div>

        @if($errors->any())
            <div class="bg-rose-50 border border-rose-300 text-rose-700 text-xs px-4 py-3 rounded-lg">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login.post') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="text-xs font-semibold text-slate-700">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" placeholder="contoh@email.com" required
                       class="w-full border border-slate-300 rounded-lg px-3.5 py-2.5 text-sm mt-1 focus:outline-none focus:border-sky-600">
            </div>

            <div>
                <label class="text-xs font-semibold text-slate-700">Password</label>
                <input type="password" name="password" placeholder="••••••••" required
                       class="w-full border border-slate-300 rounded-lg px-3.5 py-2.5 text-sm mt-1 focus:outline-none focus:border-sky-600">
            </div>

            <button type="submit" class="w-full bg-sky-800 hover:bg-sky-900 text-white font-semibold py-2.5 rounded-lg text-sm transition">
                Masuk Dashboard
            </button>
        </form>

        <div class="relative flex items-center justify-center">
            <span class="border-t border-slate-200 w-full"></span>
            <span class="bg-white px-3 text-xs text-slate-400">atau</span>
            <span class="border-t border-slate-200 w-full"></span>
        </div>

        <!-- Tombol Login Google -->
        <a href="{{ route('google.login') }}"
           class="w-full flex items-center justify-center gap-2.5 border border-slate-300 hover:bg-slate-50 text-slate-700 font-semibold py-2.5 rounded-lg text-sm transition">
            <svg class="w-4 h-4" viewBox="0 0 24 24">
                <path fill="#EA4335" d="M12 5c1.6 0 3 .6 4.1 1.6l3.1-3.1C17.3 1.7 14.8 1 12 1 7.4 1 3.5 3.6 1.6 7.4l3.7 2.8C6.2 7.2 8.9 5 12 5z"/>
                <path fill="#4285F4" d="M23.5 12.3c0-.8-.1-1.7-.2-2.5H12v4.8h6.5c-.3 1.5-1.1 2.8-2.4 3.6l3.7 2.9c2.2-2 3.7-5 3.7-8.8z"/>
                <path fill="#FBBC05" d="M5.3 14.8c-.2-.8-.4-1.6-.4-2.5s.2-1.7.4-2.5L1.6 7C.6 9 0 11.2 0 13.5s.6 4.5 1.6 6.5l3.7-2.8z"/>
                <path fill="#34A853" d="M12 24c3.2 0 6-1.1 8-3l-3.7-2.9c-1.1.7-2.5 1.2-4.3 1.2-3.1 0-5.8-2.1-6.7-5l-3.7 2.8C3.5 21.4 7.4 24 12 24z"/>
            </svg>
            <span>Masuk dengan Google</span>
        </a>

        <div class="text-center space-y-2 pt-1">
            <p class="text-xs text-slate-600">
                Belum punya akun?
                <a href="{{ route('register') }}" class="text-sky-700 font-bold hover:underline">Daftar Akun Baru</a>
            </p>
            <div>
                <a href="{{ route('catalog') }}" class="text-xs text-slate-400 hover:text-slate-600">← Kembali ke Halaman Katalog</a>
            </div>
        </div>
    </div>
</body>
</html>