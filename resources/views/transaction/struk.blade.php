<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Struk Pembayaran</title>
    <style>
        body {
            font-family: 'Courier New', Courier, monospace;
            font-size: 12px;
            margin: 0;
            padding: 10px;
        }
        .container {
            width: 100%;
            max-width: 300px;
            margin: 0 auto;
        }
        .header {
            text-align: center;
            margin-bottom: 15px;
        }
        .header h2 {
            margin: 0;
            font-size: 16px;
        }
        .divider {
            border-top: 1px dashed #000;
            margin: 8px 0;
        }
        .info-table, .item-table {
            width: 100%;
        }
        .text-right {
            text-align: right;
        }
        .footer {
            margin-top: 15px;
            text-align: center;
            font-size: 10px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>LAUNDRY Bagas</h2>
        </div>

        <div class="divider"></div>

        <table class="info-table">
            <tr>
                <td>ID Transaksi</td>
                <td>: #{{ $transaction->id }}</td>
            </tr>
            <tr>
                <td>Tanggal</td>
                <td>: {{ $transaction->created_at->format('d/m/Y H:i') }}</td>
            </tr>
            <tr>
                <td>Pelanggan</td>
                <td>: {{ $transaction->customer->namcu }}</td>
            </tr>
            <tr>
                <td>Status</td>
                <td>: <strong>{{ strtoupper($transaction->status) }}</strong></td>
            </tr>
        </table>

        <div class="divider"></div>

        <table class="item-table">
            <tr>
                <td colspan="2"><strong>{{ $transaction->service->namser }}</strong></td>
            </tr>
            <tr>
                <td>{{ $transaction->weight }} Kg</td>
                <td class="text-right">Rp {{ number_format($transaction->total_price, 0, ',', '.') }}</td>
            </tr>
        </table>

        <div class="divider"></div>

        <table class="item-table">
            <tr>
                <td><strong>TOTAL BAYAR</strong></td>
                <td class="text-right"><strong>Rp {{ number_format($transaction->total_price, 0, ',', '.') }}</strong></td>
            </tr>
        </table>

        <div class="divider"></div>

        <div class="footer">
            <p>Terima Kasih atas kepercayaan Anda.<br>Barang yang tidak diambil > 30 hari<br>bukan tanggung jawab kami.</p>
        </div>
    </div>
</body>
</html>
