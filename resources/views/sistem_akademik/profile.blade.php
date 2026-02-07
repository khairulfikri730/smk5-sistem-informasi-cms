@extends('sistem_akademik.layouts.main')

@section('css')
    <style>
        button {
            background-color: #004080;
            color: white;
            font-weight: bold;
            cursor: pointer;
            border: none;
        }

        button:hover {
            background-color: #002b5c;
        }
    </style>
@endsection

@section('content')
    <div class="container mt-4 mb-4">
        <h2>Edit Profile</h2>
        <div class="card p-4">
            <form action="{{ route('sistem_akademik.updateProfile') }}" method="POST">
                @csrf
                @method('PUT')

                <!-- Nama -->
                <div class="mb-3">
                    <label for="nama" class="form-label">Name</label>
                    <input 
                        type="text" 
                        class="form-control" 
                        id="nama" 
                        name="nama" 
                        value="{{ old('nama', $user->nama ?? '') }}" 
                        required>
                </div>

                <!-- Kelas -->
                <div class="mb-3">
                    <label for="kelas" class="form-label">Class</label>
                    <input 
                        type="text" 
                        class="form-control" 
                        id="kelas" 
                        name="kelas" 
                        value="{{ old('kelas', $user->siswa->kelas ?? '') }}" 
                        required>
                </div>

                <!-- Jurusan -->
                <div class="mb-3">
                    <label for="jurusan" class="form-label">Major</label>
                    <input 
                        type="text" 
                        class="form-control" 
                        id="jurusan" 
                        name="jurusan" 
                        value="{{ old('jurusan', $user->siswa->jurusan ?? '') }}" 
                        required>
                </div>

                <!-- Tanggal Lahir -->
                <div class="mb-3">
                    <label for="tanggal_lahir" class="form-label">Date of Birth</label>
                    <input 
                        type="date" 
                        class="form-control" 
                        id="tanggal_lahir" 
                        name="tanggal_lahir" 
                        value="{{ old('tanggal_lahir', $user->siswa->tanggal_lahir ?? '') }}" 
                        required>
                </div>

                <!-- Alamat -->
                <div class="mb-3">
                    <label for="alamat" class="form-label">Address</label>
                    <textarea 
                        class="form-control" 
                        id="alamat" 
                        name="alamat" 
                        rows="3" 
                        required>{{ old('alamat', $user->siswa->alamat ?? '') }}</textarea>
                </div>

                <!-- No HP -->
                <div class="mb-3">
                    <label for="no_hp" class="form-label">Phone Number</label>
                    <input 
                        type="text" 
                        class="form-control" 
                        id="no_hp" 
                        name="no_hp" 
                        value="{{ old('no_hp', $user->siswa->no_hp ?? '') }}" 
                        required>
                </div>

                <!-- Submit Button -->
                <button class="px-2 py-1 rounded-3" type="submit">Simpan</button>
            </form>
        </div>
    </div>
@endsection

@section('script')

@endsection