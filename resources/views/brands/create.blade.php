<x-layout>
    <div class="card">
        <h3 class="card-header">Manajement Brand</h3>
        <div class="card-body">
            <form action="{{ route('brands.store') }}" method="POST">
                @csrf
                <div class="row">
                    <div class="mb-3">
                        <label for="name">Nama</label>
                        <input type="text" name="name" id="name" value="{{ old('name') }}" placeholder="Masukkan Nama Brand" class="form-control">
                        @error('name')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="country">Negara</label>
                        <select name="country" id="country" class="form-control">
                            <option>-- Pilih Negara --</option>
                            <option value="Indonesia">Indonesia</option>
                            <option value="Jepang">Jepang</option>
                            <option value="Korea Selatan">Korea Selatan</option>
                            <option value="China">China</option>
                            <option value="Amerika">Amerika</option>
                            <option value="Vietnam">Vietnam</option>
                            <option value="Thailand">Thailand</option>
                            <option value="Malaysia">Malaysia</option>
                            <option value="Singapura">Singapura</option>
                        </select>
                        @error('country')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <a href="{{ route('brands.index') }}" class="btn btn-secondary">Kembali</a>
                    <button class="btn btn-primary" type="submit">Tambah</button>
                </div>
            </form>
        </div>
    </div>
</x-layout>