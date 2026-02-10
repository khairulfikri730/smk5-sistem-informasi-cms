@extends('admin.layouts.main')

@section('content')
<div class="container-fluid">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h1 class="page-title">Edit Bahan</h1>
            <p class="text-muted">Edit data bahan laboratorium</p>
        </div>
        <a href="{{ route('admin.bahan.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>
    
    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-body">
                    <form action="{{ route('admin.bahan.update', $bahan->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="labor_id" class="form-label">Laboratorium <span class="text-danger">*</span></label>
                                <select name="labor_id" id="labor_id" class="form-select @error('labor_id') is-invalid @enderror" required>
                                    <option value="">Pilih Laboratorium</option>
                                    @foreach($laborList as $labor)
                                        <option value="{{ $labor->id }}" {{ old('labor_id', $bahan->labor_id) == $labor->id ? 'selected' : '' }}>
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
                                <input type="text" name="nama_bahan" id="nama_bahan" class="form-control @error('nama_bahan') is-invalid @enderror" value="{{ old('nama_bahan', $bahan->nama_bahan) }}" required>
                                @error('nama_bahan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="row mb-3">
                            <div class="col-md-4">
                                <label for="jumlah" class="form-label">Jumlah Stok <span class="text-danger">*</span></label>
                                <input type="number" name="jumlah" id="jumlah" class="form-control @error('jumlah') is-invalid @enderror" value="{{ old('jumlah', $bahan->jumlah) }}" min="0" required>
                                @error('jumlah')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-4">
                                <label for="satuan" class="form-label">Satuan <span class="text-danger">*</span></label>
                                <select name="satuan" id="satuan" class="form-select @error('satuan') is-invalid @enderror" required>
                                    <option value="">Pilih Satuan</option>
                                    <optgroup label="Unit/Jumlah">
                                        <option value="pcs" {{ old('satuan', $bahan->satuan) == 'pcs' ? 'selected' : '' }}>pcs (Pieces)</option>
                                        <option value="unit" {{ old('satuan', $bahan->satuan) == 'unit' ? 'selected' : '' }}>unit</option>
                                        <option value="buah" {{ old('satuan', $bahan->satuan) == 'buah' ? 'selected' : '' }}>buah</option>
                                        <option value="set" {{ old('satuan', $bahan->satuan) == 'set' ? 'selected' : '' }}>set</option>
                                        <option value="box" {{ old('satuan', $bahan->satuan) == 'box' ? 'selected' : '' }}>box</option>
                                        <option value="pack" {{ old('satuan', $bahan->satuan) == 'pack' ? 'selected' : '' }}>pack</option>
                                        <option value="roll" {{ old('satuan', $bahan->satuan) == 'roll' ? 'selected' : '' }}>roll</option>
                                        <option value="lembar" {{ old('satuan', $bahan->satuan) == 'lembar' ? 'selected' : '' }}>lembar</option>
                                    </optgroup>
                                    <optgroup label="Ukuran Berat">
                                        <option value="kg" {{ old('satuan', $bahan->satuan) == 'kg' ? 'selected' : '' }}>kg (Kilogram)</option>
                                        <option value="gr" {{ old('satuan', $bahan->satuan) == 'gr' ? 'selected' : '' }}>gr (Gram)</option>
                                        <option value="mg" {{ old('satuan', $bahan->satuan) == 'mg' ? 'selected' : '' }}>mg (Miligram)</option>
                                    </optgroup>
                                    <optgroup label="Ukuran Volume">
                                        <option value="liter" {{ old('satuan', $bahan->satuan) == 'liter' ? 'selected' : '' }}>liter</option>
                                        <option value="ml" {{ old('satuan', $bahan->satuan) == 'ml' ? 'selected' : '' }}>ml (Mililiter)</option>
                                        <option value="galon" {{ old('satuan', $bahan->satuan) == 'galon' ? 'selected' : '' }}>galon</option>
                                    </optgroup>
                                    <optgroup label="Ukuran Panjang">
                                        <option value="m" {{ old('satuan', $bahan->satuan) == 'm' ? 'selected' : '' }}>m (Meter)</option>
                                        <option value="cm" {{ old('satuan', $bahan->satuan) == 'cm' ? 'selected' : '' }}>cm (Centimeter)</option>
                                        <option value="yard" {{ old('satuan', $bahan->satuan) == 'yard' ? 'selected' : '' }}>yard</option>
                                    </optgroup>
                                </select>
                                @error('satuan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-4">
                                <label for="stok_minimal" class="form-label">Stok Minimal <span class="text-danger">*</span></label>
                                <input type="number" name="stok_minimal" id="stok_minimal" class="form-control @error('stok_minimal') is-invalid @enderror" value="{{ old('stok_minimal', $bahan->stok_minimal ?? 5) }}" min="0" required>
                                @error('stok_minimal')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">Peringatan stok rendah</small>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="keterangan" class="form-label">Keterangan</label>
                            <textarea name="keterangan" id="keterangan" rows="3" class="form-control @error('keterangan') is-invalid @enderror" placeholder="Keterangan tambahan (opsional)">{{ old('keterangan', $bahan->keterangan) }}</textarea>
                            @error('keterangan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-lg me-1"></i> Update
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
            <!-- Current Stock Status -->
            <div class="card shadow-sm mb-3">
                <div class="card-header {{ $bahan->isStokHabis() ? 'bg-danger' : ($bahan->isStokRendah() ? 'bg-warning' : 'bg-success') }} text-white">
                    <h5 class="card-title mb-0"><i class="bi bi-box-seam me-2"></i>Status Stok</h5>
                </div>
                <div class="card-body text-center">
                    <h2 class="mb-1">{{ $bahan->jumlah }} {{ $bahan->satuan }}</h2>
                    <span class="badge {{ $bahan->status_stok_badge_class }}">{{ $bahan->status_stok }}</span>
                    @if($bahan->isStokRendah() && !$bahan->isStokHabis())
                        <p class="text-muted small mt-2 mb-0">
                            <i class="bi bi-exclamation-triangle me-1"></i>
                            Stok di bawah minimal ({{ $bahan->stok_minimal ?? 5 }})
                        </p>
                    @endif
                </div>
            </div>
            
            <div class="card shadow-sm">
                <div class="card-header bg-info text-white">
                    <h5 class="card-title mb-0"><i class="bi bi-info-circle me-2"></i>Tentang Bahan</h5>
                </div>
                <div class="card-body">
                    <p class="text-muted small mb-0">
                        Bahan adalah barang habis pakai yang stoknya berkurang setelah digunakan (contoh: kabel, konektor).
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
