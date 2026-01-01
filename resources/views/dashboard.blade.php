<x-layout>
    <div class="row">
        <div class="col-lg-12 mx-auto mb-4 order-0">
            <div class="card">
                <div class="d-flex align-items-end row">
                    <div class="col-sm-7">
                        <div class="card-body">
                            <h5 class="card-title text-primary">Selamat Datang, {{ Auth::user()->name }}! 🎉</h5>
                            <p class="mb-4">
                                Hari ini terdapat <span class="fw-bold">{{ $todayRental }}</span> transaksi rental baru
                                yang tercatat di sistem.
                                @if (Auth::user()->role === 'staff')
                                    Terus tingkatkan performa pelayanan Anda!
                                @else
                                    Pantau terus perkembangan bisnis Anda hari ini.
                                @endif
                            </p>
                        </div>
                    </div>
                    <div class="col-sm-5 text-center text-sm-left">
                        <div class="card-body pb-0 px-0 px-md-4">
                            <img src="../assets/img/illustrations/man-with-laptop-light.png" height="140"
                                alt="View Badge User" data-app-dark-img="illustrations/man-with-laptop-dark.png"
                                data-app-light-img="illustrations/man-with-laptop-light.png" />
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row mx-auto">
            <div class="col-md-3">
                <div class="card">
                    <div class="card-body py-3">
                        <div class="text-center">
                            <h5 class="text-center mb-2">Rental Hari Ini</h5>
                            <div class="d-inline">
                                <h2 class="mb-0">{{ $todayRental }}</h2> <span class="mb-0">Rental</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card">
                    <div class="card-body py-3">
                        <div class="text-center">
                            <h5 class="text-center mb-2">Rental Minggu Ini</h5>
                            <div class="d-inline">
                                <h2 class="mb-0">{{ $weekRental }}</h2> <span class="mb-0">Rental</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card">
                    <div class="card-body py-3">
                        <div class="text-center">
                            <h5 class="text-center mb-2">Rental Bulan Ini</h5>
                            <div class="d-inline">
                                <h2 class="mb-0">{{ $monthRental }}</h2> <span class="mb-0">Rental</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card">
                    <div class="card-body py-3">
                        <div class="text-center">
                            <h5 class="text-center mb-2">Total Rental</h5>
                            <div class="d-inline">
                                <h2 class="mb-0">{{ $rentalCount }}</h2> <span class="mb-0">Rental</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="row mt-4">
        <div class="col-md-9">
            <div class="card">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="card-header">Rental Terbaru</h5>
                </div>
                <div class="table-responsive text-nowrap">
                    <table class="table table-striped table-hover" id="table1">
                        <thead>
                            <tr>
                                <th width="3%">#</th>
                                <th>Kode</th>
                                <th>Mobil</th>
                                <th>Penyewa</th>
                                <th>Tanggal Sewa</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody class="table-border-bottom-0">
                            @foreach ($latestRental as $rental)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td><strong>{{ $rental->rental_code }}</strong></td>
                                    <td>{{ $rental->car->model }} ({{ $rental->car->plate_number }})</td>
                                    <td>{{ $rental->customer->name }}</td>
                                    <td>{{ $rental->rent_date }}</td>
                                    <td>
                                        @php
                                            $statusMap = [
                                                'paid' => ['label' => 'Lunas', 'color' => 'primary'],
                                                'rented' => ['label' => 'Dipinjam', 'color' => 'info'],
                                                'returned' => ['label' => 'Dikembalikan', 'color' => 'warning'],
                                                'completed' => ['label' => 'Selesai', 'color' => 'success'],
                                                'canceled' => ['label' => 'Dibatalkan', 'color' => 'danger'],
                                            ];
                                            $currentStatus = $statusMap[$rental->status] ?? [
                                                'label' => $rental->status,
                                                'color' => 'secondary',
                                            ];
                                        @endphp

                                        <span class="badge bg-label-{{ $currentStatus['color'] }} me-1">
                                            {{ $currentStatus['label'] }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card mb-4">
                <div class="card-body">
                    <div class="d-flex align-items-center mb-2">
                        <div class="avatar flex-shrink-0 me-3">
                            <span class="avatar-initial rounded bg-label-success"><i
                                    class="bx bx-trending-up"></i></span>
                        </div>
                        <span class="fw-semibold d-block">Pemasukan (Bulan Ini)</span>
                    </div>
                    <h4 class="card-title mb-1 text-success">Rp {{ number_format($totalIncome) }}</h4>
                    <small class="text-muted">Total dari
                        {{ Auth::user()->role == 'admin' ? 'Seluruh Staff' : 'Data Anda' }}</small>
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center mb-2">
                        <div class="avatar flex-shrink-0 me-3">
                            <span class="avatar-initial rounded bg-label-danger"><i
                                    class="bx bx-trending-down"></i></span>
                        </div>
                        <span class="fw-semibold d-block">Pengeluaran (Bulan Ini)</span>
                    </div>
                    <h4 class="card-title mb-1 text-danger">Rp {{ number_format($totalExpense) }}</h4>
                    <small class="text-muted">Total dari
                        {{ Auth::user()->role == 'admin' ? 'Seluruh Staff' : 'Data Anda' }}</small>
                </div>
            </div>
        </div>
    </div>
</x-layout>
