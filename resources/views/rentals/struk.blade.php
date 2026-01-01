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
            margin-bottom: 20px;
        }

        .info-table td {
            padding: 5px 0;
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

        .total-section {
            background: #f9f9f9;
            padding: 15px;
            border-radius: 5px;
        }

        .total-row {
            font-size: 16px;
            font-weight: bold;
            color: #e67e22;
        }

        .footer {
            margin-top: 50px;
            text-align: right;
        }

        .signature-space {
            height: 60px;
        }

        .footer-date {
            font-size: 10px;
            color: #999;
        }
    </style>
</head>

<body>
    <div id="watermark">
        <img src="{{ public_path('assets/img/backgrounds/car-logo.jpg') }}" alt="Watermark">
    </div>
    <div class="header">
        <h1>Rentalin</h1>
        <p>Kwitansi Peminjaman Kendaraan</p>
    </div>
    <table class="info-table">
        <tr>
            <td class="label">Kode Rental</td>
            <td>: <strong>{{ $rental->rental_code }}</strong></td>
        </tr>
        <tr>
            <td class="label">Nama Penyewa</td>
            <td>: {{ $rental->customer->name }}</td>
        </tr>
        <tr>
            <td class="label">Nama Kendaraan</td>
            <td>: {{ $rental->car->brand->name ?? '' }} {{ $rental->car->model }} ({{ $rental->car->plate_number }})
            </td>
        </tr>
        <tr>
            <td class="label">Harga Sewa</td>
            <td>: {{ number_format($rental->car->price) }} / hari</td>
        </tr>
    </table>
    <div class="divider"></div>
    <table class="info-table">
        <tr>
            <td class="label">Tanggal Pinjam</td>
            <td>: {{ \Carbon\Carbon::parse($rental->rent_date)->format('d M Y') }}</td>
        </tr>
        <tr>
            <td class="label">Tanggal Kembali</td>
            <td>: {{ \Carbon\Carbon::parse($rental->return_date)->format('d M Y') }}</td>
        </tr>
        <tr>
            <td class="label">Durasi</td>
            <td>: {{ $days }} Hari</td>
        </tr>
    </table>

    <div class="total-section">
        <table width="100%">
            <tr class="total-row">
                <td width="35%">Total Biaya</td>
                <td>: Rp {{ number_format($total, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td class="label" style="font-size: 11px;">Status Pembayaran</td>
                <td style="font-size: 11px;">: {{ $payment->status ?? 'Lunas' }}</td>
            </tr>
        </table>
    </div>

    <div class="footer">
        <p>Petugas Admin,</p>
        <div class="signature-space"></div>
        <p><strong>( {{ $rental->staff->name ?? 'Admin' }} )</strong></p>
        <span class="footer-date">Dicetak pada: {{ date('d/m/Y H:i') }}</span>
    </div>

</body>

</html>
