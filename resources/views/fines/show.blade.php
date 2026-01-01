<x-layout>
    <div class="row">
        <div class="col-12">
            <div class="card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center border-bottom mb-3">
                    <div class="d-flex align-items-center">
                        <a href="{{ route('fines.index') }}" class="btn btn-icon btn-outline-secondary btn-sm me-3">
                            <i class="bx bx-arrow-back"></i>
                        </a>
                        <h5 class="mb-0">Detail Denda <a href="{{ route('rentals.show', $fine->carReturn->rental->rental_code) }}" class="text-primary">#{{ $fine->carReturn->rental->rental_code }}</a></h5>
                    </div>
                    @if ($fine->is_paid)
                        <a href="{{ route('fines.print', $fine) }}" class="btn btn-danger" target="_blank">
                            <i class="bx bx-printer me-1"></i> Cetak Kwitansi
                        </a>
                    @endif
                </div>

                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="info-container">
                                <ul class="list-unstyled">
                                    <li class="mb-3">
                                        <span class="fw-medium text-heading me-2">Nama Mobil:</span>
                                        <span>{{ $fine->carReturn->car->model }} <small class="text-muted">({{ $fine->carReturn->car->plate_number }})</small></span>
                                    </li>
                                    <li class="mb-3">
                                        <span class="fw-medium text-heading me-2">Nama Penyewa:</span>
                                        <span>{{ $fine->carReturn->rental->customer->name }}</span>
                                    </li>
                                    <li class="mb-3">
                                        <span class="fw-medium text-heading me-2">Jumlah Pelanggaran:</span>
                                        <span class="badge bg-label-info">{{ $fine->details->count() }} Item</span>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-md-6 border-start-md">
                            <div class="info-container ps-md-4">
                                <ul class="list-unstyled">
                                    <li class="mb-3">
                                        <span class="fw-medium text-heading me-2">Total Denda:</span>
                                        <span class="text-danger fw-bold fs-5">Rp {{ number_format($fine->fines_total) }}</span>
                                    </li>
                                    <li class="mb-3">
                                        <span class="fw-medium text-heading me-2">Status:</span>
                                        <span class="badge bg-label-{{ $fine->is_paid ? 'success' : 'danger' }}">
                                            {{ $fine->is_paid ? 'Lunas' : 'Menunggu Pembayaran' }}
                                        </span>
                                    </li>
                                    @if ($fine->paid_at)
                                    <li class="mb-3">
                                        <span class="fw-medium text-heading me-2">Tanggal Bayar:</span>
                                        <span>{{ \Carbon\Carbon::parse($fine->paid_at)->format('d M Y, H:i') }}</span>
                                    </li>
                                    @endif
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="mt-4">
                        <h6 class="pb-1 mb-4 border-bottom"><i class="bx bx-list-check me-2"></i>Rincian Item Pelanggaran</h6>
                        <div class="table-responsive border rounded">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th width="50">#</th>
                                        <th>Jenis Denda</th>
                                        <th>Keterangan</th>
                                        <th class="text-end">Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($fine->details as $fineDetail)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td><span class="fw-medium">{{ $fineDetail->type_label }}</span></td>
                                        <td><small class="text-muted">{{ $fineDetail->description }}</small></td>
                                        <td class="text-end fw-medium">Rp {{ number_format($fineDetail->amount) }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                                <tfoot class="table-light">
                                    <tr>
                                        <td colspan="3" class="text-end fw-bold">TOTAL AKHIR</td>
                                        <td class="text-end fw-bold text-primary fs-6">Rp {{ number_format($fine->fines_total) }}</td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>

                    <div class="mt-5 p-4 bg-lighter rounded">
                        <h6 class="mb-3 text-uppercase small fw-bold">Bukti Pembayaran</h6>
                        
                        @if ($fine->is_paid !== 1)
                            <form action="{{ route('fines.uploadProof', $fine->id) }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <div class="row align-items-end">
                                    <div class="col-md-6 mb-3 mb-md-0">
                                        <label for="image" class="form-label">Upload Struk/Bukti Transfer (.jpg, .png)</label>
                                        <input type="file" name="image" id="image" class="form-control @error('image') is-invalid @enderror">
                                        @error('image')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6">
                                        <button class="btn btn-primary w-100 w-md-auto" type="submit">
                                            <i class="bx bx-upload me-1"></i> Konfirmasi Pembayaran
                                        </button>
                                    </div>
                                </div>
                            </form>
                        @else
                            <div class="d-flex align-items-start gap-4">
                                <a href="{{ asset('storage/' . $fine->paid_file) }}" target="_blank">
                                    <img src="{{ asset('storage/' . $fine->paid_file) }}" 
                                         class="rounded shadow-sm border" 
                                         style="max-width: 200px; cursor: zoom-in;" 
                                         alt="Bukti Bayar">
                                </a>
                                <div>
                                    <p class="mb-1 text-success fw-medium">Terverifikasi</p>
                                    <small class="text-muted">Pembayaran telah diterima dan divalidasi oleh sistem.</small>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layout>

<style>
    /* Tambahan styling agar lebih match dengan Sneat */
    .bg-lighter { background-color: #f5f5f9; }
    .border-start-md { border-left: 1px solid #d9dee3; }
    @media (max-width: 767.98px) {
        .border-start-md { border-left: none; border-top: 1px solid #d9dee3; padding-top: 1.5rem; }
    }
    .text-heading { color: #566a7f; }
</style>