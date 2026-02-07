@extends('magang.layouts.main')

@section('css')
<style>
    .form-section {
        background-color: #fff;
        border-radius: var(--radius);
        box-shadow: var(--shadow-sm);
        padding: 1.5rem;
        margin-bottom: 1.5rem;
    }
    
    .form-section-title {
        margin-bottom: 1.5rem;
        padding-bottom: 0.75rem;
        border-bottom: 1px solid #e9ecef;
        font-weight: 600;
    }
    
    .guidelines {
        background-color: #f8f9fa;
        border-left: 4px solid var(--primary);
        border-radius: var(--radius);
        padding: 1rem;
        margin-bottom: 1rem;
    }
</style>
@endsection

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="page-title">{{ $header }}</h1>
        
        <a href="{{ route('magang.siswa.laporan.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>
    
    <div class="row">
        <div class="col-lg-8">
            <form action="{{ route('magang.siswa.laporan.store') }}" method="POST">
                @csrf
                
                <div class="form-section">
                    <h4 class="form-section-title">Informasi Dasar</h4>
                    
                    <div class="mb-3">
                        <label for="judul" class="form-label">Judul Laporan <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('judul') is-invalid @enderror" id="judul" name="judul" value="{{ old('judul') }}" required>
                        @error('judul')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text">Contoh: Laporan Kegiatan Magang Minggu #{{ $nextWeek }}</div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="minggu_ke" class="form-label">Minggu Ke <span class="text-danger">*</span></label>
                                <input type="number" class="form-control @error('minggu_ke') is-invalid @enderror" id="minggu_ke" name="minggu_ke" value="{{ old('minggu_ke', $nextWeek) }}" min="1" required>
                                @error('minggu_ke')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="tanggal_mulai" class="form-label">Tanggal Mulai <span class="text-danger">*</span></label>
                                <input type="date" class="form-control @error('tanggal_mulai') is-invalid @enderror" id="tanggal_mulai" name="tanggal_mulai" value="{{ old('tanggal_mulai') }}" required>
                                @error('tanggal_mulai')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="tanggal_selesai" class="form-label">Tanggal Selesai <span class="text-danger">*</span></label>
                                <input type="date" class="form-control @error('tanggal_selesai') is-invalid @enderror" id="tanggal_selesai" name="tanggal_selesai" value="{{ old('tanggal_selesai') }}" required>
                                @error('tanggal_selesai')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="form-section">
                    <h4 class="form-section-title">Isi Laporan</h4>
                    
                    <div class="mb-3">
                        <label for="deskripsi" class="form-label">Deskripsi Kegiatan <span class="text-danger">*</span></label>
                        <textarea class="form-control @error('deskripsi') is-invalid @enderror" id="deskripsi" name="deskripsi" rows="10" required>{{ old('deskripsi') }}</textarea>
                        @error('deskripsi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text">Jelaskan secara detail kegiatan yang telah Anda lakukan selama minggu ini, termasuk tugas, pembelajaran, dan pencapaian.</div>
                    </div>
                </div>
                
                <div class="form-section">
                    <h4 class="form-section-title">Status Laporan</h4>
                    
                    <div class="mb-3">
                        <label class="form-label">Pilih Status <span class="text-danger">*</span></label>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="status" id="status_draft" value="draft" {{ old('status') == 'draft' ? 'checked' : '' }} checked>
                            <label class="form-check-label" for="status_draft">
                                <span class="badge bg-secondary">Draft</span> - Simpan sebagai draft (belum dikirim ke pembimbing)
                            </label>
                        </div>
                        <div class="form-check mt-2">
                            <input class="form-check-input" type="radio" name="status" id="status_submitted" value="submitted" {{ old('status') == 'submitted' ? 'checked' : '' }}>
                            <label class="form-check-label" for="status_submitted">
                                <span class="badge bg-warning text-dark">Submit</span> - Kirim untuk di-review oleh pembimbing
                            </label>
                        </div>
                    </div>
                </div>
                
                <div class="d-flex justify-content-end mb-4">
                    <a href="{{ route('magang.siswa.laporan.index') }}" class="btn btn-secondary me-2">Batal</a>
                    <button type="submit" class="btn btn-primary">Simpan Laporan</button>
                </div>
            </form>
        </div>
        
        <div class="col-lg-4">
            <div class="form-section">
                <h4 class="form-section-title">
                    <i class="bi bi-info-circle me-1"></i> Panduan Membuat Laporan
                </h4>
                
                <div class="guidelines">
                    <p><strong>Laporan kegiatan mingguan berisi:</strong></p>
                    <ul class="mb-3">
                        <li>Deskripsi kegiatan yang dilakukan</li>
                        <li>Permasalahan yang dihadapi</li>
                        <li>Solusi yang diterapkan</li>
                        <li>Pengetahuan dan keterampilan baru</li>
                    </ul>
                    
                    <p><strong>Tips menulis laporan yang baik:</strong></p>
                    <ul class="mb-0">
                        <li>Tulis secara kronologis</li>
                        <li>Sertakan detail spesifik tentang tugas</li>
                        <li>Jelaskan apa yang Anda pelajari</li>
                        <li>Refleksikan pengalaman Anda</li>
                    </ul>
                </div>
                
                <div class="mt-4">
                    <h5>Status Laporan</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2">
                            <span class="badge bg-secondary">Draft</span> - Laporan masih dalam tahap pengerjaan
                        </li>
                        <li class="mb-2">
                            <span class="badge bg-warning text-dark">Submitted</span> - Laporan menunggu review pembimbing
                        </li>
                        <li class="mb-2">
                            <span class="badge bg-success">Approved</span> - Laporan telah disetujui pembimbing
                        </li>
                        <li class="mb-2">
                            <span class="badge bg-danger">Rejected</span> - Laporan ditolak dan perlu revisi
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection