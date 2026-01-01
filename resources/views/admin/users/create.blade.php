<x-layout>
    <div class="card">
        <h3 class="card-header">Manajement User</h3>
        <div class="card-body">
            <form action="{{ route('admin.users.store') }}" method="POST">
                @csrf
                <div class="row">
                    <div class="mb-4">
                        <label for="name">Nama</label>
                        <input type="text" name="name" id="name" value="{{ old('name') }}" placeholder="Masukkan Nama" class="form-control">
                        @error('name')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="mb-4">
                        <label for="email">Email</label>
                        <input type="email" name="email" id="email" value="{{ old('email') }}" placeholder="Masukkan Email" class="form-control">
                        @error('email')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="mb-4">
                        <label for="password">Password</label>
                        <input type="text" name="password" id="password" value="{{ old('password') }}" placeholder="Masukkan Password" class="form-control">
                        @error('password')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="mb-4">
                        <label for="role">Role</label>
                        <select name="role" id="role" class="form-control">
                            <option>-- Pilih Role --</option>
                            <option value="admin">Admin</option>
                            <option value="staff">Staff</option>
                        </select>
                        @error('role')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">Kembali</a>
                    <button class="btn btn-primary" type="submit">Tambah</button>
                </div>
            </form>
        </div>
    </div>
</x-layout>