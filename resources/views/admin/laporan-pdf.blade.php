<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Laporan Penjualan</title>
    <style>
        body {
            font-family: sans-serif;
            font-size: 12px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th,
        td {
            border: 1px solid #000;
            padding: 6px;
            text-align: left;
        }

        h2,
        h4 {
            text-align: center;
            margin: 0;
        }

        .total {
            text-align: right;
            font-weight: bold;
            margin-top: 10px;
        }
    </style>
</head>

<body>
    <h2>TOKO MAKMUR</h2>
    <h4>Laporan Penjualan</h4>
    <p>Periode: {{ $start ?? '-' }} s/d {{ $end ?? '-' }}</p>

    <table>
        <thead>
            <tr>
                <th>Kode</th>
                <th>Tanggal</th>
                <th>Kasir</th>
                <th>Total (Rp)</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($transaksi as $trx)
                <tr>
                    <td>{{ $trx->code }}</td>
                    <td>{{ $trx->transaction_date }}</td>
                    <td>{{ $trx->user->name }}</td>
                    <td style="text-align:right;">{{ number_format($trx->total, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <p class="total">Total Penjualan: Rp {{ number_format($total, 0, ',', '.') }}</p>
</body>

</html>
