<?php

namespace App\Http\Controllers;

use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionItem;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class KasirController extends Controller
{
    public function index()
    {
        $products = Product::all();
        return view('kasir.dashboard', compact('products'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'paid' => 'required|numeric|min:0',
        ]);

        DB::transaction(function () use ($validated) {
            $product = Product::find($validated['product_id']);
            $subtotal = $product->price * $validated['quantity'];
            $total = $subtotal;

            $transaction = Transaction::create([
                'user_id' => Auth::id(),
                'transaction_date' => Carbon::now(),
                'total' => $total,
                'paid' => $validated['paid'],
                'change' => $validated['paid'] - $total,
            ]);

            TransactionItem::create([
                'transaction_id' => $transaction->id,
                'product_id' => $product->id,
                'quantity' => $validated['quantity'],
                'price' => $product->price,
                'subtotal' => $subtotal,
            ]);

            $product->decrement('stock', $validated['quantity']);
        });

        return back()->with('success', 'Transaksi berhasil disimpan!');
        return redirect()->route('kasir.struk', $transaction->id);
    }

    public function print($id)
    {
        $transaction = Transaction::with(['items.product', 'user'])->findOrFail($id);

        $pdf = Pdf::loadView('kasir.struk', compact('transaction'));
        return $pdf->stream('struk_transaksi_' . $transaction->id . '.pdf');
    }
}
