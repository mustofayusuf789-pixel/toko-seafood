<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Kasir & Keuangan - Muara Angke</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 text-slate-800">
    <nav class="bg-sky-900 text-white shadow">
        <div class="max-w-7xl mx-auto px-4 py-3.5 flex flex-wrap justify-between items-center gap-3">
            <div>
                <h1 class="font-bold text-lg">Sistem Operasional Seafood Muara Angke</h1>
                <p class="text-xs text-sky-200">Panel Admin Kasir, Stok & Pengiriman</p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <!-- Tab Navigasi Admin -->
                <a href="{{ route('dashboard') }}" class="bg-white text-sky-900 font-bold px-3.5 py-1.5 rounded text-sm shadow-sm">
                    💰 Kasir & Keuangan
                </a>
                <a href="{{ route('deliveries.index') }}" class="bg-sky-800 hover:bg-sky-700 text-white px-3.5 py-1.5 rounded text-sm font-medium flex items-center gap-1.5">
                    🚚 Admin Pengiriman
                    @if($activeDeliveriesCount > 0)
                        <span class="bg-amber-400 text-slate-900 text-[11px] font-extrabold px-1.5 py-0.2 rounded-full">{{ $activeDeliveriesCount }}</span>
                    @endif
                </a>
                <span class="text-sky-600 mx-1 hidden sm:inline">|</span>
                <a href="{{ route('catalog') }}" class="bg-sky-700 hover:bg-sky-600 px-3 py-1.5 rounded text-sm">Katalog Pembeli →</a>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="bg-rose-600 hover:bg-rose-700 px-3 py-1.5 rounded text-sm font-medium">Logout</button>
                </form>
            </div>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto p-6 space-y-6">
        @if(session('success'))
            <div class="bg-emerald-100 border border-emerald-400 text-emerald-800 px-4 py-3 rounded">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="bg-red-100 border border-red-400 text-red-800 px-4 py-3 rounded">{{ session('error') }}</div>
        @endif

        <!-- Filter Laporan Harian / Bulanan + Tombol Export Excel -->
        <div class="bg-white p-4 rounded-lg shadow-sm flex flex-wrap justify-between items-center gap-4">
            <form method="GET" class="flex flex-wrap items-center gap-3">
                <label class="font-semibold text-sm">Mode Laporan:</label>
                <select name="period" id="periodSelect" onchange="togglePeriodInput()" class="border rounded px-3 py-1.5 text-sm bg-slate-50 font-medium">
                    <option value="daily" {{ $period === 'daily' ? 'selected' : '' }}>Harian (Per Tanggal)</option>
                    <option value="monthly" {{ $period === 'monthly' ? 'selected' : '' }}>Bulanan (Rekap 1 Bulan)</option>
                </select>

                <input type="date" name="date" id="dateInput" value="{{ $date }}"
                       class="border rounded px-3 py-1.5 text-sm {{ $period === 'monthly' ? 'hidden' : '' }}">

                <input type="month" name="month" id="monthInput" value="{{ $month }}"
                       class="border rounded px-3 py-1.5 text-sm {{ $period === 'daily' ? 'hidden' : '' }}">

                <button type="submit" class="bg-sky-700 text-white px-4 py-1.5 rounded text-sm hover:bg-sky-800 font-medium">
                    Tampilkan
                </button>
            </form>

            <div class="flex items-center gap-3">
                <span class="text-xs font-semibold px-2.5 py-1 rounded bg-sky-100 text-sky-800">{{ $periodLabel }}</span>
                <a href="{{ route('report.export', ['period' => $period, 'date' => $date, 'month' => $month]) }}"
                   class="bg-emerald-700 hover:bg-emerald-800 text-white px-4 py-1.5 rounded text-sm font-semibold flex items-center gap-1.5">
                    📥 Download Laporan Bos (.xls)
                </a>
            </div>
        </div>

        <!-- 5 Kartu Ringkasan Keuangan & Aset -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
            <div class="bg-white p-4 rounded-lg shadow-sm border-l-4 border-sky-500">
                <p class="text-xs text-slate-500 uppercase">Volume Terjual</p>
                <p class="text-xl font-bold mt-1">{{ number_format($totalSoldKg, 2) }} Kg</p>
                <p class="text-xs text-slate-400">({{ number_format($totalSoldKg / 1000, 2) }} Ton)</p>
            </div>
            <div class="bg-white p-4 rounded-lg shadow-sm border-l-4 border-emerald-500">
                <p class="text-xs text-slate-500 uppercase">Pemasukan (Omzet)</p>
                <p class="text-xl font-bold text-emerald-600 mt-1">Rp {{ number_format($totalIncome, 0, ',', '.') }}</p>
                <p class="text-xs text-slate-400">{{ $sales->count() }} transaksi</p>
            </div>
            <div class="bg-white p-4 rounded-lg shadow-sm border-l-4 border-rose-500">
                <p class="text-xs text-slate-500 uppercase">Pengeluaran</p>
                <p class="text-xl font-bold text-rose-600 mt-1">Rp {{ number_format($totalExpense, 0, ',', '.') }}</p>
                <p class="text-xs text-slate-400">{{ $expenses->count() }} catatan</p>
            </div>
            <div class="bg-white p-4 rounded-lg shadow-sm border-l-4 border-amber-500">
                <p class="text-xs text-slate-500 uppercase">Laba / Rugi Bersih</p>
                <p class="text-xl font-bold {{ $netProfit >= 0 ? 'text-amber-600' : 'text-red-600' }} mt-1">
                    Rp {{ number_format($netProfit, 0, ',', '.') }}
                </p>
                <p class="text-xs text-slate-500">Margin: <strong>{{ number_format($profitMargin, 1) }}%</strong></p>
            </div>
            <div class="bg-white p-4 rounded-lg shadow-sm border-l-4 border-indigo-500">
                <p class="text-xs text-slate-500 uppercase">Nilai Aset Stok Gudang</p>
                <p class="text-xl font-bold text-indigo-700 mt-1">Rp {{ number_format($totalInventoryValue, 0, ',', '.') }}</p>
                <p class="text-xs text-slate-400">Estimasi nilai jual stok</p>
            </div>
        </div>

        <!-- Analisis Keuangan: Produk Terlaris & Breakdown Pengeluaran -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div class="bg-white p-5 rounded-lg shadow-sm">
                <div class="flex justify-between items-center border-b pb-2 mb-3">
                    <h2 class="font-bold text-sky-900">📊 Analisis Ikan / Seafood Terlaris ({{ $periodLabel }})</h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-xs text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-100 border-b">
                                <th class="p-2">Peringkat & Produk</th>
                                <th class="p-2">Terjual</th>
                                <th class="p-2">Total Omzet</th>
                                <th class="p-2">Kontribusi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($topProducts as $idx => $tp)
                            @php
                                $share = $totalIncome > 0 ? ($tp['total_omzet'] / $totalIncome) * 100 : 0;
                            @endphp
                            <tr class="border-b">
                                <td class="p-2 font-semibold">
                                    <span class="inline-block w-5 text-sky-700">#{{ $idx + 1 }}</span> {{ $tp['name'] }}
                                </td>
                                <td class="p-2">{{ number_format($tp['total_kg'], 1) }} Kg</td>
                                <td class="p-2 font-bold text-emerald-600">Rp {{ number_format($tp['total_omzet'], 0, ',', '.') }}</td>
                                <td class="p-2">
                                    <div class="flex items-center gap-2">
                                        <div class="w-16 bg-slate-200 rounded-full h-1.5">
                                            <div class="bg-sky-600 h-1.5 rounded-full" style="width: {{ min($share, 100) }}%"></div>
                                        </div>
                                        <span>{{ number_format($share, 0) }}%</span>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="4" class="p-3 text-center text-slate-400">Belum ada data penjualan pada periode ini.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="bg-white p-5 rounded-lg shadow-sm">
                <div class="flex justify-between items-center border-b pb-2 mb-3">
                    <h2 class="font-bold text-rose-900">💸 Analisis Pengeluaran per Kategori ({{ $periodLabel }})</h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-xs text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-100 border-b">
                                <th class="p-2">Kategori Biaya</th>
                                <th class="p-2">Frekuensi</th>
                                <th class="p-2">Total Biaya</th>
                                <th class="p-2">Porsi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($expenseByCategory as $ec)
                            @php
                                $expShare = $totalExpense > 0 ? ($ec['total_amount'] / $totalExpense) * 100 : 0;
                            @endphp
                            <tr class="border-b">
                                <td class="p-2 font-semibold">{{ $ec['category'] }}</td>
                                <td class="p-2">{{ $ec['trx_count'] }}x</td>
                                <td class="p-2 font-bold text-rose-600">Rp {{ number_format($ec['total_amount'], 0, ',', '.') }}</td>
                                <td class="p-2">
                                    <div class="flex items-center gap-2">
                                        <div class="w-16 bg-slate-200 rounded-full h-1.5">
                                            <div class="bg-rose-500 h-1.5 rounded-full" style="width: {{ min($expShare, 100) }}%"></div>
                                        </div>
                                        <span>{{ number_format($expShare, 0) }}%</span>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="4" class="p-3 text-center text-slate-400">Belum ada data pengeluaran pada periode ini.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- 3 Kotak Form Input Kasir -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Form 1: Input Penjualan -->
            <div class="bg-white p-5 rounded-lg shadow-sm">
                <h2 class="font-bold text-sky-800 border-b pb-2 mb-4">1. Catat Penjualan / Keluar</h2>
                <form action="{{ route('sale.store') }}" method="POST" class="space-y-3">
                    @csrf
                    <input type="hidden" name="sale_date" value="{{ $date }}">
                    <div>
                        <label class="text-xs font-semibold">Pilih Ikan / Produk</label>
                        <select name="product_id" required class="w-full border rounded p-2 text-sm mt-1">
                            @foreach($products as $p)
                                <option value="{{ $p->id }}">{{ $p->name }} (Sisa: {{ number_format($p->stock_kg, 1) }} Kg)</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="grid grid-cols-2 gap-2">
                        <div>
                            <label class="text-xs font-semibold">Jumlah Keluar</label>
                            <input type="number" step="0.01" name="qty" placeholder="Misal: 1" required class="w-full border rounded p-2 text-sm mt-1">
                        </div>
                        <div>
                            <label class="text-xs font-semibold">Satuan</label>
                            <select name="unit" class="w-full border rounded p-2 text-sm mt-1">
                                <option value="kg">Kg</option>
                                <option value="ton">Ton (x1000 Kg)</option>
                                <option value="gram">Gram</option>
                            </select>
                        </div>
                    </div>
                    <div>
                        <label class="text-xs font-semibold">Pembeli / Keterangan</label>
                        <input type="text" name="customer_name" placeholder="Contoh: Borongan Pasar" class="w-full border rounded p-2 text-sm mt-1">
                    </div>
                    <div>
                        <label class="text-xs font-semibold">Harga Total Deal (Opsional)</label>
                        <input type="number" name="custom_total_price" placeholder="Kosongkan = hitung otomatis" class="w-full border rounded p-2 text-sm mt-1">
                    </div>
                    <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-semibold py-2 rounded text-sm">Simpan Penjualan</button>
                </form>
            </div>

            <!-- Form 2: Input Pengeluaran & Auto Restock -->
            <div class="bg-white p-5 rounded-lg shadow-sm">
                <h2 class="font-bold text-rose-800 border-b pb-2 mb-4">2. Pengeluaran & Kulakan</h2>
                <form action="{{ route('expense.store') }}" method="POST" class="space-y-3">
                    @csrf
                    <input type="hidden" name="expense_date" value="{{ $date }}">
                    <div>
                        <label class="text-xs font-semibold">Kategori Pengeluaran</label>
                        <select name="category" class="w-full border rounded p-2 text-sm mt-1">
                            <option value="Belanja Stok Ikan">Belanja Stok Ikan (Kulakan)</option>
                            <option value="Es Balok & Garam">Es Balok & Garam</option>
                            <option value="Packaging & Plastik">Packaging & Plastik</option>
                            <option value="Transport & Bensin">Transport & Bensin</option>
                            <option value="Operasional Lainnya">Operasional Lainnya</option>
                        </select>
                    </div>
                    <div>
                        <label class="text-xs font-semibold">Keterangan</label>
                        <input type="text" name="description" placeholder="Contoh: Beli cumi dari TPI" required class="w-full border rounded p-2 text-sm mt-1">
                    </div>
                    <div>
                        <label class="text-xs font-semibold">Nominal Pengeluaran (Rp)</label>
                        <input type="number" name="amount" required class="w-full border rounded p-2 text-sm mt-1">
                    </div>
                    <div class="bg-slate-50 p-2.5 rounded border border-dashed border-slate-300 space-y-2">
                        <p class="text-xs font-semibold text-slate-600">+ Otomatis Tambah Stok (Opsional):</p>
                        <select name="product_id" class="w-full border rounded p-1.5 text-xs">
                            <option value="">-- Tidak menambah stok --</option>
                            @foreach($products as $p)
                                <option value="{{ $p->id }}">{{ $p->name }}</option>
                            @endforeach
                        </select>
                        <div class="grid grid-cols-2 gap-2">
                            <input type="number" step="0.01" name="restock_qty" placeholder="Jumlah" class="border rounded p-1.5 text-xs">
                            <select name="restock_unit" class="border rounded p-1.5 text-xs">
                                <option value="kg">Kg</option>
                                <option value="ton">Ton</option>
                            </select>
                        </div>
                    </div>
                    <button type="submit" class="w-full bg-rose-600 hover:bg-rose-700 text-white font-semibold py-2 rounded text-sm">Simpan Pengeluaran</button>
                </form>
            </div>

            <!-- Form 3: Update Stok Gudang & Harga -->
            <div class="bg-white p-5 rounded-lg shadow-sm">
                <h2 class="font-bold text-indigo-800 border-b pb-2 mb-4">3. Update Stok & Harga</h2>
                <form action="{{ route('product.updateStock') }}" method="POST" class="space-y-3">
                    @csrf
                    <div>
                        <label class="text-xs font-semibold">Pilih Ikan / Produk</label>
                        <select name="product_id" required class="w-full border rounded p-2 text-sm mt-1">
                            @foreach($products as $p)
                                <option value="{{ $p->id }}">{{ $p->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="text-xs font-semibold">Mode Update Stok</label>
                        <select name="action_type" class="w-full border rounded p-2 text-sm mt-1">
                            <option value="add">+ Tambah ke Stok Lama</option>
                            <option value="set">= Ganti / Timpa Total Stok</option>
                        </select>
                    </div>
                    <div class="grid grid-cols-2 gap-2">
                        <div>
                            <label class="text-xs font-semibold">Jumlah Stok</label>
                            <input type="number" step="0.01" name="qty" placeholder="Opsional" class="w-full border rounded p-2 text-sm mt-1">
                        </div>
                        <div>
                            <label class="text-xs font-semibold">Satuan</label>
                            <select name="unit" class="w-full border rounded p-2 text-sm mt-1">
                                <option value="kg">Kg</option>
                                <option value="ton">Ton</option>
                            </select>
                        </div>
                    </div>
                    <div>
                        <label class="text-xs font-semibold">Harga Baru / Kg (Opsional)</label>
                        <input type="number" name="new_price" placeholder="Isi jika harga berubah" class="w-full border rounded p-2 text-sm mt-1">
                    </div>
                    <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2 rounded text-sm">Update Stok / Harga</button>
                </form>
            </div>
        </div>

        <!-- Tabel Stok Gudang Saat Ini -->
        <div class="bg-white p-5 rounded-lg shadow-sm overflow-x-auto">
            <h2 class="font-bold mb-3">Stok Gudang Real-Time</h2>
            <table class="w-full text-sm text-left border-collapse">
                <thead>
                    <tr class="bg-slate-100 border-b">
                        <th class="p-2.5">Nama Produk</th>
                        <th class="p-2.5">Kategori</th>
                        <th class="p-2.5">Harga / Kg</th>
                        <th class="p-2.5">Sisa Stok (Kg)</th>
                        <th class="p-2.5">Setara Ton</th>
                        <th class="p-2.5">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $p)
                    <tr class="border-b">
                        <td class="p-2.5 font-medium">{{ $p->name }}</td>
                        <td class="p-2.5 uppercase text-xs">{{ str_replace('_', ' ', $p->category) }}</td>
                        <td class="p-2.5">Rp {{ number_format($p->price_per_kg, 0, ',', '.') }}</td>
                        <td class="p-2.5 font-bold {{ $p->stock_kg < 50 ? 'text-red-600' : 'text-emerald-600' }}">
                            {{ number_format($p->stock_kg, 2) }} Kg
                        </td>
                        <td class="p-2.5 text-slate-500">{{ number_format($p->stock_kg / 1000, 3) }} Ton</td>
                        <td class="p-2.5">
                            <form action="{{ route('product.destroy', $p->id) }}" method="POST" onsubmit="return confirm('Hapus produk {{ $p->name }} dari daftar?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-xs text-red-600 hover:underline">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="p-3 text-center text-slate-400">Belum ada data ikan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Riwayat Penjualan & Pengeluaran -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div class="bg-white p-5 rounded-lg shadow-sm overflow-x-auto">
                <h2 class="font-bold text-emerald-800 mb-3">Riwayat Penjualan ({{ $periodLabel }})</h2>
                <table class="w-full text-xs text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-100 border-b">
                            <th class="p-2">Tanggal</th>
                            <th class="p-2">Produk</th>
                            <th class="p-2">Pembeli</th>
                            <th class="p-2">Berat</th>
                            <th class="p-2">Total</th>
                            <th class="p-2">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($sales as $s)
                        <tr class="border-b">
                            <td class="p-2 text-slate-500">{{ $s->sale_date }}</td>
                            <td class="p-2 font-medium">{{ $s->product->name }}</td>
                            <td class="p-2">{{ $s->customer_name }}</td>
                            <td class="p-2">{{ number_format($s->qty_kg, 2) }} Kg</td>
                            <td class="p-2 font-semibold text-emerald-600">Rp {{ number_format($s->total_price, 0, ',', '.') }}</td>
                            <td class="p-2">
                                <form action="{{ route('sale.destroy', $s->id) }}" method="POST" onsubmit="return confirm('Hapus penjualan ini? Stok akan otomatis dikembalikan.')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="6" class="p-3 text-center text-slate-400">Belum ada penjualan pada periode ini.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="bg-white p-5 rounded-lg shadow-sm overflow-x-auto">
                <h2 class="font-bold text-rose-800 mb-3">Riwayat Pengeluaran ({{ $periodLabel }})</h2>
                <table class="w-full text-xs text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-100 border-b">
                            <th class="p-2">Tanggal</th>
                            <th class="p-2">Kategori</th>
                            <th class="p-2">Keterangan</th>
                            <th class="p-2">Nominal</th>
                            <th class="p-2">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($expenses as $e)
                        <tr class="border-b">
                            <td class="p-2 text-slate-500">{{ $e->expense_date }}</td>
                            <td class="p-2 font-medium">{{ $e->category }}</td>
                            <td class="p-2">
                                {{ $e->description }}
                                @if($e->restock_kg)
                                    <span class="block text-emerald-600 font-semibold">(+{{ number_format($e->restock_kg, 1) }} Kg {{ $e->product->name ?? '' }})</span>
                                @endif
                            </td>
                            <td class="p-2 font-semibold text-rose-600">Rp {{ number_format($e->amount, 0, ',', '.') }}</td>
                            <td class="p-2">
                                <form action="{{ route('expense.destroy', $e->id) }}" method="POST" onsubmit="return confirm('Hapus pengeluaran ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="5" class="p-3 text-center text-slate-400">Belum ada pengeluaran pada periode ini.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        function togglePeriodInput() {
            const period = document.getElementById('periodSelect').value;
            document.getElementById('dateInput').classList.toggle('hidden', period === 'monthly');
            document.getElementById('monthInput').classList.toggle('hidden', period === 'daily');
        }
    </script>
</body>
</html>