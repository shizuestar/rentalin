<!DOCTYPE html>
<html>

<head>
    <title>Laporan Catatan Keuangan</title>
    <style>
        body {
            font-family: sans-serif;
            font-size: 12px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid #000;
            padding: 6px;
        }

        h2 {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }
    </style>
</head>

<body>

    <h2>
        Catatan Keuangan Lain <br>
        <small>Periode {{ $start }} s/d {{ $end }}</small>
    </h2>

    <table>
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Keterangan</th>
                <th class="text-right">Pemasukan</th>
                <th class="text-right">Pengeluaran</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($finances as $f)
                <tr>
                    <td>{{ $f->date }}</td>
                    <td>{{ $f->title }}</td>
                    <td class="text-right">
                        {{ $f->type === 'income' ? number_format($f->amount) : '' }}
                    </td>
                    <td class="text-right">
                        {{ $f->type === 'expense' ? number_format($f->amount) : '' }}
                    </td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <th colspan="2">Total Pemasukan</th>
                <th class="text-right">{{ number_format($totalIncome) }}</th>
                <th></th>
            </tr>
            <tr>
                <th colspan="2">Total Pengeluaran</th>
                <th></th>
                <th class="text-right">{{ number_format($totalExpense) }}</th>
            </tr>
            <tr>
                <th colspan="2">Saldo Bersih</th>
                <th colspan="2" class="text-right">
                    {{ number_format($netTotal) }}
                </th>
            </tr>
        </tfoot>
    </table>
</body>

</html>
