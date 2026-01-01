<x-layout>
    <div class="card">
        <div class="d-flex justify-content-between align-items-center">
            <h5 class="card-header">Management Kategori</h5>
            <a href="{{ route('categories.create') }}" class="btn btn-primary me-3">Tambah Kategori</a>
        </div>
        <div class="table-responsive text-nowrap">
            <table class="table table-striped table-hover" id="table1">
                <thead>
                    <tr>
                        <th width="3%">#</th>
                        <th>Nama</th>
                        <th>Jumlah Mobil</th>
                        <th class="text-center" width="12%">Actions</th>
                    </tr>
                </thead>
                <tbody class="table-border-bottom-0">
                    @foreach ($categories as $category)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td><strong>{{ $category->name }}</strong></td>
                            <td>{{ $category->cars->count() }} Mobil</td>
                            <td class="text-end">
                                <div class="dropdown">
                                    <button type="button" class="btn p-0 dropdown-toggle hide-arrow"
                                        data-bs-toggle="dropdown">
                                        <i class="bx bx-dots-vertical-rounded"></i>
                                    </button>
                                    <div class="dropdown-menu">
                                        <a class="dropdown-item" href="{{ route('categories.edit', $category->id) }}"><i
                                                class="bx bx-edit-alt me-1"></i> Edit</a>
                                        @can('isAdmin')
                                            <a class="dropdown-item" data-confirm-delete="true"
                                                href="{{ route('categories.destroy', $category->id) }}"><i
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
