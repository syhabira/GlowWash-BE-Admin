<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Pembayaran - {{ $transaction->invoice_code }}</title>
    <style>
        body {
            font-family: 'Courier New', Courier, monospace;
            color: #000;
            background: #fff;
            margin: 0;
            padding: 20px;
            font-size: 14px;
            line-height: 1.4;
        }
        .receipt-container {
            max-width: 380px;
            margin: 0 auto;
            border: 1px dashed #ccc;
            padding: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
        }
        .header h1 {
            margin: 0;
            font-size: 22px;
            font-weight: bold;
            letter-spacing: 1px;
        }
        .header p {
            margin: 5px 0 0 0;
            font-size: 12px;
            color: #555;
        }
        .divider {
            border-top: 1px dashed #000;
            margin: 15px 0;
        }
        .info-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 5px;
            font-size: 13px;
        }
        .info-label {
            font-weight: bold;
        }
        .details-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
            font-size: 13px;
        }
        .details-table th, .details-table td {
            text-align: left;
            padding: 4px 0;
        }
        .details-table th {
            border-bottom: 1px dashed #000;
            font-weight: bold;
        }
        .details-table td.amount {
            text-align: right;
        }
        .details-table th.amount {
            text-align: right;
        }
        .total-section {
            margin-top: 15px;
            font-size: 14px;
        }
        .total-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 5px;
            font-weight: bold;
        }
        .total-row.grand-total {
            font-size: 16px;
            border-top: 1px dashed #000;
            padding-top: 8px;
            margin-top: 8px;
        }
        .footer {
            text-align: center;
            margin-top: 30px;
            font-size: 11px;
        }
        .footer p {
            margin: 5px 0 0 0;
        }
        .print-btn-container {
            text-align: center;
            margin-top: 20px;
        }
        .print-btn {
            background-color: #000;
            color: #fff;
            border: none;
            padding: 8px 16px;
            font-family: inherit;
            font-weight: bold;
            cursor: pointer;
            border-radius: 4px;
            transition: opacity 0.2s;
        }
        .print-btn:hover {
            opacity: 0.8;
        }

        @media print {
            .print-btn-container {
                display: none;
            }
            body {
                padding: 0;
                background: none;
            }
            .receipt-container {
                border: none;
                max-width: 100%;
                padding: 0;
            }
        }
    </style>
</head>
<body>

<div class="receipt-container">
    <div class="header">
        <h1>GlowWash</h1>
        <p>Ecosystem POS Laundry Modern</p>
        <p>Telp: +62 812-3456-7890</p>
    </div>

    <div class="divider"></div>

    <div class="info-row">
        <span class="info-label">No. Invoice:</span>
        <span>{{ $transaction->invoice_code }}</span>
    </div>
    <div class="info-row">
        <span class="info-label">Tanggal:</span>
        <span>{{ $transaction->created_at->format('d/m/Y H:i') }}</span>
    </div>
    <div class="info-row">
        <span class="info-label">Kasir:</span>
        <span>{{ $transaction->admin->name ?? 'Admin' }}</span>
    </div>

    <div class="divider"></div>

    <div class="info-row">
        <span class="info-label">Pelanggan:</span>
        <span>{{ $transaction->customer->user->name ?? '-' }}</span>
    </div>
    <div class="info-row">
        <span class="info-label">Telepon:</span>
        <span>{{ $transaction->customer->phone ?? '-' }}</span>
    </div>
    <div class="info-row" style="align-items: flex-start;">
        <span class="info-label">Alamat:</span>
        <span style="max-width: 200px; text-align: right; word-wrap: break-word;">{{ $transaction->customer->address ?? '-' }}</span>
    </div>

    <div class="divider"></div>

    <table class="details-table">
        <thead>
            <tr>
                <th>Layanan</th>
                <th style="text-align: center;">Jumlah</th>
                <th class="amount">Harga</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>{{ $transaction->service->service_name ?? 'Layanan' }}</td>
                <td style="text-align: center;">{{ number_format($transaction->service_unit, 2) }} {{ $transaction->service->unit ?? 'Kg' }}</td>
                <td class="amount">Rp {{ number_format($transaction->service->price ?? 0, 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>

    <div class="divider"></div>

    <div class="total-section">
        <div class="total-row">
            <span>Metode Bayar:</span>
            <span>{{ $transaction->payment_method }}</span>
        </div>
        <div class="total-row">
            <span>Status Bayar:</span>
            <span>{{ $transaction->payment_status === 'paid' ? 'LUNAS' : 'PENDING' }}</span>
        </div>
        <div class="total-row grand-total">
            <span>TOTAL:</span>
            <span>Rp {{ number_format($transaction->total_price, 0, ',', '.') }}</span>
        </div>
    </div>

    <div class="divider"></div>

    <div class="footer">
        <p>Terima Kasih Atas Kepercayaan Anda</p>
        <p>Cucian Bersih, Harum & Rapi adalah Prioritas Kami</p>
        <p>&copy; GlowWash {{ date('Y') }}</p>
    </div>
</div>

<div class="print-btn-container">
    <button class="print-btn" onclick="window.print()">CETAK STRUK</button>
</div>

<script>
    // Automatically trigger browser print dialog on load
    window.addEventListener('DOMContentLoaded', () => {
        setTimeout(() => {
            window.print();
        }, 500);
    });
</script>

</body>
</html>
