<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <style>
        #watermark {
            position: fixed;
            top: 14%;
            left: 10%;
            width: 80%;
            height: 50%;
            z-index: -1000;
            opacity: 0.1;
            text-align: center;
        }

        #watermark img {
            width: 300px;
            height: auto;
            filter: grayscale(100%);
        }

        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            font-size: 12px;
            color: #333;
            line-height: 1.5;
            background: none;
        }

        .header {
            text-align: center;
            border-bottom: 2px solid #444;
            margin-bottom: 20px;
            padding-bottom: 10px;
        }

        .header h1 {
            margin: 0;
            text-transform: uppercase;
            color: #2c3e50;
        }

        .header p {
            margin: 0;
            font-size: 14px;
            color: #7f8c8d;
        }

        .info-table {
            width: 100%;
            margin-bottom: 15px;
        }

        .info-table td {
            padding: 4px 0;
            vertical-align: top;
        }

        .label {
            width: 35%;
            font-weight: bold;
            color: #555;
        }

        .divider {
            border-top: 1px dashed #ccc;
            margin: 15px 0;
        }

        .fine-section {
            background: #fff5f5;
            padding: 15px;
            border-radius: 5px;
            border-left: 4px solid #e74c3c;
        }

        .fine-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        .fine-table th {
            background: #f8d7da;
            padding: 8px;
            text-align: left;
            font-size: 11px;
            border-bottom: 1px solid #ddd;
        }

        .fine-table td {
            padding: 8px;
            border-bottom: 1px solid #eee;
            font-size: 11px;
        }

        .fine-table tr:last-child td {
            border-bottom: none;
        }

        .total-row {
            font-weight: bold;
            background: #f9f9f9;
        }

        .total-amount {
            font-size: 16px;
            font-weight: bold;
            color: #e74c3c;
        }

        .status-badge {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 3px;
            font-size: 10px;
            font-weight: bold;
        }

        .status-paid {
            background: #d4edda;
            color: #155724;
        }

        .status-unpaid {
            background: #f8d7da;
            color: #721c24;
        }

        .footer {
            margin-top: 10px;
            text-align: center;
        }

        .footer-date {
            font-size: 10px;
            color: #999;
            margin-top: 20px;
        }

        .note-box {
            margin-top: 15px;
            padding: 10px;
            background: #f8f9fa;
            border-left: 3px solid #3498db;
            font-size: 11px;
            color: #555;
        }
    </style>
</head>

<body>
    <div id="watermark">
        <img src="{{ public_path('assets/img/backgrounds/car-logo.jpg') }}" alt="Watermark">
    </div>

    <div class="header">
        <h1>Rentalin</h1>
        <p>Kwitansi Pembayaran Denda</p>
    </div>

    <table class="info-table">
        <tr>
            <td class="label">Kode Rental</td>
            <td>: <strong>{{ $rental->rental_code }}</strong></td>
        </tr>
        <tr>
            <td class="label">Nama Pelanggan</td>
            <td>: {{ $customer->name }}</td>
        </tr>
        <tr>
            <td class="label">Kendaraan</td>
            <td>: {{ $car->brand->name ?? '' }} {{ $car->model }} ({{ $car->plate_number }})</td>
        </tr>
        <tr>
            <td class="label">Tanggal Pinjam</td>
            <td>: {{ \Carbon\Carbon::parse($rental->rent_date)->format('d M Y') }} - {{ \Carbon\Carbon::parse($rental->return_date)->format('d M Y') }} </td>
        </tr>
        <tr>
            <td class="label">Tanggal Pembayaran</td>
            <td>: {{ \Carbon\Carbon::parse($fine->paid_at)->format('d M Y') ?? '' }}</td>
        </tr>
        <tr>
            <td class="label">Status Pembayaran Denda</td>
            <td>: 
                <span class="status-badge {{ $fine->is_paid ? 'status-paid' : 'status-unpaid' }}">
                    {{ $fine->is_paid ? 'LUNAS' : 'BELUM LUNAS' }}
                </span>
            </td>
        </tr>
    </table>

    <div class="divider"></div>

    <div class="fine-section">
        <h3 style="margin: 0 0 10px 0; color: #c0392b; font-size: 14px;">RINCIAN DENDA</h3>
        
        <table class="fine-table">
            <thead>
                <tr>
                    <th width="25%">JENIS DENDA</th>
                    <th width="50%">DESKRIPSI</th>
                    <th width="25%" style="text-align: right;">JUMLAH</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $typeLabels = [
                        'late' => 'Keterlambatan',
                        'damaged' => 'Kerusakan',
                        'other' => 'Lain-lain'
                    ];
                @endphp
                
                @foreach($fine->details as $detail)
                <tr>
                    <td>{{ $typeLabels[$detail->type] ?? $detail->type }}</td>
                    <td>{{ $detail->description }}</td>
                    <td style="text-align: right;">Rp {{ number_format($detail->amount, 0, ',', '.') }}</td>
                </tr>
                @endforeach
                
                <tr class="total-row">
                    <td colspan="2" style="text-align: right; font-size: 12px;">TOTAL DENDA:</td>
                    <td style="text-align: right;">
                        <span class="total-amount">
                            Rp {{ number_format($fine->fines_total, 0, ',', '.') }}
                        </span>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="footer">
        <p><strong>TERIMA KASIH</strong></p>
        <p class="footer-date">Dicetak pada: {{ date('d/m/Y H:i') }}</p>
    </div>

</body>

</html>