<!DOCTYPE html>
<html>
<head>
    <title>Laporan Rental Mobil</title>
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
    Laporan Rental Mobil <br>
    <small>Periode {{ $start }} s/d {{ $end }}</small>
</h2>

<table>
    <thead>
        <tr>
            <th>Kode Rental</th>
            <th>Mobil</th>
            <th>Customer</th>
            <th>Tanggal</th>
            <th class="text-right">Total</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($rentals as $r)
        <tr>
            <td>{{ $r->rental_code }}</td>
            <td>{{ $r->car->brand->name }} {{ $r->car->model }}</td>
            <td>{{ $r->customer->name }}</td>
            <td>{{ $r->rent_date }}</td>
            <td class="text-right">{{ number_format($r->amount) }}</td>
        </tr>
        @endforeach
    </tbody>
    <tfoot>
        <tr>
            <th colspan="4">Total Pendapatan Rental</th>
            <th class="text-right">{{ number_format($totalRentalIncome) }}</th>
        </tr>
    </tfoot>
</table>

</body>
</html>