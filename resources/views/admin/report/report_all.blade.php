<x-layout>
    <div class="card">
        <div class="d-flex justify-content-between align-items-center">
            <h5 class="card-header">Laporan Profit</h5>
        </div>
        <div class="card-body pt-0">
            <form action="{{ route('admin.report.profit.store') }}" method="POST">
                @csrf
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="condition">Tanggal Mulai</label>
                            <input type="date" name="start_date_profit" class="form-control">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="condition">Tanggal Mulai</label>
                            <input type="date" name="end_date_profit" class="form-control">
                        </div>
                    </div>
                    <div class="text-end">
                        <button class="btn btn-primary">
                            <i class="menu-icon tf-icons bx bx-file"></i>
                            Generate Laporan
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="card mt-3">
        <div class="d-flex justify-content-between align-items-center">
            <h5 class="card-header">Laporan Rental Mobil</h5>
        </div>
        <div class="card-body pt-0">
            <form action="{{ route('admin.report.rental.store') }}" method="POST">
                @csrf
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label>Tanggal Mulai</label>
                            <input type="date" name="start_date" class="form-control" required>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="mb-3">
                            <label>Tanggal Akhir</label>
                            <input type="date" name="end_date" class="form-control" required>
                        </div>
                    </div>

                    <div class="text-end">
                        <button class="btn btn-success">
                            <i class="bx bx-car"></i>
                            Generate Laporan Rental
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
    <div class="card mt-3">
        <div class="d-flex justify-content-between align-items-center">
            <h5 class="card-header">Laporan Denda Rental</h5>
        </div>
        <div class="card-body pt-0">
            <form action="{{ route('admin.report.fine.store') }}" method="POST">
                @csrf
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label>Tanggal Mulai</label>
                            <input type="date" name="start_date" class="form-control" required>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="mb-3">
                            <label>Tanggal Akhir</label>
                            <input type="date" name="end_date" class="form-control" required>
                        </div>
                    </div>

                    <div class="text-end">
                        <button class="btn btn-danger">
                            <i class="bx bx-error-circle"></i>
                            Generate Laporan Denda
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
    <div class="card mt-4">
        <div class="d-flex justify-content-between align-items-center">
            <h5 class="card-header">Laporan Catatan Keuangan</h5>
        </div>

        <div class="card-body pt-0">
            <form action="{{ route('admin.report.finance.store') }}" method="POST">
                @csrf
                <div class="row">
                    <div class="col-md-6">
                        <label>Tanggal Mulai</label>
                        <input type="date" name="start_date" class="form-control" required>
                    </div>

                    <div class="col-md-6">
                        <label>Tanggal Akhir</label>
                        <input type="date" name="end_date" class="form-control" required>
                    </div>

                    <div class="text-end mt-3">
                        <button class="btn btn-info">
                            <i class="bx bx-wallet"></i>
                            Generate Laporan
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</x-layout>
