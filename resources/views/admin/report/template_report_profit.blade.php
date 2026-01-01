<!DOCTYPE html>
<html>

<head>
    <title>Ringkasan Laporan Keuangan</title>
    <style>
        body {
            font-family: sans-serif;
            font-size: 12px;
            line-height: 1.4;
        }

        h2 {
            text-align: center;
            margin-bottom: 5px;
            text-transform: uppercase;
        }

        h3 {
            margin-top: 20px;
            margin-bottom: 8px;
            border-bottom: 1px solid #eee;
            padding-bottom: 3px;
        }

        .periode {
            text-align: center;
            margin-bottom: 20px;
            font-size: 13px;
            font-weight: bold;
        }

        /* Perbaikan: Memastikan semua tabel memiliki style yang sama */
        table.report-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
            table-layout: fixed;
            /* Menjaga lebar kolom tetap konsisten */
        }

        table.report-table th,
        table.report-table td {
            border: 1px solid #000;
            padding: 8px;
            vertical-align: middle;
        }

        /* Mengatur lebar label agar sejajar antar tabel */
        table.report-table th {
            width: 70%;
            text-align: left;
            font-weight: normal;
            background: #ffffff;
        }

        .text-right {
            text-align: right;
        }

        .bold {
            font-weight: bold;
            background-color: #f9f9f9;
            /* Memberi highlight pada baris total */
        }

        .footer {
            margin-top: 30px;
            font-size: 10px;
            color: #555;
            font-style: italic;
        }
    </style>
</head>

<body>

    <h2>Laporan Laba</h2>
    <div class="periode">
        Periode {{ $start }} s/d {{ $end }}
    </div>

    <h3>Pendapatan Rental</h3>
    <table class="report-table">
        <tr>
            <th>Jumlah Transaksi Rental</th>
            <td class="text-right">{{ $rentalCount }} transaksi</td>
        </tr>
        <tr class="bold">
            <th>Total Pendapatan Rental</th>
            <td class="text-right">{{ number_format($rentalTotal) }}</td>
        </tr>
    </table>

    <h3>Pendapatan Denda</h3>
    <table class="report-table">
        <tr>
            <th>Jumlah Item Denda</th>
            <td class="text-right">{{ $fineCount }} item</td>
        </tr>
        <tr class="bold">
            <th>Total Pendapatan Denda</th>
            <td class="text-right">{{ number_format($fineTotal) }}</td>
        </tr>
    </table>

    <h3>Catatan Keuangan Lain</h3>
    <table class="report-table">
        <tr>
            <th>Jumlah Pemasukan</th>
            <td class="text-right">{{ $financeIncomeCount }} data</td>
        </tr>
        <tr>
            <th>Total Pemasukan</th>
            <td class="text-right">{{ number_format($financeIncomeTotal) }}</td>
        </tr>
        <tr>
            <th>Jumlah Pengeluaran</th>
            <td class="text-right">{{ $financeExpenseCount }} data</td>
        </tr>
        <tr>
            <th>Total Pengeluaran</th>
            <td class="text-right">-{{ number_format($financeExpenseTotal) }}</td>
        </tr>
        <tr class="bold">
            <th>Total Catatan Keuangan</th>
            <td class="text-right">{{ number_format($financeNetTotal) }}</td>
        </tr>
    </table>

    <h3>Ringkasan Akhir</h3>
    <table class="report-table">
        <tr>
            <th>Total Pendapatan Rental</th>
            <td class="text-right">{{ number_format($rentalTotal) }}</td>
        </tr>
        <tr>
            <th>Total Pendapatan Denda</th>
            <td class="text-right">{{ number_format($fineTotal) }}</td>
        </tr>
        <tr>
            <th>Total Catatan Keuangan</th>
            <td class="text-right">{{ number_format($financeNetTotal) }}</td>
        </tr>
        <tr class="bold">
            <th>Total Pemasukan Keseluruhan</th>
            <td class="text-right">{{ number_format($totalIncome) }}</td>
        </tr>
        <tr class="bold">
            <th>Laba Bersih</th>
            <td class="text-right">{{ number_format($profit) }}</td>
        </tr>
    </table>

    <div class="footer">
        Dicetak pada: {{ date('Y-m-d H:i:s') }}
    </div>

</body>

</html>