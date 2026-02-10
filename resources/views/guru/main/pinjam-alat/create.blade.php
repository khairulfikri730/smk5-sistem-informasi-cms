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
    
    .inventaris-select-card {
        border: 2px solid #e0e0e0;
        border-radius: var(--radius);
        padding: 1rem;
        cursor: pointer;
        transition: all 0.2s ease;
        margin-bottom: 1rem;
    }
    
    .inventaris-select-card:hover {
        border-color: var(--secondary);
        background-color: #f8f9fa;
    }
    
    .inventaris-select-card.selected {
        border-color: var(--secondary);
        background-color: var(--secondary-light);
    }
    
    .inventaris-select-card input[type="radio"] {
        display: none;
    }
    
    .item-info {
        display: flex;
        align-items: center;
        gap: 1rem;
    }
    
    .item-image {
        width: 60px;
        height: 60px;
        object-fit: cover;
        border-radius: 8px;
        background-color: #f0f0f0;
    }
    
    .item-details h6 {
        margin-bottom: 0.25rem;
        font-weight: 600;
    }
    
    .item-details small {
        color: var(--text-muted);
    }
    
    .item-stock {
        text-align: right;
    }
    
    .info-alert {
        background-color: #e7f3ff;
        border-left: 4px solid #0d6efd;
        padding: 1rem;
        border-radius: 0 var(--radius) var(--radius) 0;
        margin-bottom: 1.5rem;
    }
    
    .filter-section {
        background-color: #f8f9fa;
        border-radius: var(--radius);
        padding: 1rem;
        margin-bottom: 1.5rem;
    }
</style>
@endsection

