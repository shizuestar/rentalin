<x-layout>
    <div class="card">
        <h3 class="card-header">Manajement Keuangan</h3>
        <div class="card-body">
            <form action="{{ route('finances.update', $finance->id) }}" method="POST">
                @method('PUT')
                @csrf
                <div class="row">
                    <div class="mb-3">
                        <label for="title">Judul</label>
                        <input type="text" name="title" id="title" value="{{ old('title', $finance->title) }}"
                            placeholder="Masukkan Judul" class="form-control">
                        @error('title')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="amount">Jumlah</label>
                        <input type="number" name="amount" id="amount" value="{{ old('amount', $finance->amount) }}"
                            placeholder="Masukkan Jumlah" class="form-control">
                        @error('amount')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="type">Jenis</label>
                            <select name="type" id="type" class="form-control">
                                <option>-- Pilih Jenis --</option>
                                <option value="income" {{ $finance->type === 'income' ? 'selected' : '' }}>Pemasukan</option>
                                <option value="expense" {{ $finance->type === 'expense' ? 'selected' : '' }}>Pengeluaran</option>
                            </select>
                            @error('type')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="date">Tanggal</label>
                            <input type="date" name="date" id="date" value="{{ old('date', $finance->date) }}"
                                class="form-control">
                            @error('date')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="description">Deskripsi</label>
                        <textarea name="description" id="description" class="form-control" cols="30" rows="3"
                            placeholder="Massukkan Deskripsi">{{ old('description', $finance->description) }}</textarea>
                        @error('description')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                </div>
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <a href="{{ route('finances.index') }}" class="btn btn-secondary">Kembali</a>
                    <button class="btn btn-primary" type="submit">Tambah</button>
                </div>
            </form>
        </div>
    </div>
</x-layout>
