@extends('sistem_akademik.layouts.main')

@section('content')
<div class="container animate-fade-in">
    <div class="row justify-content-center">
        <div class="col-lg-8 col-md-10 col-12">
            <h1 class="page-title">{{ $header }}</h1>
            <p class="text-muted mb-4">{{ isset($kelas) ? 'Edit data kelas yang sudah ada' : 'Tambahkan data kelas baru' }}</p>
            
            <div class="form-container">
                <form action="{{ isset($kelas) ? route('sistem_akademik.kelas.update', $kelas->id) : route('sistem_akademik.kelas.store') }}" method="POST">
                    @csrf
                    @if(isset($kelas))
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
                        <label for="nama_kelas" class="form-label">Nama Kelas</label>
                        <input 
                            type="text" 
                            class="form-control @error('nama_kelas') is-invalid @enderror" 
                            id="nama_kelas" 
                            name="nama_kelas" 
                            value="{{ old('nama_kelas', $kelas->nama_kelas ?? '') }}" 
                            placeholder="Contoh: X, XI, XII, etc."
                            required>
                        @error('nama_kelas')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="jurusan" class="form-label">Jurusan</label>
                        <select 
                            class="form-select @error('jurusan') is-invalid @enderror" 
                            id="jurusan" 
                            name="jurusan" 
                            required>
                            <option value="" disabled selected>-- Pilih Jurusan --</option>
                            <option value="Teknik Otomotif Sepeda Motor" {{ (old('jurusan', $kelas->jurusan ?? '') == 'Teknik Otomotif Sepeda Motor') ? 'selected' : '' }}>Teknik Otomotif Sepeda Motor</option>
                            <option value="Teknik Otomotif Kendaraan Ringan" {{ (old('jurusan', $kelas->jurusan ?? '') == 'Teknik Otomotif Kendaraan Ringan') ? 'selected' : '' }}>Teknik Otomotif Kendaraan Ringan</option>
                            <option value="Teknik Pemesinan" {{ (old('jurusan', $kelas->jurusan ?? '') == 'Teknik Pemesinan') ? 'selected' : '' }}>Teknik Pemesinan</option>
                            <option value="Teknik Audio Video" {{ (old('jurusan', $kelas->jurusan ?? '') == 'Teknik Audio Video') ? 'selected' : '' }}>Teknik Audio Video</option>
                            <option value="Teknik Gambar Bangunan" {{ (old('jurusan', $kelas->jurusan ?? '') == 'Teknik Gambar Bangunan') ? 'selected' : '' }}>Teknik Gambar Bangunan</option>
                            <option value="Teknik Konstruksi Batu dan Beton" {{ (old('jurusan', $kelas->jurusan ?? '') == 'Teknik Konstruksi Batu dan Beton') ? 'selected' : '' }}>Teknik Konstruksi Batu dan Beton</option>
                            <option value="Teknik Komputer Jaringan" {{ (old('jurusan', $kelas->jurusan ?? '') == 'Teknik Komputer Jaringan') ? 'selected' : '' }}>Teknik Komputer Jaringan</option>
                            <option value="Teknik Instalasi Tenaga Listrik" {{ (old('jurusan', $kelas->jurusan ?? '') == 'Teknik Instalasi Tenaga Listrik') ? 'selected' : '' }}>Teknik Instalasi Tenaga Listrik</option>
                        </select>
                        @error('jurusan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="tahun_ajaran" class="form-label">Tahun Ajaran</label>
                        <input 
                            type="text" 
                            class="form-control @error('tahun_ajaran') is-invalid @enderror" 
                            id="tahun_ajaran" 
                            name="tahun_ajaran" 
                            placeholder="Contoh: 2025/2026"
                            value="{{ old('tahun_ajaran', $kelas->tahun_ajaran ?? date('Y').'/'.((int)date('Y')+1)) }}" 
                            required>
                        @error('tahun_ajaran')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex mt-4">
                        <a href="{{ route('sistem_akademik.kelas.index') }}" class="btn-secondary-app">
                            <i class="bi bi-arrow-left"></i> Kembali
                        </a>
                        <button type="submit" class="btn-primary-app ms-auto">
                            <i class="bi bi-{{ isset($kelas) ? 'save' : 'plus-circle' }}"></i> 
                            {{ isset($kelas) ? 'Update Kelas' : 'Simpan Kelas' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection