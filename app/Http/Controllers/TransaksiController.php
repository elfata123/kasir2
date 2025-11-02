<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionItem;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class TransaksiController extends Controller
{
    
    public function index()
    {
        $products = Product::all();
        return view('kasir.dashboard', compact('products'));
    }

    public function store(Request $request)
{
    $request->validate([
        'items' => 'required|array|min:1',
        'items.*.product_id' => 'required|exists:products,id',
        'items.*.quantity' => 'required|integer|min:1',
        'paid' => 'required|numeric|min:0',
    ]);

    DB::beginTransaction();
    try {
        $total = 0;

        foreach ($request->items as $item) {
            $product = Product::find($item['product_id']);
            if (!$product) continue;

            $subtotal = $product->price * $item['quantity'];
            $total += $subtotal;
        }

        $transaction = Transaction::create([
            'user_id' => Auth::id(),
            'transaction_date' => now(),
            'total' => $total,
            'paid' => $request->paid,
            'change' => $request->paid - $total,
        ]);

        foreach ($request->items as $item) {
            $product = Product::find($item['product_id']);
            if (!$product) continue;

            $subtotal = $product->price * $item['quantity'];

            $product->decrement('stock', $item['quantity']);

            TransactionItem::create([
                'transaction_id' => $transaction->id,
                'product_id' => $product->id,
                'quantity' => $item['quantity'],
                'price' => $product->price,
                'subtotal' => $subtotal,
            ]);
        }

        DB::commit();

        return redirect()
            ->route('kasir.riwayat')
            ->with('success', 'Transaksi berhasil disimpan!');
    } catch (\Exception $e) {
        DB::rollback();
        return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
    }
}

    public function riwayat()
    {
        $transaksi = Transaction::where('user_id', Auth::id())
            ->orderBy('transaction_date', 'desc')
            ->get();

        $totalHariIni = Transaction::where('user_id', Auth::id())
            ->whereDate('transaction_date', now())
            ->sum('total');

        return view('kasir.riwayat', compact('transaksi', 'totalHariIni'));
    }

    public function show($id)
    {
        $transaksi = Transaction::with('items.product')->findOrFail($id);
        return view('kasir.detail-transaksi', compact('transaksi'));
    }

    public function cetakStruk($id)
    {

    $transaksi = Transaction::with('items.product', 'user')->findOrFail($id);

    $qrCode = base64_encode(
        QrCode::format('png')->size(100)->generate($transaksi->code)
    );

    $pdf = Pdf::loadView('kasir.struk-premium', compact('transaksi', 'qrCode'))
        ->setPaper([0, 0, 250, 650], 'portrait');

    return $pdf->stream('struk_' . $transaksi->code . '.pdf');
    }
}
