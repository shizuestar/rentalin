<x-layout>
    <div class="card">
        <div class="d-flex justify-content-between align-items-center">
            <h5 class="card-header">Management Pelanggan</h5>
            <a href="{{ route('customers.create') }}" class="btn btn-primary me-3">Tambah Pelanggan</a>
        </div>
        <div class="table-responsive text-nowrap">
            <table class="table table-striped table-hover" id="table1">
                <thead>
                    <tr>
                        <th width="3%">#</th>
                        <th>Nama</th>
                        <th>No Handphone</th>
                        <th>Alamat</th>
                        <th>No KTP</th>
                        <th class="text-center" width="12%">Actions</th>
                    </tr>
                </thead>
                <tbody class="table-border-bottom-0">
                    @foreach ($customers as $customer)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td><strong>{{ $customer->name }}</strong></td>
                            <td>{{ $customer->phone }}</td>
                            <td>{{ $customer->address }}</td>
                            <td>{{ $customer->no_ktp }}</td>
                            <td class="text-end">
                                <div class="dropdown">
                                    <button type="button" class="btn p-0 dropdown-toggle hide-arrow"
                                        data-bs-toggle="dropdown">
                                        <i class="bx bx-dots-vertical-rounded"></i>
                                    </button>
                                    <div class="dropdown-menu">
                                        <a class="dropdown-item" href="{{ route('customers.edit', $customer->id) }}"><i
                                                class="bx bx-edit-alt me-1"></i> Edit</a>
                                        @can('isAdmin')
                                            <a class="dropdown-item" data-confirm-delete="true"
                                                href="{{ route('customers.destroy', $customer->id) }}"><i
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
