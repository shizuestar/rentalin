<x-layout>
    <div class="card">
        <div class="d-flex justify-content-between align-items-center">
            <h5 class="card-header">Management Brand</h5>
            <a href="{{ route('brands.create') }}" class="btn btn-primary me-3">Tambah Brand</a>
        </div>
        <div class="table-responsive text-nowrap">
            <table class="table table-striped table-hover" id="table1">
                <thead>
                    <tr>
                        <th width="3%">#</th>
                        <th>Nama</th>
                        <th>Negara</th>
                        <th>Jumlah Mobil</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody class="table-border-bottom-0">
                    @foreach ($brands as $category)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td><strong>{{ $category->name }}</strong></td>
                            <td><strong>{{ $category->country }}</strong></td>
                            <td>{{ $category->cars->count() }}</td>
                            <td class="text-end">
                                <div class="dropdown">
                                    <button type="button" class="btn p-0 dropdown-toggle hide-arrow"
                                        data-bs-toggle="dropdown">
                                        <i class="bx bx-dots-vertical-rounded"></i>
                                    </button>
                                    <div class="dropdown-menu">
                                        <a class="dropdown-item" href="{{ route('brands.edit', $category->id) }}"><i
                                                class="bx bx-edit-alt me-1"></i> Edit</a>
                                        @can('isAdmin')
                                            <a class="dropdown-item" data-confirm-delete="true"
                                                href="{{ route('brands.destroy', $category->id) }}"><i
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
