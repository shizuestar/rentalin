<x-layout>
    <div class="card">
        <div class="d-flex justify-content-between align-items-center">
            <h5 class="card-header">Management Rental</h5>
            <a href="{{ route('rentals.create') }}" class="btn btn-primary me-3">Tambah Rental</a>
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
                        <th>Tanggal Kembali</th>
                        <th>Biaya Sewa</th>
                        <th>Status</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody class="table-border-bottom-0">
                    @foreach ($rentals as $rental)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td><strong>{{ $rental->rental_code }}</strong></td>
                            <td>{{ $rental->car->model }} ({{ $rental->car->plate_number }})</td>
                            <td>{{ $rental->customer->name }}</td>
                            <td>{{ $rental->rent_date }}</td>
                            <td>{{ $rental->return_date }}</td>
                            <td>Rp {{ number_format($rental->amount) }}</td>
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
                            <td class="text-end">
                                <div class="dropdown">
                                    <button type="button" class="btn p-0 dropdown-toggle hide-arrow"
                                        data-bs-toggle="dropdown">
                                        <i class="bx bx-dots-vertical-rounded"></i>
                                    </button>
                                    <div class="dropdown-menu">
                                        <a class="dropdown-item"
                                            href="{{ route('rentals.show', $rental->rental_code) }}"><i
                                                class="bx bx-show me-1"></i> Detail</a>
                                        <a class="dropdown-item"
                                            href="{{ route('rentals.struk', $rental->rental_code) }}">
                                            <i class="bx bx-receipt me-1"></i> Struk
                                        </a>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @push('scripts')
        <x-alert></x-alert>
    @endpush
</x-layout>
