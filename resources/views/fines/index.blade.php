<x-layout>
    <div class="card">
        <div class="d-flex justify-content-between align-items-center">
            <h5 class="card-header">Management Denda</h5>
        </div>
        <div class="table-responsive text-nowrap">
            <table class="table table-striped table-hover" id="table1">
                <thead>
                    <tr>
                        <th width="3%">#</th>
                        <th>Kode Rental</th>
                        <th>Pelanggan</th>
                        <th>Jumlah Denda</th>
                        <th>Tanggal Dibayar</th>
                        <th>Jumlah Pelanggaran</th>
                        <th class="text-center">Status</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody class="table-border-bottom-0">
                    @foreach ($fines as $fine)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td><strong>{{ $fine->carReturn->rental->rental_code }}</strong></td>
                            <td>{{ $fine->carReturn->rental->customer->name }}</td>
                            <td class="text-end">Rp {{ number_format($fine->fines_total) }}</td>
                            <td class="text-center">{{ $fine->is_paid === 1 ? $fine->paid_at : '-' }}</td>
                            <td>{{ $fine->details->count() }} Pelanggaran</td>
                            <td class="text-center">
                                @if (!$fine->is_paid)
                                    <span class="badge bg-label-danger">Belum Bayar</span>
                                @else
                                    <span class="badge bg-label-success">Lunas</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <div class="dropdown">
                                    <button type="button" class="btn p-0 dropdown-toggle hide-arrow"
                                        data-bs-toggle="dropdown">
                                        <i class="bx bx-dots-vertical-rounded"></i>
                                    </button>
                                    <div class="dropdown-menu">
                                        <a class="dropdown-item" href="{{ route('fines.show', $fine->id) }}"><i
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
