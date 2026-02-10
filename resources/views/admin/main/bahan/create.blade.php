@extends('admin.layouts.main')

@section('content')
<div class="container-fluid">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h1 class="page-title">Tambah Bahan</h1>
            <p class="text-muted">Tambahkan bahan baru ke laboratorium (barang habis pakai)</p>
        </div>
        <a href="{{ route('admin.bahan.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>
    
    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-body">
                    <form action="{{ route('admin.bahan.store') }}" method="POST">
                        @csrf
                        
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="labor_id" class="form-label">Laboratorium <span class="text-danger">*</span></label>
                                <select name="labor_id" id="labor_id" class="form-select @error('labor_id') is-invalid @enderror" required>
                                    <option value="">Pilih Laboratorium</option>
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
                            
                            <div class="col-md-6">
                                <label for="nama_bahan" class="form-label">Nama Bahan <span class="text-danger">*</span></label>
                                <input type="text" name="nama_bahan" id="nama_bahan" class="form-control @error('nama_bahan') is-invalid @enderror" value="{{ old('nama_bahan') }}" placeholder="Contoh: Kabel UTP, Konektor RJ45..." required>
                                @error('nama_bahan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="row mb-3">
                            <div class="col-md-4">
                                <label for="jumlah" class="form-label">Jumlah Stok <span class="text-danger">*</span></label>
                                <input type="number" name="jumlah" id="jumlah" class="form-control @error('jumlah') is-invalid @enderror" value="{{ old('jumlah', 0) }}" min="0" required>
                                @error('jumlah')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-4">
                                <label for="satuan" class="form-label">Satuan <span class="text-danger">*</span></label>
                                <select name="satuan" id="satuan" class="form-select @error('satuan') is-invalid @enderror" required>
                                    <option value="">Pilih Satuan</option>
                                    <optgroup label="Unit/Jumlah">
                                        <option value="pcs" {{ old('satuan') == 'pcs' ? 'selected' : '' }}>pcs (Pieces)</option>
                                        <option value="unit" {{ old('satuan') == 'unit' ? 'selected' : '' }}>unit</option>
                                        <option value="buah" {{ old('satuan') == 'buah' ? 'selected' : '' }}>buah</option>
                                        <option value="set" {{ old('satuan') == 'set' ? 'selected' : '' }}>set</option>
                                        <option value="box" {{ old('satuan') == 'box' ? 'selected' : '' }}>box</option>
                                        <option value="pack" {{ old('satuan') == 'pack' ? 'selected' : '' }}>pack</option>
                                        <option value="roll" {{ old('satuan') == 'roll' ? 'selected' : '' }}>roll</option>
                                        <option value="lembar" {{ old('satuan') == 'lembar' ? 'selected' : '' }}>lembar</option>
                                    </optgroup>
                                    <optgroup label="Ukuran Berat">
                                        <option value="kg" {{ old('satuan') == 'kg' ? 'selected' : '' }}>kg (Kilogram)</option>
                                        <option value="gr" {{ old('satuan') == 'gr' ? 'selected' : '' }}>gr (Gram)</option>
                                        <option value="mg" {{ old('satuan') == 'mg' ? 'selected' : '' }}>mg (Miligram)</option>
                                    </optgroup>
                                    <optgroup label="Ukuran Volume">
                                        <option value="liter" {{ old('satuan') == 'liter' ? 'selected' : '' }}>liter</option>
                                        <option value="ml" {{ old('satuan') == 'ml' ? 'selected' : '' }}>ml (Mililiter)</option>
                                        <option value="galon" {{ old('satuan') == 'galon' ? 'selected' : '' }}>galon</option>
                                    </optgroup>
                                    <optgroup label="Ukuran Panjang">
                                        <option value="m" {{ old('satuan') == 'm' ? 'selected' : '' }}>m (Meter)</option>
                                        <option value="cm" {{ old('satuan') == 'cm' ? 'selected' : '' }}>cm (Centimeter)</option>
                                        <option value="yard" {{ old('satuan') == 'yard' ? 'selected' : '' }}>yard</option>
                                    </optgroup>
                                </select>
                                @error('satuan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-4">
                                <label for="stok_minimal" class="form-label">Stok Minimal <span class="text-danger">*</span></label>
                                <input type="number" name="stok_minimal" id="stok_minimal" class="form-control @error('stok_minimal') is-invalid @enderror" value="{{ old('stok_minimal', 5) }}" min="0" required>
                                @error('stok_minimal')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">Akan ditampilkan peringatan jika stok dibawah nilai ini</small>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="keterangan" class="form-label">Keterangan</label>
                            <textarea name="keterangan" id="keterangan" rows="3" class="form-control @error('keterangan') is-invalid @enderror" placeholder="Keterangan tambahan (opsional)">{{ old('keterangan') }}</textarea>
                            @error('keterangan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-lg me-1"></i> Simpan
                            </button>
                            <a href="{{ route('admin.bahan.index') }}" class="btn btn-secondary">
                                <i class="bi bi-x me-1"></i> Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        
        <div class="col-lg-4">
            <div class="card shadow-sm">
                <div class="card-header bg-info text-white">
                    <h5 class="card-title mb-0"><i class="bi bi-info-circle me-2"></i>Tentang Bahan</h5>
                </div>
                <div class="card-body">
                    <div class="alert alert-light border">
                        <h6 class="fw-bold"><i class="bi bi-box-seam me-2"></i>Bahan adalah barang habis pakai</h6>
                        <ul class="mb-0 ps-3">
                            <li>Stok berkurang setelah digunakan</li>
                            <li>Tidak memiliki status kerusakan</li>
                            <li>Contoh: kabel, konektor, tinta, kertas</li>
                        </ul>
                    </div>
                    <hr>
                    <p class="text-muted small mb-0">
                        <i class="bi bi-lightbulb me-1"></i>
                        <strong>Tips:</strong> Atur stok minimal untuk mendapat notifikasi ketika stok hampir habis.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
