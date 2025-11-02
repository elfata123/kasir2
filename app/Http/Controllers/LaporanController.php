<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $start = $request->input('start_date');
        $end = $request->input('end_date');

        $query = Transaction::with('user')
            ->orderBy('transaction_date', 'desc');

        if ($start && $end) {
            $query->whereBetween('transaction_date', [$start, $end]);
        }

        $transaksi = $query->get();
        $total = $transaksi->sum('total');

        return view('admin.laporan', compact('transaksi', 'total', 'start', 'end'));
    }

    public function cetakPdf(Request $request)
    {
        $start = $request->input('start_date');
        $end = $request->input('end_date');

        $query = Transaction::with('user')
            ->orderBy('transaction_date', 'desc');

        if ($start && $end) {
            $query->whereBetween('transaction_date', [$start, $end]);
        }

        $transaksi = $query->get();
        $total = $transaksi->sum('total');

        $pdf = Pdf::loadView('admin.laporan-pdf', compact('transaksi', 'total', 'start', 'end'))
            ->setPaper('A4', 'portrait');

        return $pdf->stream('laporan_penjualan.pdf');
    }
}
