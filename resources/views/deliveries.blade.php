<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Pengiriman Barang - Muara Angke</title>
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
                <a href="{{ route('dashboard') }}" class="bg-sky-800 hover:bg-sky-700 text-white px-3.5 py-1.5 rounded text-sm font-medium">
                    💰 Kasir & Keuangan
                </a>
                <a href="{{ route('deliveries.index') }}" class="bg-white text-sky-900 font-bold px-3.5 py-1.5 rounded text-sm shadow-sm flex items-center gap-1.5">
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
        @if($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-800 px-4 py-3 rounded">{{ $errors->first() }}</div>
        @endif

        <!-- 3 Kartu Ringkasan Status Armada -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="bg-white p-4 rounded-lg shadow-sm border-l-4 border-amber-500">
                <p class="text-xs text-slate-500 uppercase">Menunggu Kirim (Antrean Muat)</p>
                <p class="text-2xl font-bold text-amber-600 mt-1">{{ $pendingCount }} Jadwal</p>
            </div>
            <div class="bg-white p-4 rounded-lg shadow-sm border-l-4 border-sky-500">
                <p class="text-xs text-slate-500 uppercase">Sedang Dalam Perjalanan</p>
                <p class="text-2xl font-bold text-sky-700 mt-1">{{ $onDeliveryCount }} Armada</p>
            </div>
            <div class="bg-white p-4 rounded-lg shadow-sm border-l-4 border-emerald-500">
                <p class="text-xs text-slate-500 uppercase">Selesai Terkirim</p>
                <p class="text-2xl font-bold text-emerald-600 mt-1">{{ $deliveredCount }} Pengiriman</p>
            </div>
        </div>

        <!-- Layout 2 Kolom -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Form Input Jadwal Kirim -->
            <div class="bg-white p-5 rounded-lg shadow-sm border-t-4 border-amber-500 h-fit">
                <h2 class="font-bold text-amber-900 border-b pb-2 mb-4">+ Buat Jadwal Pengiriman Baru</h2>
                <form action="{{ route('delivery.store') }}" method="POST" class="space-y-3">
                    @csrf
                    <div>
                        <label class="text-xs font-semibold">Nama Pembeli / Restoran</label>
                        <input type="text" name="customer_name" placeholder="Contoh: RM. Sido Muncul" required class="w-full border rounded p-2 text-sm mt-1">
                    </div>
                    <div>
                        <label class="text-xs font-semibold">No. Hubung / WhatsApp Penerima</label>
                        <input type="text" name="contact_phone" placeholder="Contoh: 081234567890" class="w-full border rounded p-2 text-sm mt-1">
                    </div>
                    <div>
                        <label class="text-xs font-semibold">Alamat / Tujuan Kirim</label>
                        <input type="text" name="destination" placeholder="Contoh: Dasana Indah Blok SI3" required class="w-full border rounded p-2 text-sm mt-1">
                    </div>
                    <div>
                        <label class="text-xs font-semibold">Rincian Barang & Berat</label>
                        <input type="text" name="items_summary" placeholder="Contoh: Cumi Kering Besar 50 Kg" required class="w-full border rounded p-2 text-sm mt-1">
                    </div>
                    <div class="grid grid-cols-2 gap-2">
                        <div>
                            <label class="text-xs font-semibold">Tanggal Kirim</label>
                            <input type="date" name="delivery_date" value="{{ date('Y-m-d') }}" required class="w-full border rounded p-2 text-sm mt-1">
                        </div>
                        <div>
                            <label class="text-xs font-semibold">Jam (Opsional)</label>
                            <input type="time" name="delivery_time" class="w-full border rounded p-2 text-sm mt-1">
                        </div>
                    </div>
                    <div>
                        <label class="text-xs font-semibold">Armada / Supir (Opsional)</label>
                        <input type="text" name="driver_info" placeholder="Contoh: L300 - Bang Udin" class="w-full border rounded p-2 text-sm mt-1">
                    </div>
                    <button type="submit" class="w-full bg-amber-600 hover:bg-amber-700 text-white font-semibold py-2.5 rounded text-sm">
                        Simpan Jadwal Pengiriman
                    </button>
                </form>
            </div>

            <!-- Tabel Daftar Pengiriman -->
            <div class="lg:col-span-2 bg-white p-5 rounded-lg shadow-sm space-y-4">
                <div class="flex flex-wrap justify-between items-center gap-2 border-b pb-3">
                    <h2 class="font-bold text-slate-800 text-base">🚚 Daftar Jadwal Pengiriman</h2>
                    <div class="flex flex-wrap gap-1.5 text-xs">
                        <a href="{{ route('deliveries.index', ['status' => 'all']) }}"
                           class="px-2.5 py-1 rounded font-semibold {{ $statusFilter === 'all' ? 'bg-sky-800 text-white' : 'bg-slate-100 text-slate-700' }}">Semua</a>
                        <a href="{{ route('deliveries.index', ['status' => 'pending']) }}"
                           class="px-2.5 py-1 rounded font-semibold {{ $statusFilter === 'pending' ? 'bg-amber-600 text-white' : 'bg-slate-100 text-slate-700' }}">Menunggu</a>
                        <a href="{{ route('deliveries.index', ['status' => 'on_delivery']) }}"
                           class="px-2.5 py-1 rounded font-semibold {{ $statusFilter === 'on_delivery' ? 'bg-sky-600 text-white' : 'bg-slate-100 text-slate-700' }}">Diantar</a>
                        <a href="{{ route('deliveries.index', ['status' => 'delivered']) }}"
                           class="px-2.5 py-1 rounded font-semibold {{ $statusFilter === 'delivered' ? 'bg-emerald-600 text-white' : 'bg-slate-100 text-slate-700' }}">Selesai</a>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-xs text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-100 border-b">
                                <th class="p-2.5">Jadwal</th>
                                <th class="p-2.5">Pembeli, Kontak & Tujuan</th>
                                <th class="p-2.5">Barang & Armada</th>
                                <th class="p-2.5">Status</th>
                                <th class="p-2.5">Bukti Bongkar</th>
                                <th class="p-2.5">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($deliveries as $d)
                            @php
                                // Format nomor HP 08xx menjadi 628xx untuk link langsung WhatsApp
                                $waPhone = $d->contact_phone ? preg_replace('/^0/', '62', preg_replace('/[^0-9]/', '', $d->contact_phone)) : null;
                                $waMsg = urlencode("Halo {$d->customer_name}, info pengiriman pesanan *{$d->items_summary}* dari Pusat Seafood Muara Angke.");
                            @endphp
                            <tr class="border-b hover:bg-slate-50">
                                <td class="p-2.5 font-medium whitespace-nowrap">
                                    {{ \Carbon\Carbon::parse($d->delivery_date)->format('d/m/Y') }}
                                    @if($d->delivery_time)
                                        <span class="block text-slate-500">{{ $d->delivery_time }} WIB</span>
                                    @endif
                                </td>
                                <td class="p-2.5">
                                    <span class="font-bold text-slate-900 block">{{ $d->customer_name }}</span>
                                    @if($d->contact_phone)
                                        <a href="https://wa.me/{{ $waPhone }}?text={{ $waMsg }}" target="_blank"
                                           class="inline-flex items-center gap-1 text-emerald-700 font-semibold hover:underline my-0.5">
                                            📞 {{ $d->contact_phone }} (WA)
                                        </a>
                                    @endif
                                    <span class="text-slate-600 block">📍 {{ $d->destination }}</span>
                                </td>
                                <td class="p-2.5">
                                    <span class="font-semibold text-sky-900 block">{{ $d->items_summary }}</span>
                                    <span class="text-slate-500">🚛 {{ $d->driver_info ?: 'Belum ditentukan' }}</span>
                                </td>
                                <td class="p-2.5 whitespace-nowrap">
                                    @if($d->status === 'delivered')
                                        <span class="bg-emerald-100 text-emerald-800 px-2 py-0.5 rounded font-semibold">✓ Selesai</span>
                                    @elseif($d->status === 'on_delivery')
                                        <span class="bg-sky-100 text-sky-800 px-2 py-0.5 rounded font-semibold">🚚 Diantar</span>
                                    @else
                                        <span class="bg-amber-100 text-amber-800 px-2 py-0.5 rounded font-semibold">⏳ Menunggu</span>
                                    @endif
                                </td>

                                <!-- Kolom Bukti Foto Bongkar (Mirip Bukti Kirim Shopee) -->
                                <td class="p-2.5 whitespace-nowrap">
                                    <div class="flex flex-col gap-1.5">
                                        @if($d->proof_photo)
                                            <button type="button"
                                                    onclick="openProofModal('{{ asset('storage/' . $d->proof_photo) }}', '{{ addslashes($d->customer_name) }}')"
                                                    class="inline-flex items-center gap-1.5 bg-emerald-50 border border-emerald-300 text-emerald-800 hover:bg-emerald-100 px-2 py-1 rounded font-semibold">
                                                <img src="{{ asset('storage/' . $d->proof_photo) }}" alt="Bukti" class="w-6 h-6 object-cover rounded">
                                                <span>Lihat Foto</span>
                                            </button>
                                        @endif

                                        <!-- Form Upload / Ganti Foto Bukti -->
                                        <form action="{{ route('delivery.proof', $d->id) }}" method="POST" enctype="multipart/form-data">
                                            @csrf
                                            <label class="cursor-pointer inline-flex items-center gap-1 bg-sky-50 border border-sky-300 text-sky-800 hover:bg-sky-100 px-2 py-1 rounded font-semibold">
                                                <span>📷 {{ $d->proof_photo ? 'Ganti Foto' : 'Upload Bukti' }}</span>
                                                <input type="file" name="proof_photo" accept="image/*" capture="environment" onchange="this.form.submit()" class="hidden">
                                            </label>
                                        </form>
                                    </div>
                                </td>

                                <td class="p-2.5 whitespace-nowrap">
                                    <div class="flex items-center gap-2">
                                        <form action="{{ route('delivery.status', $d->id) }}" method="POST">
                                            @csrf @method('PATCH')
                                            <select name="status" onchange="this.form.submit()" class="border rounded p-1 text-xs bg-white font-medium">
                                                <option value="pending" {{ $d->status === 'pending' ? 'selected' : '' }}>Menunggu</option>
                                                <option value="on_delivery" {{ $d->status === 'on_delivery' ? 'selected' : '' }}>Diantar</option>
                                                <option value="delivered" {{ $d->status === 'delivered' ? 'selected' : '' }}>Selesai</option>
                                            </select>
                                        </form>
                                        <form action="{{ route('delivery.destroy', $d->id) }}" method="POST" onsubmit="return confirm('Hapus jadwal pengiriman ini?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="6" class="p-4 text-center text-slate-400">Belum ada jadwal pengiriman pada kategori ini.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Popup Lihat Foto Bukti Bongkar -->
    <div id="proofModal" onclick="closeProofModal()" class="fixed inset-0 bg-black/75 hidden items-center justify-center z-50 p-4">
        <div onclick="event.stopPropagation()" class="bg-white rounded-xl max-w-lg w-full overflow-hidden shadow-2xl">
            <div class="flex justify-between items-center px-4 py-3 border-b bg-slate-50">
                <h3 class="font-bold text-sm text-slate-800" id="proofModalTitle">Bukti Bongkar Pengiriman</h3>
                <button type="button" onclick="closeProofModal()" class="text-slate-500 hover:text-red-600 font-bold text-lg leading-none">&times;</button>
            </div>
            <div class="p-4 bg-slate-900 flex justify-center">
                <img id="proofModalImg" src="" alt="Bukti Pengiriman" class="max-h-[70vh] rounded object-contain">
            </div>
        </div>
    </div>

    <script>
        function openProofModal(imageUrl, customerName) {
            document.getElementById('proofModalImg').src = imageUrl;
            document.getElementById('proofModalTitle').textContent = '📸 Bukti Bongkar — ' + customerName;
            const modal = document.getElementById('proofModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeProofModal() {
            const modal = document.getElementById('proofModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
    </script>
</body>
</html>