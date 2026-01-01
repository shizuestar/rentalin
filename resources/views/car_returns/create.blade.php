<x-layout>
    <div class="card">
        <h3 class="card-header">Management Rental</h3>
        <div class="card-body">
            <form action="{{ route('car_returns.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row">
                    <div class="mb-3">
                        <label for="rental_id">Peminjaman</label>
                        <select name="rental_id" id="rental_id" class="form-control select2">
                            <option value="">-- Pilih Peminjaman --</option>
                            @foreach ($rentals as $rental)
                                <option value="{{ $rental->id }}">
                                    {{ $rental->rental_code }} -- {{ $rental->car->model }}
                                    ({{ $rental->car->plate_number }})
                                    --{{ $rental->customer->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('rental_id')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="condition">Kondisi Mobil</label>
                            <select name="condition" id="condition" class="form-control">
                                <option>-- Pilih Kondisi Mobil --</option>
                                <option value="good">Bagus</option>
                                <option value="damaged">Rusak</option>
                                <option value="need_maintenance">Butuh Perbaikan</option>
                            </select>
                            @error('condition')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="condition">Tanggal Pengembalian</label>
                            <input type="date" value="{{ date_format(now(), 'Y-m-d') }}" name="return_date" readonly
                                class="form-control" id="condition">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="note">Deskripsi</label>
                        <textarea name="note" id="note" class="form-control" cols="30" rows="3"
                            placeholder="Massukkan Deskripsi Pengembalian">{{ old('note') }}</textarea>
                        @error('note')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="image">Gambar pendukung (optional)</label>
                        <input type="file" name="images[]" multiple id="image" class="form-control">
                        @error('image')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5>Tambahan Denda (opsional)</h5>
                            <button type="button" class="btn btn-outline-primary" id="addFineBtn">Tambah Denda</button>
                        </div>
                        <div id="fineWrapper"></div>
                    </div>
                </div>
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <a href="{{ route('car_returns.index') }}" class="btn btn-secondary">Kembali</a>
                    <button class="btn btn-primary" type="submit">Tambah</button>
                </div>
            </form>
        </div>
    </div>
    <template id="templateFineRow">
        <div class="fine-row row g-3">
            <div class="col-md-3">
                <div class="mb-3">
                    <label for="type">Tipe Denda</label>
                    <select name="fines[__INDEX__][type]" id="type" class="form-control">
                        <option>-- Pilih Tipe Denda --</option>
                        <option value="damaged">Kerusakan</option>
                        <option value="other">Lain-lain</option>
                    </select>
                </div>
            </div>
            <div class="col-md-3">
                <div class="mb-3">
                    <label for="amount">Jumlah Denda</label>
                    <input type="number" name="fines[__INDEX__][amount]" id="amount"
                        placeholder="Masukkan Jumlah Denda" class="form-control">
                </div>
            </div>
            <div class="col-md-5">
                <div class="mb-3">
                    <label for="description">Deskripsi Denda</label>
                    <input type="text" name="fines[__INDEX__][description]" id="description"
                        value="{{ old('description') }}" placeholder="Masukkan Deskripsi Denda" class="form-control">
                </div>
            </div>
            <div class="col-md-1">
                <div class="mb-3 d-flex">
                    <button class="btn btn-outline-danger mt-4 deleteFine" type="button">
                        <i class="bx bx-trash"></i>
                    </button>
                </div>
            </div>
        </div>
    </template>
    @push('scripts')
        <script>
            let fineIndex = 0;
            document.getElementById('addFineBtn').addEventListener('click', () => {
                const template = document.getElementById('templateFineRow').innerHTML.replace(/__INDEX__/g,
                    fineIndex++
                );
                const wrapper = document.getElementById('fineWrapper');
                wrapper.insertAdjacentHTML('beforeend', template);
            });

            document.addEventListener('click', (e) => {
                if (e.target.classList.contains('deleteFine') || e.target.closest('.deleteFine')) {
                    e.target.closest('.fine-row').remove();
                }
            });
        </script>
        <script>
            $(document).ready(function() {
                $('#rental_id').select2({
                    placeholder: '-- Pilih Peminjaman --',
                    allowClear: true,
                    width: '100%'
                });
            });
        </script>
    @endpush
</x-layout>
