<x-layout>
    <div class="card">
        <div class="d-flex justify-content-between align-items-center">
            <h5 class="card-header">Management Pengembalian</h5>
            <a href="{{ route('car_returns.create') }}" class="btn btn-primary me-3">Tambah Pengembalian</a>
        </div>
        <div class="table-responsive text-nowrap">
            <table class="table table-striped table-hover" id="table1">
                <thead>
                    <tr>
                        <th width="3%">#</th>
                        <th>Kode Rental</th>
                        <th>Mobil</th>
                        <th>Penyewa</th>
                        <th>Tanggal Pengembalian</th>
                        <th class="text-center">Terlambat</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody class="table-border-bottom-0">
                    @foreach ($car_returns as $carReturn)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td><strong>{{ $carReturn->rental->rental_code }}</strong></td>
                            <td>{{ $carReturn->car->model }} ({{ $carReturn->car->plate_number }})</td>
                            <td>{{ $carReturn->rental->customer->name }}</td>
                            <td>{{ $carReturn->return_date }}</td>
                            <td class="text-center">{{ $carReturn->is_late === 1 ? 'Terlambat' : '-' }}</td>
                            <td class="text-end">
                                <div class="dropdown">
                                    <button type="button" class="btn p-0 dropdown-toggle hide-arrow"
                                        data-bs-toggle="dropdown">
                                        <i class="bx bx-dots-vertical-rounded"></i>
                                    </button>
                                    <div class="dropdown-menu">
                                        <a class="dropdown-item"
                                            href="{{ route('rentals.show', $carReturn->rental->rental_code) }}"><i
                                                class="bx bx-show me-1"></i> Detail</a>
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
