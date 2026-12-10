<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockLog;
use Illuminate\Http\Request;

class StockController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('stocks.view');
        $logs = StockLog::with('product')
            ->when($request->search, function ($query, $search) {
                $query->whereHas('product', function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('sku', 'like', "%{$search}%");
                });
            })
            ->when($request->type, function ($query, $type) {
                $query->where('type', $type);
            })
            ->when($request->from, function ($query, $from) {
                $query->whereDate('created_at', '>=', $from);
            })
            ->when($request->to, function ($query, $to) {
                $query->whereDate('created_at', '<=', $to);
            })
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('stocks.index', compact('logs'));
    }

    public function export(Request $request)
    {
        $this->authorize('stocks.export');
        $logs = StockLog::with('product')
            ->when($request->search, function ($query, $search) {
                $query->whereHas('product', function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('sku', 'like', "%{$search}%");
                });
            })
            ->when($request->type, function ($query, $type) {
                $query->where('type', $type);
            })
            ->when($request->from, function ($query, $from) {
                $query->whereDate('created_at', '>=', $from);
            })
            ->when($request->to, function ($query, $to) {
                $query->whereDate('created_at', '<=', $to);
            })
            ->latest()
            ->get();

        $filename = 'stock_logs_report_' . date('Y-m-d_His') . '.csv';

        return response()->streamDownload(function () use ($logs) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['ID', 'Tanggal', 'Produk', 'SKU', 'Tipe', 'Jumlah', 'Catatan']);

            foreach ($logs as $log) {
                fputcsv($handle, [
                    $log->id,
                    $log->created_at?->format('Y-m-d H:i:s'),
                    $log->product->name ?? '-',
                    $log->product->sku ?? '-',
                    $log->type,
                    $log->quantity,
                    $log->note ?? '',
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv',
        ]);
    }

    public function create()
    {
        $this->authorize('stocks.create');
        $products = Product::orderBy('name')->get();
        return view('stocks.transaction', compact('products'));
    }

    public function store(Request $request)
    {
        $this->authorize('stocks.create');
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'type' => 'required|in:IN,OUT',
            'quantity' => 'required|integer|min:1',
            'note' => 'nullable|string',
        ]);

        $product = Product::findOrFail($validated['product_id']);

        if ($validated['type'] === 'OUT' && $product->stock < $validated['quantity']) {
            return back()->withInput()->withErrors(['quantity' => 'Stok tidak mencukupi. Stok saat ini: ' . $product->stock . '.']);
        }

        if ($validated['type'] === 'IN') {
            $product->increment('stock', $validated['quantity']);
        } else {
            $product->decrement('stock', $validated['quantity']);
        }

        StockLog::create($validated);

        return redirect()->route('stocks.index')->with('success', 'Transaksi stok berhasil dicatat.');
    }

    public function createIn(Product $product)
    {
        $this->authorize('stocks.create');
        return view('stocks.create', ['product' => $product, 'type' => 'IN']);
    }

    public function storeIn(Request $request, Product $product)
    {
        $this->authorize('stocks.create');
        $validated = $request->validate([
            'quantity' => 'required|integer|min:1',
            'note' => 'nullable|string',
        ]);

        $product->increment('stock', $validated['quantity']);
        StockLog::create([
            'product_id' => $product->id,
            'type' => 'IN',
            'quantity' => $validated['quantity'],
            'note' => $validated['note'],
        ]);

        return redirect()->route('products.index')->with('success', 'Stok masuk berhasil dicatat.');
    }

    public function createOut(Product $product)
    {
        $this->authorize('stocks.create');
        return view('stocks.create', ['product' => $product, 'type' => 'OUT']);
    }

    public function storeOut(Request $request, Product $product)
    {
        $this->authorize('stocks.create');
        $validated = $request->validate([
            'quantity' => 'required|integer|min:1|max:' . $product->stock,
            'note' => 'nullable|string',
        ]);

        $product->decrement('stock', $validated['quantity']);
        StockLog::create([
            'product_id' => $product->id,
            'type' => 'OUT',
            'quantity' => $validated['quantity'],
            'note' => $validated['note'],
        ]);

        return redirect()->route('products.index')->with('success', 'Stok keluar berhasil dicatat.');
    }
}
