<x-layout>
    <div class="card">
        <h3 class="card-header">Manajement Mobil</h3>
        <div class="card-body">
            <form action="{{ route('cars.update', $car->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="row">
                    <div class="col-md-8">
                        <div class="mb-3">
                            <label for="model">Model</label>
                            <input type="text" name="model" id="model" value="{{ old('model', $car->model) }}"
                                placeholder="Masukkan Model" class="form-control">
                            @error('model')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="model">Kode Mobil</label>
                            <input type="text" value="{{ $car->car_code }}" class="form-control" disabled readonly>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="category_id">Kategori</label>
                            <select name="category_id" id="category_id" class="form-control">
                                <option value="">-- Pilih Kategori --</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}"
                                        {{ $car->category->id === $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}</option>
                                @endforeach
                            </select>
                            @error('category_id')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="brand_id">Brand</label>
                            <select name="brand_id" id="brand_id" class="form-control">
                                <option value="">-- Pilih Brand --</option>
                                @foreach ($brands as $brand)
                                    <option value="{{ $brand->id }}"
                                        {{ $car->brand->id === $brand->id ? 'selected' : '' }}>{{ $brand->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('brand_id')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="year">Tahun</label>
                            <input type="number" name="year" id="year" value="{{ old('year', $car->year) }}"
                                placeholder="Masukkan Tahun Produksi" class="form-control">
                            @error('year')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="color">Warna</label>
                            <input type="text" name="color" id="color" value="{{ old('color', $car->color) }}"
                                placeholder="Masukkan Warna Mobil" class="form-control">
                            @error('color')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="transamission">Transmisi</label>
                            <select name="transamission" id="transamission" class="form-control">
                                <option value="">-- Pilih Transmisi --</option>
                                <option value="manual"{{ $car->transamission === 'manual' ? 'selected' : '' }}>Manual
                                </option>
                                <option value="automatic"{{ $car->transamission === 'automatic' ? 'selected' : '' }}>
                                    Automatic</option>
                            </select>
                            @error('transamission')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="plate_number">Nomor Plat</label>
                            <input type="text" name="plate_number" id="plate_number"
                                value="{{ old('plate_number', $car->plate_number) }}"
                                placeholder="Masukkan Nomor Plat Mobil" class="form-control">
                            @error('plate_number')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="price">Harga / hari</label>
                            <input type="number" name="price" id="price" value="{{ old('price', $car->price) }}"
                                placeholder="Masukkan Harga / hari Mobil" class="form-control">
                            @error('price')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="status">Status</label>
                            <select name="status" id="status" class="form-control">
                                <option value="">-- Pilih Status --</option>
                                <option value="available" {{ $car->status === 'available' ? 'selected' : '' }}>Tersedia
                                </option>
                                <option value="rented" {{ $car->status === 'rented' ? 'selected' : '' }}>Dipinjam
                                </option>
                                <option value="inactive" {{ $car->status === 'inactive' ? 'selected' : '' }}>Tidak
                                    Aktif</option>
                            </select>
                            @error('status')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="description">Deskripsi</label>
                        <textarea name="description" id="description" class="form-control" cols="30" rows="3"
                            placeholder="Massukkan Deskripsi Mobil (opsional)">{{ old('description', $car->description) }}</textarea>
                        @error('description')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="image" class="form-label">Gambar Mobil</label>
                        <div class="d-flex align-items-start gap-2">
                            <div class="flex-grow-1">
                                <input type="file" name="image" id="image"
                                    class="form-control @error('image') is-invalid @enderror">
                                <small class="text-muted">Kosongkan jika tidak ingin mengubah gambar</small>
                                @error('image')
                                    <span class="text-danger d-block small mt-1">{{ $message }}</span>
                                @enderror
                            </div>

                            @if ($car->image)
                                <div class="mt-0">
                                    <x-modal-image :imageSrc="asset('storage/' . $car->image)" :imageAlt="'Gambar Mobil ' . $car->model"
                                        triggerClass="btn btn-outline-primary"
                                        triggerText="<i class='bx bx-show me-1'></i> Lihat Foto" />
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <a href="{{ route('cars.index') }}" class="btn btn-secondary">Kembali</a>
                    <button class="btn btn-primary" type="submit">Tambah</button>
                </div>
            </form>
        </div>
    </div>
</x-layout>
