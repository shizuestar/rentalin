<x-layout>
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h4 class="fw-bold py-3 mb-0">
                        <span class="text-muted fw-light">Rental /</span> Detail Peminjaman
                    </h4>
                </div>
                <div>
                    @if ($rental->status === 'paid')
                        <form action="{{ route('rentals.set_rented') }}" method="POST" class="d-inline">
                            @csrf
                            <input type="hidden" name="rental_code" value="{{ $rental->rental_code }}">
                            <button class="btn btn-primary" type="submit">
                                <i class="bx bx-car me-1"></i> Set Dipinjam
                            </button>
                        </form>

                        <a class="btn btn-danger ms-2" href="{{ route('rentals.set_canceled', $rental->rental_code) }}"
                            data-confirm-delete="true">
                            <i class="bx bx-x-circle me-1"></i> Batalkan Rental
                        </a>
                    @endif

                    <a href="{{ route('rentals.index') }}" class="btn btn-outline-secondary ms-2">
                        <i class="bx bx-arrow-back me-1"></i> Kembali
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <h4 class="card-title mb-1">Rental #{{ $rental->rental_code }}</h4>
                            <p class="card-text text-muted mb-0">
                                <i class="bx bx-calendar me-1"></i>
                                {{ \Carbon\Carbon::parse($rental->rent_date)->translatedFormat('d F Y') }} -
                                {{ \Carbon\Carbon::parse($rental->return_date)->translatedFormat('d F Y') }}
                            </p>
                        </div>
                        <div>
                            @php
                                $statusColors = [
                                    'paid' => 'info',
                                    'rented' => 'warning',
                                    'returned' => 'primary',
                                    'completed' => 'success',
                                    'canceled' => 'danger',
                                ];
                                $statusLabels = [
                                    'paid' => 'Dibayar',
                                    'rented' => 'Sedang Disewa',
                                    'returned' => 'Dikembalikan',
                                    'completed' => 'Selesai',
                                    'canceled' => 'Dibatalkan',
                                ];
                            @endphp
                            <span class="badge bg-label-{{ $statusColors[$rental->status] }} rounded-pill">
                                {{ $statusLabels[$rental->status] }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="row">
                <div class="col-md-6 mb-4">
                    <div class="card h-100">
                        <div class="card-header d-flex align-items-center justify-content-between">
                            <h5 class="card-title m-0 me-2">
                                <i class="bx bx-car me-2"></i> Informasi Mobil
                            </h5>
                            @isset($rental->car)
                                <span
                                    class="badge bg-label-{{ $rental->car->status === 'available' ? 'success' : ($rental->car->status === 'rented' ? 'warning' : 'secondary') }}">
                                    {{ $rental->car->status == 'available' ? 'Tersedia' : 'Dipinjam' }}
                                </span>
                            @endisset
                        </div>
                        <div class="card-body">
                            @isset($rental->car)
                                <div class="d-flex mb-3">
                                    <div class="flex-shrink-0 me-3">
                                        @if ($rental->car->image)
                                            <img src="{{ asset('storage/' . $rental->car->image) }}"
                                                alt="{{ $rental->car->model }}" class="rounded" width="100">
                                        @else
                                            <div class="bg-secondary rounded d-flex align-items-center justify-content-center"
                                                style="width: 100px; height: 75px;">
                                                <i class="bx bx-car text-white" style="font-size: 2rem;"></i>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="flex-grow-1">
                                        <h6 class="mb-1">{{ $rental->car->model }}</h6>
                                        <small class="text-muted">{{ $rental->car->brand->name ?? 'N/A' }}</small>
                                        <div class="mt-2">
                                            <span class="badge bg-label-info rounded-pill me-2">
                                                {{ $rental->car->car_code }}
                                            </span>
                                            <span class="badge bg-label-primary rounded-pill">
                                                {{ $rental->car->plate_number }}
                                            </span>
                                        </div>
                                    </div>
                                </div>

                                <ul class="list-unstyled mb-0">
                                    <li class="mb-2">
                                        <i class="bx bx-palette me-2"></i>
                                        <span class="fw-semibold me-2">Warna:</span>
                                        <span class="badge rounded-pill"
                                            style="background-color: {{ strtolower($rental->car->color) }}; color: white;">
                                            {{ $rental->car->color }}
                                        </span>
                                    </li>
                                    <li class="mb-2">
                                        <i class="bx bx-calendar me-2"></i>
                                        <span class="fw-semibold me-2">Tahun:</span>
                                        {{ $rental->car->year }}
                                    </li>
                                    <li class="mb-2">
                                        <i class="bx bx-cog me-2"></i>
                                        <span class="fw-semibold me-2">Transmisi:</span>
                                        {{ $rental->car->transmission === 'automatic' ? 'Automatic' : 'Manual' }}
                                    </li>
                                    <li class="mb-2">
                                        <i class="bx bx-dollar me-2"></i>
                                        <span class="fw-semibold me-2">Harga/Hari:</span>
                                        Rp {{ number_format($rental->car->price, 0, ',', '.') }}
                                    </li>
                                </ul>
                            @else
                                <p class="text-muted mb-0">Informasi mobil tidak tersedia</p>
                            @endisset
                        </div>
                    </div>
                </div>

                <div class="col-md-6 mb-4">
                    <div class="card h-100">
                        <div class="card-header">
                            <h5 class="card-title m-0 me-2">
                                <i class="bx bx-user me-2"></i> Informasi Pelanggan
                            </h5>
                        </div>
                        <div class="card-body">
                            @isset($rental->customer)
                                <div class="d-flex align-items-center mb-4">
                                    <div class="avatar avatar-online me-3">
                                        <span class="avatar-initial rounded-circle bg-label-primary">
                                            {{ substr($rental->customer->name, 0, 1) }}
                                        </span>
                                    </div>
                                    <div class="flex-grow-1">
                                        <h6 class="mb-0">{{ $rental->customer->name }}</h6>
                                    </div>
                                </div>

                                <ul class="list-unstyled mb-0">
                                    <li class="mb-3">
                                        <div class="d-flex align-items-center">
                                            <i class="bx bx-phone me-2"></i>
                                            <div>
                                                <small class="text-muted d-block">Telepon</small>
                                                <span>{{ $rental->customer->phone }}</span>
                                            </div>
                                        </div>
                                    </li>
                                    <li class="mb-3">
                                        <div class="d-flex align-items-center">
                                            <i class="bx bx-map me-2"></i>
                                            <div>
                                                <small class="text-muted d-block">Alamat</small>
                                                <span>{{ $rental->customer->address ?? 'N/A' }}</span>
                                            </div>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="d-flex align-items-center">
                                            <i class="bx bx-id-card me-2"></i>
                                            <div>
                                                <small class="text-muted d-block">Identitas</small>
                                                <span>{{ $rental->customer->no_ktp ?? 'N/A' }}</span>
                                            </div>
                                        </div>
                                    </li>
                                </ul>
                            @else
                                <p class="text-muted mb-0">Informasi pelanggan tidak tersedia</p>
                            @endisset
                        </div>
                    </div>
                </div>
                <div class="col-12 mb-4">
                    <div class="card">
                        <div class="card-body">
                            @isset($rental->payment)
                                <div class="row">
                                    <div class="col-md-6 mb-4">
                                        <h5 class="card-title m-0 p-3">
                                            <i class="bx bx-receipt me-2"></i> Detail Pembayaran
                                        </h5>
                                        <div class="bg-light rounded p-3">
                                            <div class="d-flex justify-content-between mb-2">
                                                <span class="text-muted">Total Tagihan</span>
                                                <h5 class="mb-0">Rp
                                                    {{ number_format($rental->amount, 0, ',', '.') }}</h5>
                                            </div>
                                            <div class="d-flex justify-content-between mb-2">
                                                <span class="text-muted">Metode Pembayaran</span>
                                                <span
                                                    class="fw-semibold">{{ $rental->payment->payment_method == 'cash' ? 'Cash' : 'Transfer' }}</span>
                                            </div>
                                            <div class="d-flex justify-content-between">
                                                <span class="text-muted">Status Pembayaran</span>
                                                <span class="badge bg-success">Lunas</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="border rounded p-3">
                                            <h6 class="mb-3">Bukti Pembayaran</h6>

                                            <div class="text-center">
                                                <img src="{{ asset('storage/' . $rental->payment->image_path) }}"
                                                    alt="Bukti Pembayaran" class="img-fluid rounded mb-2 border"
                                                    style="max-height: 200px; display: block; margin: 0 auto;">

                                                <x-modal-image :imageSrc="asset('storage/' . $rental->payment->image_path)" imageAlt="Bukti Pembayaran"
                                                    triggerClass="btn btn-sm btn-outline-primary w-100"
                                                    triggerText="<i class='fas fa-search-plus me-1'></i> Perbesar Gambar" />
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @else
                                <div class="alert alert-warning" role="alert">
                                    <i class="bx bx-info-circle me-2"></i>
                                    Data pembayaran belum tersedia
                                </div>
                            @endisset
                        </div>
                    </div>
                </div>
                @if (in_array($rental->status, ['returned', 'completed']) && isset($rental->carReturn))
                    <div class="col-12 mb-4">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title m-0 me-2">
                                    <i class="bx bx-carousel me-2"></i> Detail Pengembalian Mobil
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6 mb-4">
                                        <div class="bg-light rounded p-3 h-100">
                                            <h6 class="mb-3">Informasi Pengembalian</h6>
                                            <ul class="list-unstyled mb-0">
                                                <li class="mb-2 d-flex justify-content-between">
                                                    <span class="text-muted">Tanggal Pengembalian:</span>
                                                    <span class="fw-semibold">
                                                        {{ \Carbon\Carbon::parse($rental->carReturn->return_date)->translatedFormat('d F Y') }}
                                                    </span>
                                                </li>
                                                <li class="mb-2 d-flex justify-content-between">
                                                    <span class="text-muted">Status Keterlambatan:</span>
                                                    <span class="fw-semibold">
                                                        @if ($rental->carReturn->is_late)
                                                            <span class="badge bg-danger">Terlambat</span>
                                                        @else
                                                            <span class="badge bg-success">Tepat Waktu</span>
                                                        @endif
                                                    </span>
                                                </li>
                                                <li class="mb-2 d-flex justify-content-between">
                                                    <span class="text-muted">Kondisi Mobil:</span>
                                                    @php
                                                        $conditionColors = [
                                                            'good' => 'success',
                                                            'damaged' => 'danger',
                                                            'need_maintenance' => 'warning',
                                                        ];
                                                        $conditionLabels = [
                                                            'good' => 'Baik',
                                                            'damaged' => 'Rusak',
                                                            'need_maintenance' => 'Perlu Perawatan',
                                                        ];
                                                    @endphp
                                                    <span
                                                        class="badge bg-{{ $conditionColors[$rental->carReturn->condition] }}">
                                                        {{ $conditionLabels[$rental->carReturn->condition] }}
                                                    </span>
                                                </li>
                                                <li class="mb-2">
                                                    <span class="text-muted d-block mb-1">Catatan:</span>
                                                    <p class="mb-0">{{ $rental->carReturn->note }}</p>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>

                                    <div class="col-md-6 mb-4">
                                        <div class="border rounded p-3 h-100">
                                            <h6 class="mb-3">Dokumentasi Pengembalian</h6>
                                            @if ($rental->carReturn->files && $rental->carReturn->files->count() > 0)
                                                <div class="text-center">
                                                    @php $firstFile = $rental->carReturn->files->first(); @endphp

                                                    <div class="position-relative mb-3">
                                                        <img src="{{ asset('storage/' . $firstFile->file_path) }}"
                                                            alt="Dokumentasi Pengembalian"
                                                            class="img-fluid rounded border"
                                                            style="height: 180px; width: 100%; object-fit: cover;">
                                                        <small class="text-muted mt-2 d-block">
                                                            Gambar 1 dari {{ $rental->carReturn->files->count() }}
                                                        </small>
                                                    </div>

                                                    <x-modal-image-multi :images="$rental->carReturn->files
                                                        ->map(fn($file) => asset('storage/' . $file->file_path))
                                                        ->toArray()"
                                                        title="Dokumentasi Pengembalian Mobil"
                                                        triggerClass="btn btn-primary btn-sm w-100"
                                                        triggerText="<i class='fas fa-images me-1'></i> Lihat Semua Gambar" />
                                                </div>
                                            @else
                                                <div class="text-center py-4">
                                                    <i class="bx bx-image text-muted" style="font-size: 3rem;"></i>
                                                    <p class="text-muted mt-2 mb-0">Tidak ada dokumentasi pengembalian
                                                    </p>
                                                </div>
                                            @endif
                                        </div>
                                    </div>

                                    @if ($rental->carReturn->fine)
                                        <div class="col-12 mt-3">
                                            <div
                                                class="card border border-{{ $rental->carReturn->fine->is_paid ? 'success' : 'danger' }}">
                                                <div
                                                    class="card-header bg-{{ $rental->carReturn->fine->is_paid ? 'success' : 'danger' }}-subtle">
                                                    <div class="d-flex justify-content-between align-items-center">
                                                        <h5 class="card-title m-0 me-2">
                                                            <i class="bx bx-money me-2"></i> Detail Denda
                                                        </h5>
                                                        @if ($rental->carReturn->fine->is_paid)
                                                            <span class="badge bg-success">Lunas</span>
                                                        @else
                                                            <span class="badge bg-danger">Belum Dibayar</span>
                                                        @endif
                                                    </div>
                                                </div>
                                                <div class="card-body">
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <h6 class="mb-3">Rincian Denda</h6>
                                                            <div class="table-responsive">
                                                                <table class="table table-bordered">
                                                                    <thead>
                                                                        <tr>
                                                                            <th>Jenis Denda</th>
                                                                            <th>Deskripsi</th>
                                                                            <th>Jumlah</th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody>
                                                                        @foreach ($rental->carReturn->fine->details as $detail)
                                                                            <tr>
                                                                                <td>
                                                                                    @php
                                                                                        $typeLabels = [
                                                                                            'late' => 'Keterlambatan',
                                                                                            'damaged' => 'Kerusakan',
                                                                                            'other' => 'Lainnya',
                                                                                        ];
                                                                                    @endphp
                                                                                    <span
                                                                                        class="badge bg-label-{{ $detail->type === 'late' ? 'warning' : ($detail->type === 'damaged' ? 'danger' : 'secondary') }}">
                                                                                        {{ $typeLabels[$detail->type] }}
                                                                                    </span>
                                                                                </td>
                                                                                <td>{{ $detail->description }}</td>
                                                                                <td class="text-end">
                                                                                    Rp
                                                                                    {{ number_format($detail->amount, 0, ',', '.') }}
                                                                                </td>
                                                                            </tr>
                                                                        @endforeach
                                                                        <tr class="table-active">
                                                                            <td colspan="2" class="fw-bold">Total:
                                                                            </td>
                                                                            <td class="text-end fw-bold">
                                                                                Rp
                                                                                {{ number_format($rental->carReturn->fine->fines_total, 0, ',', '.') }}
                                                                            </td>
                                                                        </tr>
                                                                    </tbody>
                                                                </table>
                                                            </div>

                                                            <!-- Bukti Pembayaran Denda -->
                                                            @if ($rental->carReturn->fine->is_paid && $rental->carReturn->fine->paid_file)
                                                                <div class="mt-4">
                                                                    <h6 class="mb-3">Bukti Pembayaran Denda</h6>
                                                                    <div class="border rounded p-3">
                                                                        <a href="{{ asset('storage/' . $rental->carReturn->fine->paid_file) }}"
                                                                            target="_blank"
                                                                            class="d-block text-center">
                                                                            <img src="{{ asset('storage/' . $rental->carReturn->fine->paid_file) }}"
                                                                                alt="Bukti Pembayaran Denda"
                                                                                class="img-fluid rounded"
                                                                                style="max-height: 200px;">
                                                                            <small class="text-muted mt-2 d-block">
                                                                                Klik untuk melihat ukuran penuh
                                                                            </small>
                                                                        </a>
                                                                    </div>
                                                                </div>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card mb-4">
                <div class="card-header pt-4 pb-3">
                    <h5 class="card-title m-0 me-2">
                        <i class="bx bx-calendar-event me-2"></i> Informasi Rental
                    </h5>
                </div>
                <div class="card-body">
                    <ul class="list-unstyled mb-0">
                        <li class="mb-3 pb-1">
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="d-flex align-items-center">
                                    <div class="avatar avatar-sm me-2 bg-label-primary">
                                        <span class="avatar-initial rounded">
                                            <i class="bx bx-calendar-check"></i>
                                        </span>
                                    </div>
                                    <div>
                                        <small class="text-muted d-block">Tanggal Mulai</small>
                                        <span class="fw-semibold">
                                            {{ \Carbon\Carbon::parse($rental->rent_date)->translatedFormat('d F Y') }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </li>
                        <li class="mb-3 pb-1">
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="d-flex align-items-center">
                                    <div class="avatar avatar-sm me-2 bg-label-warning">
                                        <span class="avatar-initial rounded">
                                            <i class="bx bx-calendar-exclamation"></i>
                                        </span>
                                    </div>
                                    <div>
                                        <small class="text-muted d-block">Tanggal Pengembalian</small>
                                        <span class="fw-semibold">
                                            {{ \Carbon\Carbon::parse($rental->return_date)->translatedFormat('d F Y') }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </li>
                        <li class="mb-3 pb-1">
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="d-flex align-items-center">
                                    <div class="avatar avatar-sm me-2 bg-label-info">
                                        <span class="avatar-initial rounded">
                                            <i class="bx bx-time"></i>
                                        </span>
                                    </div>
                                    <div>
                                        <small class="text-muted d-block">Durasi Sewa</small>
                                        <span class="fw-semibold">
                                            {{ \Carbon\Carbon::parse($rental->rent_date)->diffInDays($rental->return_date) }}
                                            hari
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </li>
                        <li class="pb-1">
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="d-flex align-items-center">
                                    <div class="avatar avatar-sm me-2 bg-label-success">
                                        <span class="avatar-initial rounded">
                                            <i class="bx bx-user-check"></i>
                                        </span>
                                    </div>
                                    <div>
                                        <small class="text-muted d-block">Staff Penanganan</small>
                                        <span class="fw-semibold">{{ $rental->staff->name ?? 'N/A' }}</span>
                                    </div>
                                </div>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="card sticky-top" style="top: 15px; z-index: 1020;">
                <div class="card-header">
                    <h5 class="card-title m-0 me-2">
                        <i class="bx bx-time-five me-2"></i> Timeline
                    </h5>
                </div>
                <div class="card-body" style="max-height: 400px; overflow-y: auto;">
                    <div class="timeline">
                        @php
                            $timelineEvents = [];
                            $timelineEvents[] = [
                                'date' => $rental->created_at,
                                'title' => 'Pemesanan Dibuat',
                                'description' => 'Rental berhasil dibuat',
                                'icon' => 'bx bx-plus-circle',
                                'color' => 'primary',
                            ];

                            if ($rental->payment) {
                                $timelineEvents[] = [
                                    'date' => $rental->payment->created_at,
                                    'title' => 'Pembayaran Dikonfirmasi',
                                    'description' => 'Pembayaran telah diverifikasi',
                                    'icon' => 'bx bx-check-circle',
                                    'color' => 'success',
                                ];
                            }

                            if (
                                $rental->status === 'rented' ||
                                $rental->status === 'returned' ||
                                $rental->status === 'completed'
                            ) {
                                $timelineEvents[] = [
                                    'date' => $rental->updated_at,
                                    'title' => 'Mobil Diserahkan',
                                    'description' => 'Mobil telah diserahkan ke pelanggan',
                                    'icon' => 'bx bx-car',
                                    'color' => 'info',
                                ];
                            }

                            // Tambah timeline untuk pengembalian
                            if (in_array($rental->status, ['returned', 'completed']) && isset($rental->carReturn)) {
                                $timelineEvents[] = [
                                    'date' => $rental->carReturn->created_at,
                                    'title' => 'Mobil Dikembalikan',
                                    'description' => 'Mobil telah dikembalikan oleh pelanggan',
                                    'icon' => 'bx bx-check-shield',
                                    'color' => 'success',
                                ];

                                if ($rental->carReturn->fine) {
                                    if ($rental->carReturn->fine->is_paid) {
                                        $timelineEvents[] = [
                                            'date' => $rental->carReturn->fine->paid_at,
                                            'title' => 'Denda Dibayar',
                                            'description' => 'Pembayaran denda telah diselesaikan',
                                            'icon' => 'bx bx-money',
                                            'color' => 'success',
                                        ];
                                    } else {
                                        $timelineEvents[] = [
                                            'date' => $rental->carReturn->fine->created_at,
                                            'title' => 'Denda Dibuat',
                                            'description' => 'Denda telah ditambahkan',
                                            'icon' => 'bx bx-error',
                                            'color' => 'warning',
                                        ];
                                    }
                                }
                            }
                        @endphp

                        @foreach ($timelineEvents as $event)
                            <div class="timeline-item {{ !$loop->last ? 'mb-4' : '' }} d-flex align-items-start">
                                <div class="timeline-indicator-container me-3">
                                    <div
                                        class="timeline-indicator timeline-indicator-{{ $event['color'] }} position-static">
                                        <i class="{{ $event['icon'] }}"></i>
                                    </div>
                                </div>

                                <div class="timeline-content w-100">
                                    <div class="d-flex justify-content-between align-items-center flex-wrap mb-1">
                                        <h6 class="mb-0 d-flex align-items-center">
                                            {{ $event['title'] }}
                                        </h6>
                                        <small class="text-muted">
                                            {{ \Carbon\Carbon::parse($event['date'])->translatedFormat('d M Y, H:i') }}
                                        </small>
                                    </div>
                                    <p class="mb-0">{{ $event['description'] }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('styles')
        <style>
            .avatar-initial {
                display: flex;
                align-items: center;
                justify-content: center;
                font-weight: 600;
            }

            .timeline {
                position: relative;
            }

            .timeline-item {
                position: relative;
                padding-left: 2rem;
            }

            .timeline-indicator {
                position: absolute;
                left: 0;
                top: 0;
                width: 32px;
                height: 32px;
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
                color: white;
            }

            .timeline-indicator-primary {
                background-color: #696cff;
            }

            .timeline-indicator-success {
                background-color: #71dd37;
            }

            .timeline-indicator-info {
                background-color: #03c3ec;
            }

            .timeline-indicator-warning {
                background-color: #ffab00;
            }

            .timeline-indicator-danger {
                background-color: #ff3e1d;
            }

            .bg-label-success {
                background-color: rgba(113, 221, 55, 0.16) !important;
                color: #71dd37 !important;
            }

            .bg-label-warning {
                background-color: rgba(255, 171, 0, 0.16) !important;
                color: #ffab00 !important;
            }

            .bg-label-info {
                background-color: rgba(3, 195, 236, 0.16) !important;
                color: #03c3ec !important;
            }

            .bg-label-primary {
                background-color: rgba(105, 108, 255, 0.16) !important;
                color: #696cff !important;
            }

            .bg-label-secondary {
                background-color: rgba(133, 146, 163, 0.16) !important;
                color: #8592a3 !important;
            }

            .bg-label-danger {
                background-color: rgba(255, 62, 29, 0.16) !important;
                color: #ff3e1d !important;
            }

            .badge.bg-label-{{ $statusColors[$rental->status] }} {
                font-size: 0.875rem;
                padding: 0.5rem 1rem;
            }

            .bg-success-subtle {
                background-color: rgba(113, 221, 55, 0.1) !important;
            }

            .bg-danger-subtle {
                background-color: rgba(255, 62, 29, 0.1) !important;
            }

            .card-body::-webkit-scrollbar {
                width: 6px;
            }

            .card-body::-webkit-scrollbar-track {
                background: #f1f1f1;
                border-radius: 3px;
            }

            .card-body::-webkit-scrollbar-thumb {
                background: #ccc;
                border-radius: 3px;
            }

            .card-body::-webkit-scrollbar-thumb:hover {
                background: #aaa;
            }

            .card-body {
                scrollbar-width: thin;
                scrollbar-color: #ccc #f1f1f1;
            }
        </style>
    @endpush
    @push('scripts')
        <x-alert></x-alert>
    @endpush
</x-layout>
