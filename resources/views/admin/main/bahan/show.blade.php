@extends('admin.layouts.main')

@section('css')
<style>
    .detail-card {
        border-radius: var(--radius-lg);
        box-shadow: var(--shadow);
        overflow: hidden;
        border: none;
    }
    
    .detail-header {
        background: linear-gradient(135deg, var(--primary), var(--primary-dark));
        color: white;
        padding: 2rem;
    }
    
    .detail-info-item {
        padding: 1.25rem;
        border-bottom: 1px solid rgba(0,0,0,0.05);
    }
    
    .detail-info-item:last-child {
        border-bottom: none;
    }
    
    .detail-label {
        font-weight: 600;
        color: var(--text-muted);
        font-size: 0.85rem;
        text-uppercase;
        margin-bottom: 0.25rem;
    }
    
    .detail-value {
        font-size: 1.1rem;
        color: var(--text-dark);
        font-weight: 500;
    }
    
    .stock-display {
        background-color: var(--bg-light);
        border-radius: var(--radius);
        padding: 1.5rem;
        text-align: center;
        border: 1px solid var(--bg-gray);
    }
    
    .stock-number {
        font-size: 2.5rem;
        font-weight: 700;
        margin-bottom: 0;
    }
    
    .stock-unit {
        font-size: 1.1rem;
        color: var(--text-muted);
    }
</style>
@endsection

@section('content')
<div class="container-fluid">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h1 class="page-title">Detail Bahan</h1>
            <p class="text-muted">Informasi lengkap bahan habis pakai</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.bahan.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left me-1"></i> Kembali
            </a>
            <a href="{{ route('admin.bahan.edit', $bahan->id) }}" class="btn btn-warning">
                <i class="bi bi-pencil-square me-1"></i> Edit
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card detail-card mb-4">
                <div class="detail-header">
                    <div class="row align-items-center">
                        <div class="col">
                            <h2 class="mb-1">{{ $bahan->nama_bahan }}</h2>
                            <p class="mb-0 opacity-75"><i class="bi bi-building me-1"></i> {{ $bahan->labor->nama_labor ?? '-' }}</p>
                        </div>
                        <div class="col-auto">
                            <span class="badge {{ $bahan->status_stok_badge_class }} fs-6">
                                {{ $bahan->status_stok }}
                            </span>
                        </div>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="detail-info-item">
                        <p class="detail-label">Stok Saat Ini</p>
                        <p class="detail-value">{{ $bahan->jumlah }} {{ $bahan->satuan }}</p>
                    </div>
                    <div class="detail-info-item">
                        <p class="detail-label">Stok Minimal</p>
                        <p class="detail-value text-warning">{{ $bahan->stok_minimal }} {{ $bahan->satuan }}</p>
                    </div>
                    <div class="detail-info-item">
                        <p class="detail-label">Keterangan</p>
                        <p class="detail-value">{{ $bahan->keterangan ?? 'Tidak ada keterangan' }}</p>
                    </div>
                    <div class="detail-info-item">
                        <p class="detail-label">Terakhir Diperbarui</p>
                        <p class="detail-value text-muted small">
                            <i class="bi bi-clock me-1"></i> {{ $bahan->updated_at->isoFormat('D MMMM Y, H:mm') }}
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <!-- Stock Control -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-light">
                    <h5 class="card-title mb-0"><i class="bi bi-plus-slash-minus me-2"></i>Kontrol Stok</h5>
                </div>
                <div class="card-body">
                    <p class="small text-muted mb-3">Update jumlah stok secara cepat</p>
                    
                    <button class="btn btn-success w-100 mb-2" data-bs-toggle="modal" data-bs-target="#tambahStokModal">
                        <i class="bi bi-plus-lg me-1"></i> Tambah Stok
                    </button>
                    <button class="btn btn-danger w-100" data-bs-toggle="modal" data-bs-target="#kurangiStokModal">
                        <i class="bi bi-dash-lg me-1"></i> Kurangi Stok
                    </button>
                </div>
            </div>

            <!-- Stock Info -->
            <div class="stock-display mb-4">
                <p class="text-muted small text-uppercase fw-bold mb-2">Sisa Inventaris</p>
                <p class="stock-number {{ $bahan->isStokHabis() ? 'text-danger' : ($bahan->isStokRendah() ? 'text-warning' : 'text-primary') }}">
                    {{ $bahan->jumlah }}
                </p>
                <p class="stock-unit">{{ $bahan->satuan }}</p>
                <hr>
                <div class="small text-muted">
                    @if($bahan->isStokHabis())
                        <span class="text-danger fw-bold"><i class="bi bi-x-circle me-1"></i>Stok telah habis</span>
                    @elseif($bahan->isStokRendah())
                        <span class="text-warning fw-bold"><i class="bi bi-exclamation-triangle me-1"></i>Stok segera habis</span>
                    @else
                        <span class="text-success fw-bold"><i class="bi bi-check-circle me-1"></i>Stok aman</span>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Tambah Stok -->
<div class="modal fade" id="tambahStokModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form action="{{ route('admin.bahan.tambah-stok', $bahan->id) }}" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Stok Bahan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3 text-center">
                        <p class="mb-1 text-muted">Bahan: <strong>{{ $bahan->nama_bahan }}</strong></p>
                        <p class="small">Stok saat ini: {{ $bahan->jumlah }} {{ $bahan->satuan }}</p>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Jumlah Tambah</label>
                        <div class="input-group">
                            <input type="number" name="jumlah" class="form-control" min="1" required>
                            <span class="input-group-text">{{ $bahan->satuan }}</span>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success">Simpan Perubahan</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Modal Kurangi Stok -->
<div class="modal fade" id="kurangiStokModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form action="{{ route('admin.bahan.kurangi-stok', $bahan->id) }}" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-danger">Kurangi Stok Bahan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3 text-center">
                        <p class="mb-1 text-muted">Bahan: <strong>{{ $bahan->nama_bahan }}</strong></p>
                        <p class="small">Stok saat ini: {{ $bahan->jumlah }} {{ $bahan->satuan }}</p>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Jumlah Kurangi</label>
                        <div class="input-group">
                            <input type="number" name="jumlah" class="form-control" min="1" max="{{ $bahan->jumlah }}" required>
                            <span class="input-group-text">{{ $bahan->satuan }}</span>
                        </div>
                        <div class="form-text">Maksimal pengurangan: {{ $bahan->jumlah }} {{ $bahan->satuan }}</div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger">Hapus dari Stok</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
