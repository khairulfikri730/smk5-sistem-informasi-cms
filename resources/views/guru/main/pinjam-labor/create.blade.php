@extends('guru.layouts.main')

@section('css')
<style>
    .form-card {
        border-radius: var(--radius);
        background-color: #fff;
        box-shadow: var(--shadow);
        padding: 2rem;
    }
    
    .form-section {
        margin-bottom: 2rem;
    }
    
    .form-section-title {
        font-size: 1.1rem;
        font-weight: 600;
        color: var(--primary);
        margin-bottom: 1rem;
        padding-bottom: 0.5rem;
        border-bottom: 2px solid var(--secondary-light);
    }
    
    .labor-select-card {
        border: 2px solid #e0e0e0;
        border-radius: var(--radius);
        padding: 1rem;
        cursor: pointer;
        transition: all 0.2s ease;
        margin-bottom: 1rem;
    }
    
    .labor-select-card:hover {
        border-color: var(--secondary);
        background-color: #f8f9fa;
    }
    
    .labor-select-card.selected {
        border-color: var(--secondary);
        background-color: var(--secondary-light);
    }
    
    .labor-select-card input[type="radio"] {
        display: none;
    }
    
    .room-info {
        display: flex;
        align-items: center;
        gap: 1rem;
    }
    
    .room-icon {
        width: 50px;
        height: 50px;
        border-radius: 8px;
        background: linear-gradient(135deg, var(--secondary) 0%, var(--primary) 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
    }
    
    .room-icon i {
        font-size: 1.5rem;
    }
    
    .room-details h6 {
        margin-bottom: 0.25rem;
        font-weight: 600;
    }
    
    .room-details small {
        color: var(--text-muted);
    }
    
    .info-alert {
        background-color: #e7f3ff;
        border-left: 4px solid #0d6efd;
        padding: 1rem;
        border-radius: 0 var(--radius) var(--radius) 0;
        margin-bottom: 1.5rem;
    }
</style>
@endsection

@section('content')
<div class="container-fluid">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h1 class="page-title">{{ $header }}</h1>
            <p class="text-muted">Isi form berikut untuk mengajukan peminjaman ruangan laboratorium</p>
        </div>
        <a href="{{ route('guru.pinjam-labor.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-2"></i>Kembali
        </a>
    </div>
    
    <div class="info-alert">
        <i class="bi bi-info-circle me-2"></i>
        <strong>Informasi:</strong> 
        Peminjaman ruangan memerlukan persetujuan admin laboratorium. Pastikan untuk memilih waktu yang tidak bentrok dengan jadwal lain.
    </div>
    
    <div class="form-card">
        <form action="{{ route('guru.pinjam-labor.store') }}" method="POST" id="pinjamForm">
            @csrf
            
            <!-- Section: Pilih Ruangan -->
            <div class="form-section">
                <h5 class="form-section-title">
                    <i class="bi bi-building me-2"></i>Pilih Ruangan Laboratorium
                </h5>
                
                <input type="hidden" name="labor_id" id="labor_id" required>
                @error('labor_id')
                    <div class="alert alert-danger">{{ $message }}</div>
                @enderror
                
                <div class="row" id="laborList">
                    @foreach($laborList as $labor)
                    <div class="col-md-6">
                        <label class="labor-select-card w-100">
                            <input type="radio" name="labor_radio" value="{{ $labor->id }}">
                            <div class="room-info">
                                <div class="room-icon">
                                    <i class="bi bi-building"></i>
                                </div>
                                <div class="room-details">
                                    <h6>{{ $labor->nama_labor }}</h6>
                                    <small>Kapasitas: {{ $labor->kapasitas ?? '-' }} orang</small>
                                </div>
                            </div>
                        </label>
                    </div>
                    @endforeach
                </div>
                
                @if($laborList->isEmpty())
                <div class="text-center py-4">
                    <i class="bi bi-building text-muted" style="font-size: 3rem;"></i>
                    <p class="text-muted mt-2">Tidak ada ruangan laboratorium yang tersedia</p>
                </div>
                @endif
            </div>
            
            <!-- Section: Detail Peminjaman -->
            <div class="form-section">
                <h5 class="form-section-title">
                    <i class="bi bi-calendar-check me-2"></i>Detail Peminjaman
                </h5>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="tanggal" class="form-label">Tanggal <span class="text-danger">*</span></label>
                        <input type="date" class="form-control @error('tanggal') is-invalid @enderror" 
                               id="tanggal" name="tanggal" 
                               min="{{ date('Y-m-d') }}" value="{{ old('tanggal', date('Y-m-d')) }}" required>
                        @error('tanggal')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="col-md-3 mb-3">
                        <label for="waktu_mulai" class="form-label">Waktu Mulai <span class="text-danger">*</span></label>
                        <input type="time" class="form-control @error('waktu_mulai') is-invalid @enderror" 
                               id="waktu_mulai" name="waktu_mulai" 
                               value="{{ old('waktu_mulai', '08:00') }}" required>
                        @error('waktu_mulai')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="col-md-3 mb-3">
                        <label for="waktu_selesai" class="form-label">Waktu Selesai <span class="text-danger">*</span></label>
                        <input type="time" class="form-control @error('waktu_selesai') is-invalid @enderror" 
                               id="waktu_selesai" name="waktu_selesai" 
                               value="{{ old('waktu_selesai', '10:00') }}" required>
                        @error('waktu_selesai')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label for="kelas_praktikum" class="form-label">Kelas Praktikum</label>
                        <input type="text" class="form-control @error('kelas_praktikum') is-invalid @enderror" 
                               id="kelas_praktikum" name="kelas_praktikum" 
                               value="{{ old('kelas_praktikum') }}" 
                               placeholder="Contoh: XII RPL 1">
                        @error('kelas_praktikum')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">Masukkan kelas jika untuk kegiatan praktikum</small>
                    </div>
                </div>
                
                <div class="mb-3">
                    <label for="keperluan" class="form-label">Keperluan <span class="text-danger">*</span></label>
                    <textarea class="form-control @error('keperluan') is-invalid @enderror" 
                              id="keperluan" name="keperluan" rows="3" 
                              placeholder="Jelaskan keperluan penggunaan ruangan..." required>{{ old('keperluan') }}</textarea>
                    @error('keperluan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            
            <!-- Submit -->
            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('guru.pinjam-labor.index') }}" class="btn btn-outline-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-send me-2"></i>Ajukan Peminjaman
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('script')
<script>
    // Selection logic using event delegation
    document.addEventListener('change', function(e) {
        if (e.target.name === 'labor_radio') {
            const id = e.target.value;
            
            // Set hidden input
            document.getElementById('labor_id').value = id;
            
            // Remove selection from all
            document.querySelectorAll('.labor-select-card').forEach(card => {
                card.classList.remove('selected');
            });
            
            // Add selection class to parent label
            e.target.closest('.labor-select-card').classList.add('selected');
        }
    });
    
    // Form validation
    document.getElementById('pinjamForm').addEventListener('submit', function(e) {
        const laborId = document.getElementById('labor_id').value;
        if (!laborId) {
            e.preventDefault();
            Swal.fire({
                title: 'Peringatan',
                text: 'Silakan pilih ruangan laboratorium yang ingin dipinjam',
                icon: 'warning',
                confirmButtonColor: '#4ecdc4'
            });
        }
    });
    
    // Time validation
    document.getElementById('waktu_selesai').addEventListener('change', function() {
        const waktuMulai = document.getElementById('waktu_mulai').value;
        const waktuSelesai = this.value;
        
        if (waktuSelesai <= waktuMulai) {
            Swal.fire({
                title: 'Peringatan',
                text: 'Waktu selesai harus lebih besar dari waktu mulai',
                icon: 'warning',
                confirmButtonColor: '#4ecdc4'
            });
            this.value = '';
        }
    });
</script>
@endsection