@section('content')
<div class="container-fluid">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h1 class="page-title">{{ $header }}</h1>
            <p class="text-muted">Isi form berikut untuk mengajukan peminjaman alat laboratorium</p>
        </div>
        <a href="{{ route('guru.pinjam-alat.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-2"></i>Kembali
        </a>
    </div>
    
    <div class="info-alert">
        <i class="bi bi-info-circle me-2"></i>
        <strong>Informasi:</strong> 
        Peminjaman alat memerlukan persetujuan admin laboratorium. Maksimal peminjaman adalah <strong>{{ $maxBorrowDays }} hari</strong>.
        @if(!$allowTakeHome)
        <br><small class="text-muted">Catatan: Alat hanya dapat digunakan di dalam laboratorium.</small>
        @endif
    </div>
    
    <div class="form-card">
        <form action="{{ route('guru.pinjam-alat.store') }}" method="POST" id="pinjamForm">
            @csrf
            
            <!-- Section: Pilih Alat -->
            <div class="form-section">
                <h5 class="form-section-title">
                    <i class="bi bi-box-seam me-2"></i>Pilih Alat
                </h5>
                
                <!-- Filter -->
                <div class="filter-section">
                    <div class="row">
                        <div class="col-md-6">
                            <label for="filterLabor" class="form-label">Filter Laboratorium</label>
                            <select class="form-select" id="filterLabor">
                                <option value="">Semua Laboratorium</option>
                                @foreach($laborList as $labor)
                                    <option value="{{ $labor->nama_labor }}">{{ $labor->nama_labor }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="searchAlat" class="form-label">Cari Alat</label>
                            <input type="text" class="form-control" id="searchAlat" placeholder="Ketik nama alat...">
                        </div>
                    </div>
                </div>
                
                <input type="hidden" name="inventaris_id" id="inventaris_id" required>
                @error('inventaris_id')
                    <div class="alert alert-danger">{{ $message }}</div>
                @enderror
                
                <div class="row" id="inventarisList">
                    @foreach($inventaris as $item)
                    <div class="col-md-6 inventaris-item" 
                         data-lokasi="{{ $item->lokasi }}" 
                         data-nama="{{ strtolower($item->nama_inventaris) }}">
                        <label class="inventaris-select-card w-100">
                            <input type="radio" name="inventaris_radio" value="{{ $item->id }}">
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="item-info">
                                    @if($item->gambar)
                                        <img src="{{ asset('storage/' . $item->gambar) }}" alt="{{ $item->nama_inventaris }}" class="item-image">
                                    @else
                                        <div class="item-image d-flex align-items-center justify-content-center">
                                            <i class="bi bi-box text-muted"></i>
                                        </div>
                                    @endif
                                    <div class="item-details">
                                        <h6>{{ $item->nama_inventaris }}</h6>
                                        <small>{{ $item->lokasi }} | {{ $item->kategori }}</small>
                                    </div>
                                </div>
                                <div class="item-stock">
                                    <span class="badge bg-success">{{ $item->jumlah }} tersedia</span>
                                </div>
                            </div>
                        </label>
                    </div>
                    @endforeach
                </div>
                
                @if($inventaris->isEmpty())
                <div class="text-center py-4">
                    <i class="bi bi-box-seam text-muted" style="font-size: 3rem;"></i>
                    <p class="text-muted mt-2">Tidak ada alat yang tersedia untuk dipinjam saat ini</p>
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
                        <label for="jumlah" class="form-label">Jumlah <span class="text-danger">*</span></label>
                        <input type="number" class="form-control @error('jumlah') is-invalid @enderror" 
                               id="jumlah" name="jumlah" min="1" max="{{ \App\Models\LabSetting::maxItemsPerBorrow() }}" 
                               value="{{ old('jumlah', 1) }}" required>
                        @error('jumlah')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">Maksimal {{ \App\Models\LabSetting::maxItemsPerBorrow() }} unit per peminjaman</small>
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
                    
                    <div class="col-md-6 mb-3">
                        <label for="tanggal_peminjaman" class="form-label">Tanggal Peminjaman <span class="text-danger">*</span></label>
                        <input type="date" class="form-control @error('tanggal_peminjaman') is-invalid @enderror" 
                               id="tanggal_peminjaman" name="tanggal_peminjaman" 
                               min="{{ date('Y-m-d') }}" value="{{ old('tanggal_peminjaman', date('Y-m-d')) }}" required>
                        @error('tanggal_peminjaman')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label for="tanggal_kembali" class="form-label">Tanggal Pengembalian <span class="text-danger">*</span></label>
                        <input type="date" class="form-control @error('tanggal_kembali') is-invalid @enderror" 
                               id="tanggal_kembali" name="tanggal_kembali" 
                               min="{{ date('Y-m-d') }}" value="{{ old('tanggal_kembali') }}" required>
                        @error('tanggal_kembali')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">Maksimal {{ $maxBorrowDays }} hari dari tanggal peminjaman</small>
                    </div>
                    
                    @if($allowTakeHome)
                    <div class="col-md-6 mb-3">
                        <label for="lokasi_penggunaan" class="form-label">Lokasi Penggunaan</label>
                        <select class="form-select @error('lokasi_penggunaan') is-invalid @enderror" 
                                id="lokasi_penggunaan" name="lokasi_penggunaan">
                            <option value="dalam_lab" {{ old('lokasi_penggunaan') == 'dalam_lab' ? 'selected' : '' }}>Di dalam Laboratorium</option>
                            <option value="dibawa_pulang" {{ old('lokasi_penggunaan') == 'dibawa_pulang' ? 'selected' : '' }}>Dibawa Pulang</option>
                        </select>
                        @error('lokasi_penggunaan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    @endif
                </div>
                
                <div class="mb-3">
                    <label for="tujuan" class="form-label">Tujuan/Keperluan <span class="text-danger">*</span></label>
                    <textarea class="form-control @error('tujuan') is-invalid @enderror" 
                              id="tujuan" name="tujuan" rows="3" 
                              placeholder="Jelaskan tujuan peminjaman alat ini..." required>{{ old('tujuan') }}</textarea>
                    @error('tujuan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            
            <!-- Submit -->
            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('guru.pinjam-alat.index') }}" class="btn btn-outline-secondary">Batal</a>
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
    // Selection logic using event delegation matches
    document.addEventListener('change', function(e) {
        if (e.target.name === 'inventaris_radio') {
            const id = e.target.value;
            
            // Set hidden input
            document.getElementById('inventaris_id').value = id;
            
            // Remove selection from all
            document.querySelectorAll('.inventaris-select-card').forEach(card => {
                card.classList.remove('selected');
            });
            
            // Add selection class to parent label
            e.target.closest('.inventaris-select-card').classList.add('selected');
        }
    });
    
    // Filter functionality
    document.getElementById('filterLabor').addEventListener('change', filterItems);
    document.getElementById('searchAlat').addEventListener('input', filterItems);
    
    function filterItems() {
        const laborFilter = document.getElementById('filterLabor').value.toLowerCase();
        const searchFilter = document.getElementById('searchAlat').value.toLowerCase();
        
        document.querySelectorAll('.inventaris-item').forEach(item => {
            const lokasi = item.dataset.lokasi.toLowerCase();
            const nama = item.dataset.nama;
            
            let show = true;
            if (laborFilter && !lokasi.includes(laborFilter)) show = false;
            if (searchFilter && !nama.includes(searchFilter)) show = false;
            
            item.style.display = show ? 'block' : 'none';
        });
    }
    
    // Date validation
    document.getElementById('tanggal_peminjaman').addEventListener('change', function() {
        const maxDays = {{ $maxBorrowDays }};
        const pinjamDate = new Date(this.value);
        const maxKembali = new Date(pinjamDate);
        maxKembali.setDate(maxKembali.getDate() + maxDays);
        
        const kembaliInput = document.getElementById('tanggal_kembali');
        kembaliInput.min = this.value;
        kembaliInput.max = maxKembali.toISOString().split('T')[0];
    });
    
    // Form validation
    document.getElementById('pinjamForm').addEventListener('submit', function(e) {
        const inventarisId = document.getElementById('inventaris_id').value;
        if (!inventarisId) {
            e.preventDefault();
            Swal.fire({
                title: 'Peringatan',
                text: 'Silakan pilih alat yang ingin dipinjam',
                icon: 'warning',
                confirmButtonColor: '#4ecdc4'
            });
        }
    });
</script>
@endsection
