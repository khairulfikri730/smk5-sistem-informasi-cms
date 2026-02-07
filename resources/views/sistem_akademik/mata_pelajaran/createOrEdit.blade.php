@extends('sistem_akademik.layouts.main')

@section('content')
<div class="container animate-fade-in">
    <div class="row justify-content-center">
        <div class="col-lg-8 col-md-10 col-12">
            <h1 class="page-title">{{ $header }}</h1>
            <p class="text-muted mb-4">{{ isset($mapel) ? 'Edit data mata pelajaran yang sudah ada' : 'Tambahkan data mata pelajaran baru' }}</p>
            
            <div class="form-container">
                <form action="{{ isset($mapel) ? route('sistem_akademik.mataPelajaran.update', $mapel->id) : route('sistem_akademik.mataPelajaran.store') }}" method="POST">
                    @csrf
                    @if(isset($mapel))
                        @method('PUT')
                    @endif
                    
                    @if ($errors->any())
                    <div class="alert alert-danger mb-4">
                        <div class="d-flex">
                            <div class="me-2">
                                <i class="bi bi-exclamation-triangle-fill"></i>
                            </div>
                            <div>
                                <h5 class="alert-heading mb-1">Terdapat kesalahan pada formulir</h5>
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                    @endif
                    
                    <div class="mb-3">
                        <label for="user_id" class="form-label">Pengajar / Guru</label>
                        <select 
                            class="form-select @error('user_id') is-invalid @enderror" 
                            id="user_id" 
                            name="user_id" 
                            required>
                            <option value="" selected disabled>-- Pilih Guru --</option>
                            @foreach($users as $user)
                                <option value="{{ $user->id }}" {{ old('user_id', $mapel->user_id ?? '') == $user->id ? 'selected' : '' }}>
                                    {{ $user->nama }}
                                </option>
                            @endforeach
                        </select>
                        @error('user_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="kelas_id" class="form-label">Kelas</label>
                        <select 
                            class="form-select @error('kelas_id') is-invalid @enderror" 
                            id="kelas_id" 
                            name="kelas_id" 
                            required>
                            <option value="" selected disabled>-- Pilih Kelas --</option>
                            @foreach($kelas as $k)
                                <option value="{{ $k->id }}" {{ old('kelas_id', $mapel->kelas_id ?? '') == $k->id ? 'selected' : '' }}>
                                    {{ $k->nama_kelas }} - {{ $k->jurusan }}
                                </option>
                            @endforeach
                        </select>
                        @error('kelas_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="nama_mata_pelajaran" class="form-label">Nama Mata Pelajaran</label>
                        <input 
                            type="text" 
                            class="form-control @error('nama_mata_pelajaran') is-invalid @enderror" 
                            id="nama_mata_pelajaran" 
                            name="nama_mata_pelajaran" 
                            value="{{ old('nama_mata_pelajaran', $mapel->nama_mata_pelajaran ?? '') }}" 
                            placeholder="Masukkan nama mata pelajaran"
                            required>
                        @error('nama_mata_pelajaran')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-4">
                        <label for="jadwal" class="form-label">Jadwal</label>
                        <input 
                            type="text" 
                            class="form-control @error('jadwal') is-invalid @enderror" 
                            id="jadwal" 
                            name="jadwal" 
                            value="{{ old('jadwal', $mapel->jadwal ?? '') }}"
                            placeholder="Contoh: Senin, Rabu, Jumat" 
                            required>
                        <div class="form-text">
                            <i class="bi bi-info-circle"></i> Format: Hari1, Hari2, Hari3
                        </div>
                        @error('jadwal')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex mt-4">
                        <a href="{{ route('sistem_akademik.mataPelajaran.index') }}" class="btn-secondary-app">
                            <i class="bi bi-arrow-left"></i> Kembali
                        </a>
                        <button type="submit" class="btn-primary-app ms-auto">
                            <i class="bi bi-{{ isset($mapel) ? 'save' : 'plus-circle' }}"></i> 
                            {{ isset($mapel) ? 'Update Mata Pelajaran' : 'Simpan Mata Pelajaran' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection