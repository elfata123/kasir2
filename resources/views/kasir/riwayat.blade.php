@extends('kasir.layout.app')

@section('content')
<div class="p-6">
    <h2 class="text-xl font-semibold mb-4">Riwayat Transaksi Hari Ini</h2>

    <div class="bg-white p-4 rounded-lg shadow mb-4">
        <p class="text-gray-700 font-medium">
            💵 Total Penjualan Hari Ini:
            <span class="text-green-600 font-bold">
                Rp. {{ number_format($totalHariIni, 0, ',', '.') }}
            </span>
        </p>
    </div>

    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-3 mb-4 rounded">
            {{ session('success') }}
        </div>
    @endif

    <table class="w-full bg-white shadow rounded-lg">
        <thead class="bg-gray-100">
            <tr>
                <th class="p-2">No</th>
                <th class="p-2">Tanggal</th>
                <th class="p-2">Total</th>
                <th class="p-2">Dibayar</th>
                <th class="p-2">Kembalian</th>
                <th class="p-2">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($transaksi as $t)
            <tr class="border-b text-center">
                <td class="p-2">{{ $loop->iteration }}</td>
                <td class="p-2">{{ $t->transaction_date }}</td>
                <td class="p-2">Rp. {{ number_format($t->total, 0, ',', '.') }}</td>
                <td class="p-2">Rp. {{ number_format($t->paid, 0, ',', '.') }}</td>
                <td class="p-2">Rp. {{ number_format($t->change, 0, ',', '.') }}</td>
                <td class="p-2">
                    <a href="{{ route('kasir.riwayat.show', $t->id) }}" class="text-blue-600 hover:underline">Detail</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
