<x-layout>
    <div class="card">
        <h3 class="card-header">Management Rental</h3>
        <div class="card-body">
            <form action="{{ route('rentals.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="car_id">Mobil</label>
                            <select name="car_id" id="car_id" class="form-control select2">
                                <option value="">-- Pilih Mobil --</option>
                                @foreach ($cars as $car)
                                    <option value="{{ $car->id }}" data-price="{{ $car->price }}"
                                        {{ old('car_id') == $car->id ? 'selected' : '' }}>
                                        {{ $car->brand->name ?? '' }} {{ $car->model }}
                                        ({{ $car->plate_number }})
                                        - Rp {{ number_format($car->price, 0, ',', '.') }}/hari
                                    </option>
                                @endforeach
                            </select>
                            @error('car_id')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="customer_id">Penyewa</label>
                            <select name="customer_id" id="customer_id" class="form-control select2">
                                <option value="">-- Pilih Penyewa --</option>
                                @foreach ($customers as $customer)
                                    <option value="{{ $customer->id }}"
                                        {{ old('customer_id') == $customer->id ? 'selected' : '' }}>
                                        {{ $customer->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('customer_id')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="rent_date">Tanggal Sewa</label>
                            <input type="date" name="rent_date" id="rent_date" value="{{ old('rent_date') }}"
                                class="form-control">
                            @error('rent_date')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="return_date">Tanggal Kembali</label>
                            <input type="date" name="return_date" id="return_date" value="{{ old('return_date') }}"
                                class="form-control">
                            @error('return_date')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="payment_method">Metode Bayar</label>
                            <select name="payment_method" id="payment_method" class="form-control">
                                <option>-- Pilih Metode Bayar --</option>
                                <option value="cash">Cash</option>
                                <option value="transfer">Transfer</option>
                            </select>
                            @error('payment_method')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label>Jumlah Bayar</label>
                            <input type="text" readonly placeholder="Terhitung Otomatis" id="amount"
                                class="form-control">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="payment_file">Bukti Pembayaran</label>
                        <input type="file" name="payment_file" id="payment_file" class="form-control">
                        @error('payment_file')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <a href="{{ route('rentals.index') }}" class="btn btn-secondary">Kembali</a>
                    <button class="btn btn-primary" type="submit">Tambah</button>
                </div>
            </form>
        </div>
    </div>
    @push('scripts')
        <script>
            const carSelect = document.getElementById('car_id');
            const rentDate = document.getElementById('rent_date');
            const returnDate = document.getElementById('return_date');
            const amountInput = document.getElementById('amount');

            function formatRupiah(number) {
                return new Intl.NumberFormat('id-ID').format(number);
            }

            function calculateAmount() {
                const selectedOption = carSelect.options[carSelect.selectedIndex];
                const pricePerDay = parseFloat(selectedOption.getAttribute('data-price')) || 0;

                const start = new Date(rentDate.value);
                const end = new Date(returnDate.value);

                if (pricePerDay > 0 && rentDate.value && returnDate.value && end >= start) {
                    const diffTime = end - start;
                    const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24)) || 1;
                    const total = diffDays * pricePerDay;
                    amountInput.value = formatRupiah(total);
                } else {
                    amountInput.value = '';
                }
            }

            $('#car_id').on('change', calculateAmount);
            $('#rent_date').on('change', calculateAmount);
            $('#return_date').on('change', calculateAmount);
        </script>
        <script>
            $(document).ready(function() {
                $('#car_id').select2({
                    placeholder: '-- Pilih Mobil --',
                    allowClear: true,
                    width: '100%'
                });
                $('#customer_id').select2({
                    placeholder: '-- Pilih Penyewa --',
                    allowClear: true,
                    width: '100%'
                });
            });
        </script>
    @endpush
</x-layout>
