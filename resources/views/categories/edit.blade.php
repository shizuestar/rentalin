<x-layout>
    <div class="card">
        <h3 class="card-header">Manajement Kategori</h3>
        <div class="card-body">
            <form action="{{ route('categories.update', $category->id) }}" method="POST">
                @method('PUT')
                @csrf
                <div class="row">
                    <div class="mb-4">
                        <label for="name">Nama</label>
                        <input type="text" name="name" id="name" value="{{ old('name', $category->name) }}" placeholder="Masukkan Nama Kategori" class="form-control">
                        @error('name')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <a href="{{ route('categories.index') }}" class="btn btn-secondary">Kembali</a>
                    <button class="btn btn-primary" type="submit">Update</button>
                </div>
            </form>
        </div>
    </div>
</x-layout>