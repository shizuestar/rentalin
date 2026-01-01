<x-layout>
    <div class="card">
        <h3 class="card-header">Manajement Pelanggan</h3>
        <div class="card-body">
            <form action="{{ route('customers.update', $customer->id) }}" method="POST">
                @method('PUT')
                @csrf
                <div class="row">
                    <div class="mb-4">
                        <label for="name">Nama</label>
                        <input type="text" name="name" id="name" value="{{ old('name', $customer->name) }}" placeholder="Masukkan Nama" class="form-control">
                        @error('name')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="phone">No Handphone</label>
                        <input type="number" name="phone" id="phone" value="{{ old('phone', $customer->phone) }}" placeholder="Masukkan No Handphone" class="form-control">
                        @error('phone')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="address">Alamat</label>
                        <textarea name="address" id="address" class="form-control" cols="30" rows="3"
                            placeholder="Massukkan Alamat">{{ old('address', $customer->address) }}</textarea>
                        @error('address')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="no_ktp">Nomor Ktp</label>
                        <input type="number" name="no_ktp" id="no_ktp" value="{{ old('no_ktp', $customer->no_ktp) }}" placeholder="Masukkan Nomor Ktp" class="form-control">
                        @error('no_ktp')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <a href="{{ route('customers.index') }}" class="btn btn-secondary">Kembali</a>
                    <button class="btn btn-primary" type="submit">Tambah</button>
                </div>
            </form>
        </div>
    </div>
</x-layout>