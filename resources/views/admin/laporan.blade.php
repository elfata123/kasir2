@extends('admin.layout.app')

@section('content')
<div class="container p-4">
    <h1 class="text-2xl font-bold mb-4">📊 Laporan Penjualan</h1>

    <form method="GET" class="mb-4 flex gap-2">
        <input type="date" name="start_date" value="{{ $start }}" class="border rounded p-2">
        <input type="date" name="end_date" value="{{ $end }}" class="border rounded p-2">
        <button class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Filter</button>
        <a href="{{ route('admin.laporan') }}" class="bg-gray-400 text-white px-4 py-2 rounded hover:bg-gray-500">Reset</a>
        <a href="{{ route('admin.laporan.cetak', ['start_date' => $start, 'end_date' => $end]) }}" target="_blank"
           class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">🧾 Cetak PDF</a>
    </form>

    <table class="w-full border text-sm">
        <thead class="bg-gray-100">
            <tr>
                <th class="border px-3 py-2">Kode</th>
                <th class="border px-3 py-2">Tanggal</th>
                <th class="border px-3 py-2">Kasir</th>
                <th class="border px-3 py-2 text-right">Total</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($transaksi as $trx)
            <tr>
                <td class="border px-3 py-2">{{ $trx->code }}</td>
                <td class="border px-3 py-2">{{ $trx->transaction_date }}</td>
                <td class="border px-3 py-2">{{ $trx->user->name }}</td>
                <td class="border px-3 py-2 text-right">Rp {{ number_format($trx->total, 0, ',', '.') }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="text-center py-4">Tidak ada transaksi</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="mt-4 font-bold text-right">
        Total Penjualan: Rp {{ number_format($total, 0, ',', '.') }}
    </div>

    <div class="mt-8">
        <canvas id="chartPenjualan"></canvas>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('chartPenjualan');
const chart = new Chart(ctx, {
    type: 'bar',
    data: {
        labels: {!! json_encode($transaksi->pluck('code')) !!},
        datasets: [{
            label: 'Total Penjualan (Rp)',
            data: {!! json_encode($transaksi->pluck('total')) !!},
            borderWidth: 1
        }]
    },
    options: {
        scales: { y: { beginAtZero: true } }
    }
});
</script>
@endsection
