<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ $transaksi->code }}</title>
    <style>
        body {
            font-family: monospace;
            font-size: 12px;
            margin: 0;
            padding: 10px;
        }
        .center { text-align: center; }
        .bold { font-weight: bold; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        td { padding: 2px 0; }
        .line { border-top: 1px dashed #000; margin: 5px 0; }
        img { display: block; margin: 0 auto; }
    </style>
</head>
<body>
    <div class="center">
        <img src="{{ public_path('logo.png') }}" alt="Logo" width="60">
        <h3 class="bold">RB Busana</h3>
        <p>Jl. Ngawi barat No. 123 - Telp: 0812-3456-7890</p>
        <div class="line"></div>
        <p><strong>{{ $transaksi->code }}</strong><br>
        Tgl: {{ $transaksi->transaction_date }}<br>
        Kasir: {{ $transaksi->user->name }}</p>
        <div class="line"></div>
    </div>

    <table>
        @foreach ($transaksi->items as $item)
        <tr>
            <td>{{ $item->product->name }}</td>
            <td class="center">{{ $item->quantity }}x</td>
            <td style="text-align:right">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
        </tr>
        @endforeach
    </table>

    <div class="line"></div>
    <p><strong>Total:</strong> Rp {{ number_format($transaksi->total, 0, ',', '.') }}</p>
    <p><strong>Dibayar:</strong> Rp {{ number_format($transaksi->paid, 0, ',', '.') }}</p>
    <p><strong>Kembali:</strong> Rp {{ number_format($transaksi->change, 0, ',', '.') }}</p>
    <div class="line"></div>

    <div class="center" style="margin-top:8px;">
        <img src="data:image/png;base64,{{ $qrCode }}" width="80" alt="QR Code">
        <p>Scan untuk verifikasi transaksi</p>
        <div class="line"></div>
        <p>Terima kasih telah berbelanja!<br>
        Barang yang sudah dibeli tidak dapat dikembalikan.</p>
    </div>
</body>
</html>
