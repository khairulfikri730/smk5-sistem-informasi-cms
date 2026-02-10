@extends('admin.layouts.main')

@section('content')
<div class="container-fluid">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0">{{ $header }}</h1>
            <p class="text-muted mb-0">Form input laporan kerusakan alat</p>
        </div>
        <a href="{{ route('admin.kelola.laporan') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-2"></i>Kembali
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ route('admin.kelola.laporan.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Nama Pelapor <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('nama_pelapor') is-invalid @enderror" 
                               name="nama_pelapor" 
                               value="{{ old('nama_pelapor', auth()->user()->nama) }}" 
                               placeholder="Contoh: Budi Santoso"
                               readonly>
                        @error('nama_pelapor')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">Data pelapor dari akun yang login</small>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Kelas Pelapor</label>
                        <input type="text" class="form-control @error('kelas') is-invalid @enderror" 
                               name="kelas" 
                               value="{{ old('kelas') }}" 
                               placeholder="Contoh: XII IPA 1">
                        @error('kelas')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Tanggal Kejadian/Laporan <span class="text-danger">*</span></label>
                        <input type="date" class="form-control @error('tanggal_laporan') is-invalid @enderror" 
                               name="tanggal_laporan" 
                               value="{{ old('tanggal_laporan', date('Y-m-d')) }}">
                        @error('tanggal_laporan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Laboratorium <span class="text-danger">*</span></label>
                        <select name="labor_id" id="laborSelect" class="form-select @error('labor_id') is-invalid @enderror">
                            <option value="">-- Pilih Laboratorium --</option>
                            @foreach($laborList as $labor)
                            <option value="{{ $labor->id }}" {{ old('labor_id') == $labor->id ? 'selected' : '' }}
                                    data-labor-name="{{ $labor->nama_labor }}">
                                {{ $labor->nama_labor }}
                            </option>
                            @endforeach
                        </select>
                        @error('labor_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Alat yang Rusak <span class="text-danger">*</span></label>
                        <select name="inventaris_id" id="inventarisSelect" class="form-select @error('inventaris_id') is-invalid @enderror">
                            <option value="">-- Pilih Alat --</option>
                            @foreach($inventaris as $item)
                            <option value="{{ $item->id }}" 
                                    {{ old('inventaris_id') == $item->id ? 'selected' : '' }}
                                    data-labor-id="{{ $item->labor_id }}"
                                    data-nama="{{ $item->nama_inventaris }}">
                                {{ $item->nama_inventaris }} ({{ $item->labor->nama_labor ?? 'N/A' }})
                            </option>
                            @endforeach
                        </select>
                        @error('inventaris_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">Alat akan difilter berdasarkan laboratorium yang dipilih</small>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Tingkat Kerusakan <span class="text-danger">*</span></label>
                        <select name="tingkat_kerusakan" class="form-select @error('tingkat_kerusakan') is-invalid @enderror">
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
                        <small class="text-muted">Kerusakan Sedang/Berat akan dikirim ke Kepala Sekolah</small>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Laporkan Kepada <span class="text-muted">(Opsional - jika tidak dipilih, akan menggunakan aturan default)</span></label>
                    <div class="border rounded p-3 bg-light">
                        @foreach($users as $user)
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="notify_to[]" value="{{ $user->id }}" 
                                   id="notify_{{ $user->id }}"
                                   {{ is_array(old('notify_to')) && in_array($user->id, old('notify_to')) ? 'checked' : '' }}>
                            <label class="form-check-label" for="notify_{{ $user->id }}">
                                <strong>{{ $user->nama }}</strong> - <span class="badge bg-primary">{{ $user->role_label }}</span>
                            </label>
                        </div>
                        @endforeach
                    </div>
                    <small class="text-muted">
                        <i class="bi bi-info-circle me-1"></i>
                        Pilih penerima laporan spesifik. Jika tidak ada yang dipilih, laporan akan otomatis dikirim ke Kepala Lab & Wakasek Akademik. 
                        Untuk kerusakan tingkat Sedang/Berat akan otomatis ditambahkan Kepala Sekolah.
                    </small>
                </div>

                <div class="mb-3">
                    <label class="form-label">Deskripsi Kerusakan <span class="text-danger">*</span></label>
                    <textarea class="form-control @error('deskripsi_kerusakan') is-invalid @enderror" 
                              name="deskripsi_kerusakan" 
                              rows="4" 
                              placeholder="Jelaskan detail kerusakan...">{{ old('deskripsi_kerusakan') }}</textarea>
                    @error('deskripsi_kerusakan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Foto Kerusakan (Opsional)</label>
                    <input type="file" class="form-control @error('foto') is-invalid @enderror" 
                           name="foto" 
                           accept="image/jpeg,image/png,image/jpg">
                    @error('foto')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <small class="text-muted">Format: JPG, PNG. Maks: 2MB</small>
                </div>

                <div class="alert alert-info">
                    <i class="bi bi-info-circle me-2"></i>
                    <strong>Informasi:</strong>
                    <ul class="mb-0 mt-2">
                        <li>Data pelapor otomatis terisi dari akun yang sedang login</li>
                        <li>Laboratorium dan alat saling terhubung untuk memudahkan pemilihan</li>
                        <li>Notifikasi akan dikirim otomatis kepada pihak yang dipilih atau sesuai aturan default</li>
                    </ul>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('admin.kelola.laporan') }}" class="btn btn-secondary">
                        <i class="bi bi-x-circle me-2"></i>Batal
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-send me-2"></i>Simpan & Kirim Notifikasi
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const laborSelect = document.getElementById('laborSelect');
    const inventarisSelect = document.getElementById('inventarisSelect');
    const allInventarisOptions = Array.from(inventarisSelect.options);
    
    // Filter inventaris based on selected labor
    laborSelect.addEventListener('change', function() {
        const selectedLaborId = this.value;
        
        // Reset inventaris select
        inventarisSelect.innerHTML = '<option value="">-- Pilih Alat --</option>';
        
        if (selectedLaborId) {
            // Filter options by labor_id
            const filteredOptions = allInventarisOptions.filter(option => {
                return option.getAttribute('data-labor-id') == selectedLaborId;
            });
            
            filteredOptions.forEach(option => {
                inventarisSelect.appendChild(option.cloneNode(true));
            });
            
            if (filteredOptions.length === 0) {
                const noDataOption = document.createElement('option');
                noDataOption.value = '';
                noDataOption.textContent = '-- Tidak ada alat di laboratorium ini --';
                noDataOption.disabled = true;
                inventarisSelect.appendChild(noDataOption);
            }
        } else {
            // If no labor selected, show all options
            allInventarisOptions.forEach(option => {
                if (option.value !== '') {
                    inventarisSelect.appendChild(option.cloneNode(true));
                }
            });
        }
    });
    
    // Trigger change event if there's an old value
    @if(old('labor_id'))
    laborSelect.value = "{{ old('labor_id') }}";
    laborSelect.dispatchEvent(new Event('change'));
    
    // Restore selected inventaris after filtering
    setTimeout(() => {
        inventarisSelect.value = "{{ old('inventaris_id') }}";
    }, 100);
    @endif
});
</script>
@endpush
@endsection
