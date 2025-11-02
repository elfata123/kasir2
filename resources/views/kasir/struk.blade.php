<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Struk Transaksi #{{ $transaksi->id }}</title>
    <style>
        body {
            font-family: sans-serif;
            font-size: 12px;
            margin: 0;
            padding: 10px;
        }

        .center {
            text-align: center;
        }

        .bold {
            font-weight: bold;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        td {
            padding: 3px 0;
        }

        .total {
            border-top: 1px dashed #000;
            border-bottom: 1px dashed #000;
            margin-top: 5px;
            padding: 5px 0;
        }
    </style>
</head>

<body>
    <div class="center">
        <h3 class="bold">TOKO MAKMUR</h3>
        <p>Jl. Contoh No. 123<br>Telp. 0812-3456-7890</p>
        <p>--------------------------------</p>
        <p><strong>Tanggal:</strong> {{ $transaksi->transaction_date }}</p>
        <p><strong>Kasir:</strong> {{ $transaksi->user->name }}</p>
        <p>--------------------------------</p>
    </div>

    <table>
        @foreach ($transaksi->items as $item)
            <tr>
                <td>{{ $item->product->name }}</td>
                <td class="center">{{ $item->quantity }}x</td>
                <td class="right">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
            </tr>
        @endforeach
    </table>

    <div class="total">
        <p><strong>Total:</strong> Rp {{ number_format($transaksi->total, 0, ',', '.') }}</p>
        <p><strong>Bayar:</strong> Rp {{ number_format($transaksi->paid, 0, ',', '.') }}</p>
        <p><strong>Kembali:</strong> Rp {{ number_format($transaksi->change, 0, ',', '.') }}</p>
    </div>

    <div class="center" style="margin-top:10px;">
        <p>Terima kasih telah berbelanja!</p>
        <p>Barang yang sudah dibeli tidak dapat dikembalikan.</p>
    </div>
</body>

</html>

<script>
    window.print();
</script>
