<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pusat Seafood Segar & Ikan Asin - Muara Angke</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800 flex flex-col min-h-screen">

    <!-- Navbar -->
    <nav class="bg-sky-950 text-white sticky top-0 z-50 shadow-md">
        <div class="max-w-6xl mx-auto px-4 py-3.5 flex justify-between items-center">
            <div class="flex items-center gap-2.5">
                <span class="text-2xl">🐟</span>
                <div>
                    <h1 class="font-bold text-base sm:text-lg leading-tight">Pusat Seafood & Ikan Asin Muara Angke</h1>
                    <p class="text-[11px] text-sky-300 hidden sm:block">Grosir Tonase & Eceran Segar Langsung dari TPI Muara Angke</p>
                </div>
            </div>
            <div class="flex items-center gap-3">
                <a href="#lokasi" class="text-xs sm:text-sm text-sky-200 hover:text-white">Lokasi & Kontak</a>
                <a href="{{ route('dashboard') }}" class="text-xs bg-sky-700 hover:bg-sky-600 px-3 py-1.5 rounded-lg font-medium transition">
                    Login 
                </a>
            </div>
        </div>
    </nav>

    <!-- Hero Banner dengan Gambar -->
    <section class="relative bg-sky-900 text-white overflow-hidden">
        <img src="https://images.unsplash.com/photo-1534604973900-c43ab4c2e0ab?auto=format&fit=crop&w=1600&q=80"
             alt="Seafood Segar Muara Angke"
             class="absolute inset-0 w-full h-full object-cover opacity-25">
        <div class="relative max-w-6xl mx-auto px-4 py-12 sm:py-16">
            <span class="inline-block bg-emerald-500/20 border border-emerald-400/40 text-emerald-200 text-xs font-semibold px-3 py-1 rounded-full mb-3">
                ● Stok Gudang Muara Angke Update Real-Time
            </span>
            <h2 class="text-2xl sm:text-4xl font-extrabold max-w-2xl leading-snug">
                Pasokan Seafood Segar, Ikan Asin & Frozen Langsung dari Muara Angke
            </h2>
            <p class="text-sky-100 text-sm sm:text-base mt-3 max-w-xl">
                Melayani pembelian eceran rumah tangga, restoran, hingga partai besar (tonase) langsung dari pusat pelelangan ikan Muara Angke, Jakarta Utara.
            </p>
            <div class="mt-6 flex flex-wrap gap-3 text-xs sm:text-sm">
                <div class="bg-white/10 backdrop-blur-sm px-4 py-2 rounded-lg border border-white/15">
                    📍 <strong>Lokasi:</strong> Kawasan Pelabuhan Muara Angke, Jakut
                </div>
                <div class="bg-white/10 backdrop-blur-sm px-4 py-2 rounded-lg border border-white/15">
                    🚚 <strong>Pengiriman:</strong> Eceran & Armada Truk Tonase
                </div>
                <div class="bg-white/10 backdrop-blur-sm px-4 py-2 rounded-lg border border-white/15">
                    🕒 <strong>Buka:</strong> Setiap Hari (04.00 – 21.00 WIB)
                </div>
            </div>
        </div>
    </section>

    <!-- Filter & Pencarian -->
    <main class="max-w-6xl mx-auto px-4 py-8 flex-grow w-full">
        <div class="bg-white p-4 rounded-xl shadow-sm border mb-6 flex flex-col sm:flex-row justify-between items-center gap-4">
            <!-- Tombol Filter Kategori -->
            <div class="flex flex-wrap gap-2 w-full sm:w-auto" id="filter-buttons">
                <button onclick="filterProducts('all', this)" class="filter-btn bg-sky-800 text-white px-3.5 py-1.5 rounded-lg text-xs font-semibold">Semua Produk</button>
                <button onclick="filterProducts('segar', this)" class="filter-btn bg-slate-100 text-slate-700 hover:bg-slate-200 px-3.5 py-1.5 rounded-lg text-xs font-semibold">Seafood Segar</button>
                <button onclick="filterProducts('ikan_asin', this)" class="filter-btn bg-slate-100 text-slate-700 hover:bg-slate-200 px-3.5 py-1.5 rounded-lg text-xs font-semibold">Ikan Asin & Kering</button>
                <button onclick="filterProducts('frozen', this)" class="filter-btn bg-slate-100 text-slate-700 hover:bg-slate-200 px-3.5 py-1.5 rounded-lg text-xs font-semibold">Frozen / Beku</button>
            </div>

            <!-- Search Input -->
            <input type="text" id="searchInput" onkeyup="searchProducts()" placeholder="Cari cumi, udang, kakap..."
                   class="w-full sm:w-64 border rounded-lg px-3.5 py-1.5 text-sm focus:outline-none focus:ring-2 focus:ring-sky-600">
        </div>

        <!-- Grid Produk -->
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6" id="productGrid">
            @forelse($products as $product)
            @php
                $bgImage = match($product->category) {
                    'ikan_asin' => 'https://images.unsplash.com/photo-1519708227418-c8fd9a32b7a2?auto=format&fit=crop&w=600&q=80',
                    'frozen'    => 'https://images.unsplash.com/photo-1565680018434-b513d5e5fd47?auto=format&fit=crop&w=600&q=80',
                    default     => 'https://images.unsplash.com/photo-1615141982883-c7ad0e69fd62?auto=format&fit=crop&w=600&q=80',
                };

                $badgeColor = match($product->category) {
                    'ikan_asin' => 'bg-amber-100 text-amber-800',
                    'frozen'    => 'bg-indigo-100 text-indigo-800',
                    default     => 'bg-sky-100 text-sky-800',
                };

                $waText = urlencode("Halo Admin Muara Angke, saya mau pesan *{$product->name}* (Harga Rp " . number_format($product->price_per_kg, 0, ',', '.') . "/Kg). Jumlah pesanan: ... Kg");
            @endphp

            <div class="product-card bg-white rounded-xl shadow-sm hover:shadow-md transition border overflow-hidden flex flex-col justify-between"
                 data-category="{{ $product->category }}"
                 data-name="{{ strtolower($product->name) }}">
                <div>
                    <!-- Foto Produk -->
                    <div class="relative h-40 bg-slate-200">
                        <img src="{{ $bgImage }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                        <span class="absolute top-3 left-3 text-[11px] font-bold uppercase px-2.5 py-1 rounded-md shadow-sm {{ $badgeColor }}">
                            {{ str_replace('_', ' ', $product->category) }}
                        </span>
                    </div>

                    <!-- Detail Produk -->
                    <div class="p-4">
                        <h3 class="text-base font-bold text-slate-900">{{ $product->name }}</h3>
                        <p class="text-xl font-extrabold text-sky-700 mt-1">
                            Rp {{ number_format($product->price_per_kg, 0, ',', '.') }}
                            <span class="text-xs font-normal text-slate-500">/ Kg</span>
                        </p>

                        <div class="mt-3 pt-2.5 border-t border-dashed text-xs text-slate-600 space-y-1">
                            <p class="text-emerald-600 font-semibold">
                                ✓ Stok: {{ number_format($product->stock_kg, 1) }} Kg
                                @if($product->stock_kg >= 1000)
                                    <span class="text-slate-400 font-normal">({{ number_format($product->stock_kg / 1000, 2) }} Ton)</span>
                                @endif
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Tombol WA -->
                <div class="p-4 pt-0">
                    <a href="https://wa.me/6281234567890?text={{ $waText }}" target="_blank"
                       class="block text-center bg-emerald-600 hover:bg-emerald-700 text-white font-semibold py-2.5 rounded-lg text-sm transition">
                        Pesan via WhatsApp
                    </a>
                </div>
            </div>
            @empty
            <div class="col-span-full bg-white p-8 rounded-xl border text-center text-slate-500">
                Belum ada stok produk yang tersedia saat ini. Silakan hubungi admin melalui WhatsApp di bawah.
            </div>
            @endforelse
        </div>
    </main>

    <!-- Footer Alamat Toko & Informasi Kontak -->
    <footer id="lokasi" class="bg-slate-900 text-slate-300 mt-12">
        <div class="max-w-6xl mx-auto px-4 py-10 grid grid-cols-1 md:grid-cols-3 gap-8">
            <div>
                <h4 class="text-white font-bold text-lg mb-2">🐟 Pusat Seafood & Ikan Asin Muara Angke</h4>
                <p class="text-xs text-slate-400 leading-relaxed">
                    Supplier hasil laut segar, cumi, udang, dan aneka ikan asin kering langsung dari Pelabuhan Perikanan Muara Angke untuk kebutuhan pasar, restoran, maupun distribusi tonase Jabodetabek & luar kota.
                </p>
            </div>

            <div>
                <h4 class="text-white font-bold text-sm uppercase tracking-wider mb-3">Alamat Gudang & Lapak</h4>
                <p class="text-sm text-slate-300 leading-relaxed">
                    Kawasan Pelabuhan Perikanan Muara Angke (Pasar Grosir Ikan / Blok Pengolahan Ikan Asin), Kel. Pluit, Kec. Penjaringan, Jakarta Utara 14450
                </p>
                <a href="https://maps.google.com/?q=Pelabuhan+Perikanan+Muara+Angke+Jakarta+Utara" target="_blank"
                   class="inline-block mt-3 text-xs bg-sky-700 hover:bg-sky-600 text-white px-3 py-1.5 rounded-lg font-medium">
                    📍 Buka Lokasi Muara Angke di Google Maps
                </a>
            </div>

            <div>
                <h4 class="text-white font-bold text-sm uppercase tracking-wider mb-3">Jam Operasional & Order</h4>
                <ul class="text-xs space-y-2 text-slate-400">
                    <li>🕒 <strong>Senin – Minggu:</strong> 04.00 – 21.00 WIB</li>
                    <li>📱 <strong>WhatsApp Admin:</strong> 0812-3456-7890</li>
                    <li>📦 <strong>Minimal Order:</strong> Mulai 1 Kg (Ecer) s/d Tonase</li>
                </ul>
            </div>
        </div>
        <div class="border-t border-slate-800 py-4 text-center text-xs text-slate-500">
            &copy; {{ date('Y') }} Pusat Seafood & Ikan Asin Muara Angke. All rights reserved.
        </div>
    </footer>

    <!-- Script Filter & Search Tanpa Reload -->
    <script>
        let currentCategory = 'all';

        function filterProducts(category, btn) {
            currentCategory = category;
            document.querySelectorAll('.filter-btn').forEach(b => {
                b.classList.remove('bg-sky-800', 'text-white');
                b.classList.add('bg-slate-100', 'text-slate-700');
            });
            btn.classList.remove('bg-slate-100', 'text-slate-700');
            btn.classList.add('bg-sky-800', 'text-white');
            applyFilters();
        }

        function searchProducts() {
            applyFilters();
        }

        function applyFilters() {
            const keyword = document.getElementById('searchInput').value.toLowerCase();
            document.querySelectorAll('.product-card').forEach(card => {
                const matchCat = currentCategory === 'all' || card.dataset.category === currentCategory;
                const matchName = card.dataset.name.includes(keyword);
                card.style.display = (matchCat && matchName) ? 'flex' : 'none';
            });
        }
    </script>
</body>
</html>