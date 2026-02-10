@extends('guru.layouts.main')

@section('content')
<div class="container-fluid">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0">{{ $header }}</h1>
            <p class="text-muted mb-0">Laporkan kerusakan alat laboratorium</p>
        </div>
        <a href="{{ route('guru.laporan.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-2"></i>Kembali
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ route('guru.laporan.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Laboratorium <span class="text-danger">*</span></label>
                        <select name="labor_id" class="form-select @error('labor_id') is-invalid @enderror" required>
                            <option value="">-- Pilih Laboratorium --</option>
                            @foreach($laborList as $labor)
                            <option value="{{ $labor->id }}" {{ old('labor_id') == $labor->id ? 'selected' : '' }}>
                                {{ $labor->nama_labor }}
                            </option>
                            @endforeach
                        </select>
                        @error('labor_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Nama Alat <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('nama_alat') is-invalid @enderror" name="nama_alat" value="{{ old('nama_alat') }}" placeholder="Contoh: AC Ruangan" required>
                        @error('nama_alat')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Tingkat Kerusakan <span class="text-danger">*</span></label>
                        <select name="tingkat_kerusakan" class="form-select @error('tingkat_kerusakan') is-invalid @enderror" required>
                            <option value="">-- Pilih Tingkat --</option>
                            @foreach($tingkatOptions as $value => $label)
                            <option value="{{ $value }}" {{ old('tingkat_kerusakan') == $value ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                            @endforeach
                        </select>
                        @error('tingkat_kerusakan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Tanggal Kejadian <span class="text-danger">*</span></label>
                    <input type="date" class="form-control @error('tanggal_laporan') is-invalid @enderror" name="tanggal_laporan" value="{{ old('tanggal_laporan', date('Y-m-d')) }}" required>
                    @error('tanggal_laporan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Deskripsi Kerusakan <span class="text-danger">*</span></label>
                    <textarea class="form-control @error('deskripsi_kerusakan') is-invalid @enderror" name="deskripsi_kerusakan" rows="4" required>{{ old('deskripsi_kerusakan') }}</textarea>
                    @error('deskripsi_kerusakan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Foto Kerusakan (Opsional)</label>
                    <input type="file" class="form-control @error('foto') is-invalid @enderror" name="foto" accept="image/jpeg,image/png,image/jpg">
                    @error('foto')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <small class="text-muted">Format: JPG, PNG. Maks: 2MB</small>
                </div>

                <div class="d-flex justify-content-end">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-send me-2"></i>Kirim Laporan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
