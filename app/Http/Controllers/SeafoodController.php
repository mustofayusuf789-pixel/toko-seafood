<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use App\Models\Expense;
use App\Models\Delivery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class SeafoodController extends Controller
{
    // Helper: Tolak jika yang akses bukan admin
    private function ensureAdmin()
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Akses ditolak. Halaman/aksi ini khusus Admin.');
        }
    }

    // 1. Halaman Katalog untuk Pembeli
    public function catalog()
    {
        $products = Product::where('stock_kg', '>', 0)
            ->orderBy('name')
            ->get();

        return view('catalog', compact('products'));
    }

    // 2. Halaman Dashboard Kasir & Keuangan (/admin) - KHUSUS ADMIN
    public function dashboard(Request $request)
    {
        if (Auth::user()->role !== 'admin') {
            return redirect()->route('deliveries.index');
        }

        $period = $request->input('period', 'daily');
        $date = $request->input('date', date('Y-m-d'));
        $month = $request->input('month', date('Y-m'));

        $products = Product::orderBy('name')->get();

        $salesQuery = Sale::with('product');
        $expensesQuery = Expense::with('product');

        if ($period === 'monthly') {
            $parsedMonth = Carbon::parse($month . '-01');
            $salesQuery->whereYear('sale_date', $parsedMonth->year)
                       ->whereMonth('sale_date', $parsedMonth->month);
            $expensesQuery->whereYear('expense_date', $parsedMonth->year)
                          ->whereMonth('expense_date', $parsedMonth->month);
            $periodLabel = 'Bulan ' . $parsedMonth->translatedFormat('F Y');
        } else {
            $salesQuery->whereDate('sale_date', $date);
            $expensesQuery->whereDate('expense_date', $date);
            $periodLabel = 'Tanggal ' . Carbon::parse($date)->format('d-m-Y');
        }

        $sales = $salesQuery->latest('sale_date')->latest('id')->get();
        $expenses = $expensesQuery->latest('expense_date')->latest('id')->get();

        $activeDeliveriesCount = Delivery::whereIn('status', ['pending', 'on_delivery'])->count();

        $totalIncome = $sales->sum('total_price');
        $totalExpense = $expenses->sum('amount');
        $netProfit = $totalIncome - $totalExpense;
        $totalSoldKg = $sales->sum('qty_kg');
        $profitMargin = $totalIncome > 0 ? ($netProfit / $totalIncome) * 100 : 0;

        $topProducts = $sales->groupBy('product_id')->map(function ($rows) {
            return [
                'name' => $rows->first()->product->name ?? 'Produk Dihapus',
                'total_kg' => $rows->sum('qty_kg'),
                'total_omzet' => $rows->sum('total_price'),
                'trx_count' => $rows->count(),
            ];
        })->sortByDesc('total_omzet')->values();

        $expenseByCategory = $expenses->groupBy('category')->map(function ($rows, $cat) {
            return [
                'category' => $cat,
                'total_amount' => $rows->sum('amount'),
                'trx_count' => $rows->count(),
            ];
        })->sortByDesc('total_amount')->values();

        $totalInventoryValue = $products->sum(fn($p) => $p->stock_kg * $p->price_per_kg);

        return view('dashboard', compact(
            'products',
            'sales',
            'expenses',
            'activeDeliveriesCount',
            'period',
            'date',
            'month',
            'periodLabel',
            'totalIncome',
            'totalExpense',
            'netProfit',
            'profitMargin',
            'totalSoldKg',
            'topProducts',
            'expenseByCategory',
            'totalInventoryValue'
        ));
    }

    // 3. Halaman Pengiriman (/admin/pengiriman) - ADMIN & DRIVER (Dibatasi sesuai Role)
    public function deliveriesPage(Request $request)
    {
        $statusFilter = $request->input('status', 'all');

        $query = Delivery::query();
        if ($statusFilter !== 'all') {
            $query->where('status', $statusFilter);
        }

        $deliveries = $query->orderByRaw("FIELD(status, 'on_delivery', 'pending', 'delivered')")
            ->orderBy('delivery_date')
            ->orderBy('delivery_time')
            ->get();

        $pendingCount = Delivery::where('status', 'pending')->count();
        $onDeliveryCount = Delivery::where('status', 'on_delivery')->count();
        $deliveredCount = Delivery::where('status', 'delivered')->count();
        $activeDeliveriesCount = $pendingCount + $onDeliveryCount;

        return view('deliveries', compact(
            'deliveries',
            'statusFilter',
            'pendingCount',
            'onDeliveryCount',
            'deliveredCount',
            'activeDeliveriesCount'
        ));
    }

    // 4. Export Laporan Keuangan Berdesain Rapi untuk Bos (.xls) - KHUSUS ADMIN
    public function exportReport(Request $request)
    {
        $this->ensureAdmin();

        $period = $request->input('period', 'daily');
        $date = $request->input('date', date('Y-m-d'));
        $month = $request->input('month', date('Y-m'));

        $salesQuery = Sale::with('product');
        $expensesQuery = Expense::with('product');

        if ($period === 'monthly') {
            $parsedMonth = Carbon::parse($month . '-01');
            $salesQuery->whereYear('sale_date', $parsedMonth->year)->whereMonth('sale_date', $parsedMonth->month);
            $expensesQuery->whereYear('expense_date', $parsedMonth->year)->whereMonth('expense_date', $parsedMonth->month);
            $fileName = "Laporan_Keuangan_MuaraAngke_{$month}.xls";
            $judul = "LAPORAN KEUANGAN BULANAN (" . strtoupper($parsedMonth->translatedFormat('F Y')) . ")";
        } else {
            $salesQuery->whereDate('sale_date', $date);
            $expensesQuery->whereDate('expense_date', $date);
            $fileName = "Laporan_Keuangan_MuaraAngke_{$date}.xls";
            $judul = "LAPORAN KEUANGAN HARIAN (" . Carbon::parse($date)->format('d/m/Y') . ")";
        }

        $sales = $salesQuery->orderBy('sale_date')->get();
        $expenses = $expensesQuery->orderBy('expense_date')->get();

        $totalIncome = $sales->sum('total_price');
        $totalExpense = $expenses->sum('amount');
        $netProfit = $totalIncome - $totalExpense;
        $totalSoldKg = $sales->sum('qty_kg');

        $rekapProduk = $sales->groupBy('product_id')->map(function ($rows) {
            return [
                'name' => $rows->first()->product->name ?? 'Produk Dihapus',
                'kg' => $rows->sum('qty_kg'),
                'omzet' => $rows->sum('total_price'),
            ];
        })->sortByDesc('omzet');

        $arusKas = collect();
        foreach ($sales as $s) {
            $arusKas->push([
                'tanggal' => $s->sale_date,
                'jenis' => 'PEMASUKAN',
                'keterangan' => ($s->product->name ?? 'Ikan') . ' — Pembeli: ' . $s->customer_name,
                'berat' => number_format($s->qty_kg, 1, ',', '.') . ' Kg',
                'masuk' => $s->total_price,
                'keluar' => 0,
            ]);
        }
        foreach ($expenses as $e) {
            $infoRestock = $e->restock_kg ? ' (+' . number_format($e->restock_kg, 1, ',', '.') . ' Kg)' : '';
            $arusKas->push([
                'tanggal' => $e->expense_date,
                'jenis' => 'PENGELUARAN',
                'keterangan' => '[' . $e->category . '] ' . $e->description . $infoRestock,
                'berat' => $e->restock_kg ? number_format($e->restock_kg, 1, ',', '.') . ' Kg' : '-',
                'masuk' => 0,
                'keluar' => $e->amount,
            ]);
        }
        $arusKas = $arusKas->sortBy('tanggal')->values();

        $html = '
        <html xmlns:x="urn:schemas-microsoft-com:office:excel">
        <head>
            <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
            <style>
                body { font-family: Calibri, Arial, sans-serif; font-size: 11pt; }
                table { border-collapse: collapse; width: 100%; }
                th, td { border: 1px solid #94a3b8; padding: 7px 10px; }
                .title { font-size: 15pt; font-weight: bold; color: #0c4a6e; border: none; padding: 4px 0; }
                .subtitle { font-size: 10pt; color: #475569; border: none; padding: 0 0 12px 0; }
                .sec-head { background-color: #0c4a6e; color: #ffffff; font-weight: bold; text-align: left; }
                .th-col { background-color: #e2e8f0; font-weight: bold; color: #1e293b; text-align: center; }
                .num { text-align: right; mso-number-format:"\#\,\#\#0"; }
                .center { text-align: center; }
                .masuk { color: #047857; font-weight: bold; }
                .keluar { color: #be123c; font-weight: bold; }
                .total-row { background-color: #f1f5f9; font-weight: bold; }
                .profit-box { background-color: ' . ($netProfit >= 0 ? '#dcfce7' : '#fee2e2') . '; color: ' . ($netProfit >= 0 ? '#166534' : '#991b1b') . '; font-weight: bold; font-size: 12pt; }
            </style>
        </head>
        <body>
            <table>
                <tr><td colspan="6" class="title">' . $judul . '</td></tr>
                <tr><td colspan="6" class="subtitle">Pusat Grosir & Eceran Seafood / Ikan Asin — Pelabuhan Perikanan Muara Angke, Jakarta Utara</td></tr>
            </table>

            <table style="width: 60%; margin-bottom: 18px;">
                <tr><th colspan="2" class="sec-head">1. RINGKASAN KEUANGAN</th></tr>
                <tr>
                    <td><strong>Total Pemasukan (Omzet Penjualan)</strong></td>
                    <td class="num masuk">Rp ' . number_format($totalIncome, 0, ',', '.') . '</td>
                </tr>
                <tr>
                    <td><strong>Total Pengeluaran (Kulakan & Operasional)</strong></td>
                    <td class="num keluar">Rp ' . number_format($totalExpense, 0, ',', '.') . '</td>
                </tr>
                <tr class="profit-box">
                    <td><strong>' . ($netProfit >= 0 ? 'LABA BERSIH (UNTUNG)' : 'RUGI BERSIH') . '</strong></td>
                    <td class="num">Rp ' . number_format($netProfit, 0, ',', '.') . '</td>
                </tr>
                <tr>
                    <td>Total Volume Ikan Terjual</td>
                    <td class="num">' . number_format($totalSoldKg, 1, ',', '.') . ' Kg (' . number_format($totalSoldKg / 1000, 2, ',', '.') . ' Ton)</td>
                </tr>
            </table>

            <br>

            <table style="width: 60%; margin-bottom: 18px;">
                <tr><th colspan="3" class="sec-head">2. REKAP PENJUALAN PER JENIS IKAN</th></tr>
                <tr>
                    <th class="th-col">Nama Ikan / Seafood</th>
                    <th class="th-col">Total Berat Terjual</th>
                    <th class="th-col">Total Omzet</th>
                </tr>';

        foreach ($rekapProduk as $rp) {
            $html .= '
                <tr>
                    <td>' . htmlspecialchars($rp['name']) . '</td>
                    <td class="center">' . number_format($rp['kg'], 1, ',', '.') . ' Kg</td>
                    <td class="num">Rp ' . number_format($rp['omzet'], 0, ',', '.') . '</td>
                </tr>';
        }

        $html .= '
                <tr class="total-row">
                    <td>TOTAL PENJUALAN</td>
                    <td class="center">' . number_format($totalSoldKg, 1, ',', '.') . ' Kg</td>
                    <td class="num">Rp ' . number_format($totalIncome, 0, ',', '.') . '</td>
                </tr>
            </table>

            <br>

            <table>
                <tr><th colspan="6" class="sec-head">3. RINCIAN BUKU KAS HARIAN (MASUK & KELUAR)</th></tr>
                <tr>
                    <th class="th-col">Tanggal</th>
                    <th class="th-col">Jenis</th>
                    <th class="th-col">Keterangan Transaksi</th>
                    <th class="th-col">Berat</th>
                    <th class="th-col">Uang Masuk (Rp)</th>
                    <th class="th-col">Uang Keluar (Rp)</th>
                </tr>';

        foreach ($arusKas as $row) {
            $badgeClass = $row['jenis'] === 'PEMASUKAN' ? 'masuk' : 'keluar';
            $html .= '
                <tr>
                    <td class="center">' . Carbon::parse($row['tanggal'])->format('d/m/Y') . '</td>
                    <td class="center ' . $badgeClass . '">' . $row['jenis'] . '</td>
                    <td>' . htmlspecialchars($row['keterangan']) . '</td>
                    <td class="center">' . $row['berat'] . '</td>
                    <td class="num masuk">' . ($row['masuk'] > 0 ? 'Rp ' . number_format($row['masuk'], 0, ',', '.') : '-') . '</td>
                    <td class="num keluar">' . ($row['keluar'] > 0 ? 'Rp ' . number_format($row['keluar'], 0, ',', '.') : '-') . '</td>
                </tr>';
        }

        $html .= '
                <tr class="total-row">
                    <td colspan="4" style="text-align: right;">TOTAL KESELURUHAN</td>
                    <td class="num masuk">Rp ' . number_format($totalIncome, 0, ',', '.') . '</td>
                    <td class="num keluar">Rp ' . number_format($totalExpense, 0, ',', '.') . '</td>
                </tr>
            </table>
        </body>
        </html>';

        return response($html, 200, [
            'Content-Type' => 'application/vnd.ms-excel; charset=utf-8',
            'Content-Disposition' => "attachment; filename=\"{$fileName}\"",
            'Cache-Control' => 'max-age=0',
        ]);
    }

    // 5. Tambah Jadwal Pengiriman Barang - KHUSUS ADMIN
    public function storeDelivery(Request $request)
    {
        $this->ensureAdmin();

        $validated = $request->validate([
            'customer_name' => 'required|string|max:255',
            'destination' => 'required|string|max:255',
            'contact_phone' => 'nullable|string|max:30',
            'items_summary' => 'required|string|max:255',
            'delivery_date' => 'required|date',
            'delivery_time' => 'nullable|string|max:50',
            'driver_info' => 'nullable|string|max:255',
        ]);

        Delivery::create($validated);

        return back()->with('success', 'Jadwal pengiriman barang berhasil ditambahkan!');
    }

    // 6. Update Status Pengiriman Manual - KHUSUS ADMIN
    public function updateDeliveryStatus(Request $request, $id)
    {
        $this->ensureAdmin();

        $request->validate([
            'status' => 'required|in:pending,on_delivery,delivered',
        ]);

        $delivery = Delivery::findOrFail($id);
        $delivery->update(['status' => $request->status]);

        return back()->with('success', "Status pengiriman ke {$delivery->customer_name} diperbarui!");
    }

    // 7. Upload Foto Bukti Bongkar - BOLEH ADMIN & DRIVER
    public function uploadDeliveryProof(Request $request, $id)
    {
        $request->validate([
            'proof_photo' => 'required|image|mimes:jpeg,png,jpg,webp|max:5120',
        ]);

        $delivery = Delivery::findOrFail($id);

        if ($delivery->proof_photo && Storage::disk('public')->exists($delivery->proof_photo)) {
            Storage::disk('public')->delete($delivery->proof_photo);
        }

        $path = $request->file('proof_photo')->store('delivery-proofs', 'public');

        $delivery->update([
            'proof_photo' => $path,
            'status' => 'delivered',
        ]);

        return back()->with('success', "Foto bukti bongkar untuk {$delivery->customer_name} berhasil diupload!");
    }

    // 8. Hapus Jadwal Pengiriman - KHUSUS ADMIN
    public function destroyDelivery($id)
    {
        $this->ensureAdmin();

        $delivery = Delivery::findOrFail($id);

        if ($delivery->proof_photo && Storage::disk('public')->exists($delivery->proof_photo)) {
            Storage::disk('public')->delete($delivery->proof_photo);
        }

        $delivery->delete();
        return back()->with('success', 'Jadwal pengiriman berhasil dihapus.');
    }

    // 9. Update Stok & Harga Produk - KHUSUS ADMIN
    public function updateStock(Request $request)
    {
        $this->ensureAdmin();

        $request->validate([
            'product_id' => 'required|exists:products,id',
            'action_type' => 'required|in:add,set',
            'qty' => 'nullable|numeric|min:0',
            'unit' => 'required|in:ton,kg',
            'new_price' => 'nullable|numeric|min:0',
        ]);

        $product = Product::findOrFail($request->product_id);
        $messages = [];

        if ($request->filled('qty')) {
            $qtyKg = $request->unit === 'ton'
                ? (float) $request->qty * 1000
                : (float) $request->qty;

            if ($request->action_type === 'add') {
                $product->increment('stock_kg', $qtyKg);
                $messages[] = "Stok ditambah +" . number_format($qtyKg, 1) . " Kg";
            } else {
                $product->update(['stock_kg' => $qtyKg]);
                $messages[] = "Stok diset menjadi " . number_format($qtyKg, 1) . " Kg";
            }
        }

        if ($request->filled('new_price')) {
            $product->update(['price_per_kg' => (float) $request->new_price]);
            $messages[] = "Harga diperbarui ke Rp " . number_format($request->new_price, 0, ',', '.') . "/Kg";
        }

        if (empty($messages)) {
            return back()->with('error', 'Isi jumlah stok atau harga baru terlebih dahulu.');
        }

        return back()->with('success', "{$product->name}: " . implode(' & ', $messages) . ".");
    }

    // 10. Hapus Produk Master - KHUSUS ADMIN
    public function destroyProduct($id)
    {
        $this->ensureAdmin();

        $product = Product::findOrFail($id);

        if (Sale::where('product_id', $id)->exists() || Expense::where('product_id', $id)->exists()) {
            return back()->with('error', "Produk {$product->name} tidak bisa dihapus karena sudah memiliki riwayat transaksi keuangan.");
        }

        $product->delete();
        return back()->with('success', "Produk {$product->name} berhasil dihapus dari daftar.");
    }

    // 11. Input Penjualan Cepat - KHUSUS ADMIN
    public function storeSale(Request $request)
    {
        $this->ensureAdmin();

        $request->validate([
            'product_id' => 'required|exists:products,id',
            'qty' => 'required|numeric|min:0.01',
            'unit' => 'required|in:ton,kg,gram',
            'sale_date' => 'required|date',
            'customer_name' => 'nullable|string|max:255',
            'custom_total_price' => 'nullable|numeric|min:0',
        ]);

        $qtyKg = match ($request->unit) {
            'ton' => (float) $request->qty * 1000,
            'gram' => (float) $request->qty / 1000,
            default => (float) $request->qty,
        };

        try {
            DB::transaction(function () use ($request, $qtyKg) {
                $product = Product::lockForUpdate()->findOrFail($request->product_id);

                if ($product->stock_kg < $qtyKg) {
                    throw new \Exception("Stok {$product->name} tidak cukup! Sisa stok: " . number_format($product->stock_kg, 2) . " Kg.");
                }

                $totalPrice = $request->filled('custom_total_price')
                    ? (float) $request->custom_total_price
                    : ($qtyKg * (float) $product->price_per_kg);

                Sale::create([
                    'product_id' => $product->id,
                    'customer_name' => $request->customer_name ?: 'Penjualan Lapak / Grosir',
                    'qty_kg' => $qtyKg,
                    'total_price' => $totalPrice,
                    'source' => $request->source ?? 'kasir_manual',
                    'sale_date' => $request->sale_date,
                ]);

                $product->decrement('stock_kg', $qtyKg);
            });
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', "Penjualan {$qtyKg} Kg tercatat & stok otomatis terpotong!");
    }

    // 12. Input Pengeluaran + Auto-Restock - KHUSUS ADMIN
    public function storeExpense(Request $request)
    {
        $this->ensureAdmin();

        $request->validate([
            'category' => 'required|string|max:255',
            'description' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'expense_date' => 'required|date',
            'product_id' => 'nullable|exists:products,id',
            'restock_qty' => 'nullable|numeric|min:0.01',
            'restock_unit' => 'nullable|in:ton,kg',
        ]);

        DB::transaction(function () use ($request) {
            $restockKg = 0;

            if ($request->filled('product_id') && $request->filled('restock_qty')) {
                $restockKg = $request->restock_unit === 'ton'
                    ? (float) $request->restock_qty * 1000
                    : (float) $request->restock_qty;

                $product = Product::lockForUpdate()->findOrFail($request->product_id);
                $product->increment('stock_kg', $restockKg);
            }

            Expense::create([
                'category' => $request->category,
                'description' => $request->description,
                'amount' => $request->amount,
                'product_id' => $request->product_id ?: null,
                'restock_kg' => $restockKg > 0 ? $restockKg : null,
                'expense_date' => $request->expense_date,
            ]);
        });

        return back()->with('success', 'Pengeluaran berhasil dicatat!');
    }

    // 13. Hapus Transaksi Penjualan - KHUSUS ADMIN
    public function destroySale($id)
    {
        $this->ensureAdmin();

        DB::transaction(function () use ($id) {
            $sale = Sale::findOrFail($id);
            Product::where('id', $sale->product_id)->increment('stock_kg', $sale->qty_kg);
            $sale->delete();
        });

        return back()->with('success', 'Data penjualan dihapus & stok otomatis dikembalikan.');
    }

    // 14. Hapus Pengeluaran - KHUSUS ADMIN
    public function destroyExpense($id)
    {
        $this->ensureAdmin();

        DB::transaction(function () use ($id) {
            $expense = Expense::findOrFail($id);
            if ($expense->product_id && $expense->restock_kg > 0) {
                Product::where('id', $expense->product_id)->decrement('stock_kg', $expense->restock_kg);
            }
            $expense->delete();
        });

        return back()->with('success', 'Data pengeluaran berhasil dihapus.');
    }
}