<x-layout>
    <div class="card">
        <div class="d-flex justify-content-between align-items-center">
            <h5 class="card-header">Management Keuangan (Lain-lain)</h5>
            <a href="{{ route('finances.create') }}" class="btn btn-primary me-3">Tambah</a>
        </div>
        <div class="table-responsive text-nowrap">
            <table class="table table-striped table-hover" id="table1">
                <thead>
                    <tr>
                        <th width="3%">#</th>
                        <th>Judul</th>
                        <th>Jumlah</th>
                        <th>Tanggal</th>
                        <th>Pembuat</th>
                        <th>Jenis</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody class="table-border-bottom-0">
                    @foreach ($finances as $finance)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td><strong>{{ $finance->title }}</strong></td>
                            <td>Rp {{ number_format($finance->amount) }}</td>
                            <td>{{ $finance->date }}</td>
                            <td>{{ $finance->user->name }}</td>
                            <td><span
                                class="badge bg-label-{{ $finance->type === 'income' ? 'success' : 'danger' }} me-1">{{ $finance->type }}</span></td>
                            <td class="text-end">
                                <div class="dropdown">
                                    <button type="button" class="btn p-0 dropdown-toggle hide-arrow"
                                        data-bs-toggle="dropdown">
                                        <i class="bx bx-dots-vertical-rounded"></i>
                                    </button>
                                    <div class="dropdown-menu">
                                        <a class="dropdown-item" href="{{ route('finances.edit', $finance->id) }}"><i
                                                class="bx bx-edit-alt me-1"></i> Edit</a>
                                        <a class="dropdown-item" data-confirm-delete="true"
                                            href="{{ route('finances.destroy', $finance->id) }}"><i
                                                class="bx bx-trash me-1"></i>
                                            Delete</a>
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
