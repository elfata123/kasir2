@extends('kasir.layout.app')

@section('content')
<div class="p-6">
    <h2 class="text-xl font-semibold mb-4">Detail Transaksi #{{ $transaksi->id }}</h2>

    <div class="bg-white p-4 rounded-lg shadow mb-4">
        <p><strong>Tanggal:</strong> {{ $transaksi->transaction_date }}</p>
        <p><strong>Total:</strong> Rp. {{ number_format($transaksi->total, 0, ',', '.') }}</p>
        <p><strong>Dibayar:</strong> Rp. {{ number_format($transaksi->paid, 0, ',', '.') }}</p>
        <p><strong>Kembalian:</strong> Rp. {{ number_format($transaksi->change, 0, ',', '.') }}</p>
    </div>

    <h3 class="text-lg font-semibold mb-2">Item Transaksi:</h3>
    <table class="w-full bg-white shadow rounded-lg">
        <thead class="bg-gray-100">
            <tr>
                <th class="p-2">Produk</th>
                <th class="p-2">Qty</th>
                <th class="p-2">Harga</th>
                <th class="p-2">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($transaksi->items as $item)
            <tr class="border-b text-center">
                <td class="p-2">{{ $item->product->name }}</td>
                <td class="p-2">{{ $item->quantity }}</td>
                <td class="p-2">Rp. {{ number_format($item->price, 0, ',', '.') }}</td>
                <td class="p-2">Rp. {{ number_format($item->subtotal, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="mt-4">
        <a href="{{ route('kasir.riwayat') }}" class="text-sm text-gray-600 hover:underline">← Kembali ke Riwayat</a>
    </div>
    
    <div class="mt-4 flex items-center justify-between">
    <a href="{{ route('kasir.riwayat') }}" class="text-sm text-gray-600 hover:underline">← Kembali ke Riwayat</a>
    <a href="{{ route('kasir.riwayat.cetak', $transaksi->id) }}" target="_blank"
       class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
       🧾 Cetak Struk
    </a>
</div>

</div>
@endsection
