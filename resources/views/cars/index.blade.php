<x-layout>
    <div class="card">
        <div class="d-flex justify-content-between align-items-center">
            <h5 class="card-header">Management Mobil</h5>
            <a href="{{ route('cars.create') }}" class="btn btn-primary me-3">Tambah Mobil</a>
        </div>
        <div class="table-responsive text-nowrap">
            <table class="table table-striped table-hover" id="table1">
                <thead>
                    <tr>
                        <th width="3%">#</th>
                        <th>Kode</th>
                        <th>Model</th>
                        <th>Brand</th>
                        <th>Kategori</th>
                        <th>Warna</th>
                        <th>Harga/Hari</th>
                        <th>Status</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody class="table-border-bottom-0">
                    @foreach ($cars as $car)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td><strong>{{ $car->car_code }}</strong></td>
                            <td>{{ $car->model }} ({{ $car->plate_number }})</td>
                            <td>{{ $car->brand->name }}</td>
                            <td>{{ $car->category->name }}</td>
                            <td>{{ $car->color }}</td>
                            <td>Rp {{ number_format($car->price) }}</td>
                            <td><span
                                    class="badge bg-label-{{ $car->status === 'rented' ? 'primary' : 'success' }} me-1">{{ $car->status }}</span>
                            </td>
                            <td class="text-end">
                                <div class="dropdown">
                                    <button type="button" class="btn p-0 dropdown-toggle hide-arrow"
                                        data-bs-toggle="dropdown">
                                        <i class="bx bx-dots-vertical-rounded"></i>
                                    </button>
                                    <div class="dropdown-menu">
                                        <a class="dropdown-item" href="{{ route('cars.edit', $car->id) }}"><i
                                                class="bx bx-edit-alt me-1"></i> Edit</a>
                                        @can('isAdmin')
                                            <a class="dropdown-item" data-confirm-delete="true"
                                                href="{{ route('cars.destroy', $car->id) }}"><i
                                                    class="bx bx-trash me-1"></i>
                                                Delete</a>
                                        @endcan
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
