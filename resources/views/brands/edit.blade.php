<x-layout>
    <div class="card">
        <h3 class="card-header">Manajement Brand</h3>
        <div class="card-body">
            <form action="{{ route('brands.update', $brand->id) }}" method="POST">
                @method('PUT')
                @csrf
                <div class="row">
                    <div class="mb-3">
                        <label for="name">Nama</label>
                        <input type="text" name="name" id="name" value="{{ old('name', $brand->name) }}" placeholder="Masukkan Nama Brand" class="form-control">
                        @error('name')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="country">Negara</label>
                        <select name="country" id="country" class="form-control">
                            <option>-- Pilih Negara --</option>
                            <option value="Jepang" {{ $brand->country === 'Jepang' ? 'selected' : '' }}>Jepang</option>
                            <option value="Indonesia" {{ $brand->country === 'Indonesia' ? 'selected' : '' }}>Indonesia</option>
                            <option value="Korea Selatan" {{ $brand->country === 'Korea Selatan' ? 'selected' : '' }}>Korea Selatan</option>
                            <option value="China" {{ $brand->country === 'China' ? 'selected' : '' }}>China</option>
                            <option value="Amerika" {{ $brand->country === 'Amerika' ? 'selected' : '' }}>Amerika</option>
                            <option value="Vietnam" {{ $brand->country === 'Vietnam' ? 'selected' : '' }}>Vietnam</option>
                            <option value="Thailand" {{ $brand->country === 'Thailand' ? 'selected' : '' }}>Thailand</option>
                            <option value="Malaysia" {{ $brand->country === 'Malaysia' ? 'selected' : '' }}>Malaysia</option>
                            <option value="Singapura" {{ $brand->country === 'Singapura' ? 'selected' : '' }}>Singapura</option>
                        </select>
                        @error('country')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <a href="{{ route('brands.index') }}" class="btn btn-secondary">Kembali</a>
                    <button class="btn btn-primary" type="submit">Update</button>
                </div>
            </form>
        </div>
    </div>
</x-layout>