@extends('magang.layouts.main')

@section('css')
<style>
    .form-label {
        font-weight: 600;
        color: var(--dark-color);
        margin-bottom: 8px;
    }
    
    .form-control {
        border-radius: 5px;
        padding: 10px 15px;
        border: 1px solid #ced4da;
        transition: all 0.3s;
    }
    
    .form-control:focus {
        border-color: var(--primary-color);
        box-shadow: 0 0 0 0.25rem rgba(52, 152, 219, 0.25);
    }
    
    .submit-btn {
        background-color: var(--primary-color);
        color: white;
        border: none;
        padding: 10px 20px;
        border-radius: 5px;
        font-weight: 600;
        transition: all 0.3s;
    }
    
    .submit-btn:hover {
        background-color: var(--secondary-color);
    }
    
    .card {
        border: none;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }
    
    .page-title {
        color: var(--dark-color);
        margin-bottom: 20px;
    }
</style>
@endsection

@section('content')
<div class="card">
    <div class="card-header">
        <h4 class="mb-0">{{ isset($perusahaan) ? 'Edit Perusahaan' : 'Tambah Perusahaan' }}</h4>
    </div>
    <div class="card-body">
        <form action="{{ isset($perusahaan) ? route('magang.perusahaan.update', $perusahaan->id) : route('magang.perusahaan.store') }}" method="POST">
            @csrf
            @if(isset($perusahaan))
                @method('PUT') 
            @endif
        
            <div class="mb-3">
                <label for="nama_perusahaan" class="form-label">Nama Perusahaan</label>
                <input 
                type="text" 
                name="nama_perusahaan" 
                id="nama_perusahaan" 
                class="form-control @error('nama_perusahaan') is-invalid @enderror" 
                value="{{ old('nama_perusahaan', $perusahaan->nama_perusahaan ?? '') }}" 
                required>
                @error('nama_perusahaan')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        
            <div class="mb-3">
                <label for="alamat" class="form-label">Alamat</label>
                <textarea 
                name="alamat" 
                id="alamat" 
                class="form-control @error('alamat') is-invalid @enderror" 
                rows="3" 
                required>{{ old('alamat', $perusahaan->alamat ?? '') }}</textarea>
                @error('alamat')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        
            <div class="mb-3">
                <label for="no_perusahaan" class="form-label">No. Perusahaan</label>
                <input 
                type="text" 
                name="no_perusahaan" 
                id="no_perusahaan" 
                class="form-control @error('no_perusahaan') is-invalid @enderror" 
                value="{{ old('no_perusahaan', $perusahaan->no_perusahaan ?? '') }}" 
                required>
                @error('no_perusahaan')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        
            <div class="mb-3">
                <label for="nama_pembimbing" class="form-label">Nama Pembimbing</label>
                <input 
                type="text" 
                name="nama_pembimbing" 
                id="nama_pembimbing" 
                class="form-control @error('nama_pembimbing') is-invalid @enderror" 
                value="{{ old('nama_pembimbing', $perusahaan->nama_pembimbing ?? '') }}" 
                required>
                @error('nama_pembimbing')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        
            <div class="d-flex justify-content-end">
                <a href="{{ route('magang.perusahaan.index') }}" class="btn btn-secondary me-2">Batal</a>
                <button type="submit" class="submit-btn">{{ isset($perusahaan) ? 'Update' : 'Simpan' }}</button>
            </div>
        </form>
    </div>
</div>
@endsection