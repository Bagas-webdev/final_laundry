<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Report Transaction</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            color: #333;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #000;
            padding-bottom: 10px;
        }
        .header h1 {
            margin: 0;
            font-size: 20px;
            text-transform: uppercase;
        }
        .header p {
            margin: 5px 0 0 0;
            font-size: 12px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        th, td {
            border: 1px solid #999;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f4f4f4;
            text-align: center;
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .font-bold { font-weight: bold; }
        .grand-total {
            background-color: #e0e0e0;
            font-size: 14px;
        }
    </style>
</head>
<body>

    <div class="header">
        <h1>Report Transaction</h1>
        <p>printed date and time: {{ date('d F Y H:i') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 5%">No</th>
                <th style="width: 12%">Date</th>
                <th style="width: 20%">Name Customer</th>
                <th style="width: 20%">Name Service</th>
                <th style="width: 13%">Status</th>
                <th style="width: 15%">Total Price</th>
            </tr>
        </thead>
        <tbody>
            @forelse($transactions as $key => $trx)
            <tr>
                <td class="text-center">{{ $key + 1 }}</td>
                <td class="text-center">{{ $trx->created_at->format('d/m/Y') }}</td>
                <td>{{ $trx->customer->namcu }}</td>
                <td>{{ $trx->service->namser }} ({{ $trx->weight }} Kg)</td>
                <td class="text-center">{{ strtoupper($trx->status) }}</td>
                <td class="text-right">
                    Rp {{ number_format($trx->total_price, 0, ',', '.') }}
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="text-center">Belum ada data transaksi.</td>
            </tr>
            @endforelse
        </tbody>
        <tfoot>
            {{-- BARIS GRAND TOTAL --}}
            <tr class="grand-total font-bold">
                <td colspan="5" class="text-right" style="padding: 10px;">TOTAL KESELURUHAN PENDAPATAN TRANSAKSI :</td>
                <td class="text-right" style="padding: 10px;">Rp {{ number_format($grandTotal, 0, ',', '.') }}</td>
            </tr>
        </tfoot>
    </table>

    <br><br>
    <table style="border: none; width: 100%;">
        <tr style="border: none;">
            <td style="border: none; width: 70%;"></td>
            <td style="border: none; width: 30%; text-align: center;">
                <p>Mengetahui,</p>
                <br><br><br><br>
                <p><strong>( Administrator )</strong></p>
            </td>
        </tr>
    </table>

</body>
</html>
