<!DOCTYPE html>
<html>
<head>
    <title>Laporan Denda</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #000; padding: 6px; }
        h2 { text-align: center; }
        .text-right { text-align: right; }
    </style>
</head>
<body>

<h2>
    Laporan Denda <br>
    <small>Periode {{ $start }} s/d {{ $end }}</small>
</h2>

<table>
    <thead>
        <tr>
            <th>Kode Rental</th>
            <th>Customer</th>
            <th>Tanggal Denda</th>
            <th class="text-right">Jumlah Denda</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($fines as $f)
        <tr>
            <td>{{ $f->carReturn->rental->rental_code }}</td>
            <td>{{ $f->carReturn->rental->customer->name }}</td>
            <td>{{ $f->created_at->format('Y-m-d') }}</td>
            <td class="text-right">{{ number_format($f->fines_total) }}</td>
        </tr>
        @endforeach
    </tbody>
    <tfoot>
        <tr>
            <th colspan="3">Total Denda</th>
            <th class="text-right">{{ number_format($totalFineIncome) }}</th>
        </tr>
    </tfoot>
</table>

</body>
</html>
