@extends('admin.layouts.main')

@section('css')
<style>
    .settings-card {
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        padding: 2rem;
        max-width: 800px;
        margin: 0 auto;
    }
    
    .setting-group {
        border-bottom: 1px solid #e9ecef;
        padding-bottom: 1.5rem;
        margin-bottom: 1.5rem;
    }
    
    .setting-group:last-child {
        border-bottom: none;
        padding-bottom: 0;
        margin-bottom: 0;
    }
    
    .form-switch .form-check-input {
        width: 3em;
        height: 1.5em;
    }
    
    .danger-zone {
        border: 1px solid #f8d7da;
        background-color: #fff3cd;
        padding: 1.5rem;
        border-radius: 8px;
        margin-top: 2rem;
    }
</style>
@endsection

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0">Pengaturan Laboratorium</h1>
            <p class="text-muted mb-0">Konfigurasi sistem peminjaman dan aturan laboratorium</p>
        </div>
    </div>
    
    <div class="settings-card">
        <form action="{{ route('admin.lab-settings.update') }}" method="POST">
            @csrf
            
            <!-- Kebijakan Peminjaman -->
            <div class="setting-group">
                <h5 class="mb-3 text-primary"><i class="bi bi-shield-check me-2"></i>Kebijakan Peminjaman</h5>
                
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <label class="form-check-label fw-bold" for="allow_take_home">Izinkan Alat Dibawa Pulang</label>
                        <p class="text-muted small mb-0">Jika diaktifkan, siswa dapat memilih opsi "Dibawa Pulang" saat meminjam alat.</p>
                    </div>
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" id="allow_take_home" name="allow_take_home" value="1" 
                            {{ \App\Models\LabSetting::allowTakeHome() ? 'checked' : '' }}>
                    </div>
                </div>
                
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <label class="form-check-label fw-bold" for="require_approval">Wajib Persetujuan Admin</label>
                        <p class="text-muted small mb-0">Semua peminjaman harus disetujui admin sebelum statusnya menjadi aktif.</p>
                    </div>
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" id="require_approval" name="require_approval" value="1"
                            {{ \App\Models\LabSetting::get('require_approval', 1) ? 'checked' : '' }}>
                    </div>
                </div>
            </div>
            
            <!-- Batasan Peminjaman -->
            <div class="setting-group">
                <h5 class="mb-3 text-primary"><i class="bi bi-hourglass-split me-2"></i>Batasan Peminjaman</h5>
                
                <div class="row g-3 align-items-center mb-3">
                    <div class="col-md-8">
                        <label class="form-label fw-bold mb-0">Maksimal Jumlah Alat</label>
                        <p class="text-muted small mb-0">Jumlah maksimal item yang boleh dipinjam dalam satu transaksi.</p>
                    </div>
                    <div class="col-md-4">
                        <div class="input-group">
                            <input type="number" class="form-control" name="max_items_per_borrow" min="1" 
                                value="{{ \App\Models\LabSetting::maxItemsPerBorrow() }}">
                            <span class="input-group-text">Unit</span>
                        </div>
                    </div>
                </div>
                
                <div class="row g-3 align-items-center">
                    <div class="col-md-8">
                        <label class="form-label fw-bold mb-0">Maksimal Durasi Peminjaman</label>
                        <p class="text-muted small mb-0">Batas waktu maksimal alat boleh dipinjam (dalam hari).</p>
                    </div>
                    <div class="col-md-4">
                        <div class="input-group">
                            <input type="number" class="form-control" name="max_borrow_days" min="1" 
                                value="{{ \App\Models\LabSetting::get('max_borrow_days', 7) }}">
                            <span class="input-group-text">Hari</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="d-flex justify-content-end mt-4">
                <button type="reset" class="btn btn-outline-secondary me-2">Reset</button>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save me-2"></i>Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
