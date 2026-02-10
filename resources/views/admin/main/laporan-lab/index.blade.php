@extends('admin.layouts.main')

@section('content')
<div class="container-fluid">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0">{{ $header }}</h1>
            <p class="text-muted mb-0">Pusat laporan dan rekapitulasi data laboratorium</p>
        </div>
    </div>

    <div class="row">
        <!-- Laporan Inventaris -->
        <div class="col-md-6 col-lg-3 mb-4">
            <div class="card h-100 shadow-sm hover-shadow transition">
                <div class="card-body text-center p-4">
                    <div class="mb-3">
                        <i class="bi bi-box-seam text-primary" style="font-size: 3rem;"></i>
                    </div>
                    <h5 class="card-title">Laporan Inventaris</h5>
                    <p class="card-text text-muted small">Rekapitulasi data alat dan bahan, kondisi, dan lokasi.</p>
                    <a href="{{ route('admin.laporan-lab.inventaris') }}" class="btn btn-primary w-100 mt-2">Lihat Laporan</a>
                </div>
            </div>
        </div>

        <!-- Laporan Peminjaman Alat -->
        <div class="col-md-6 col-lg-3 mb-4">
            <div class="card h-100 shadow-sm hover-shadow transition">
                <div class="card-body text-center p-4">
                    <div class="mb-3">
                        <i class="bi bi-arrow-left-right text-success" style="font-size: 3rem;"></i>
                    </div>
                    <h5 class="card-title">Laporan Peminjaman Alat</h5>
                    <p class="card-text text-muted small">Data peminjaman alat, status pengembalian, dan riwayat.</p>
                    <a href="{{ route('admin.laporan-lab.peminjaman') }}" class="btn btn-success w-100 mt-2">Lihat Laporan</a>
                </div>
            </div>
        </div>

        <!-- Laporan Peminjaman Ruangan -->
        <div class="col-md-6 col-lg-3 mb-4">
            <div class="card h-100 shadow-sm hover-shadow transition">
                <div class="card-body text-center p-4">
                    <div class="mb-3">
                        <i class="bi bi-door-open text-info" style="font-size: 3rem;"></i>
                    </div>
                    <h5 class="card-title">Laporan Peminjaman Ruangan</h5>
                    <p class="card-text text-muted small">Data penggunaan ruangan laboratorium oleh internal dan eksternal.</p>
                    <a href="{{ route('admin.laporan-lab.peminjaman-ruangan') }}" class="btn btn-info text-white w-100 mt-2">Lihat Laporan</a>
                </div>
            </div>
        </div>

        <!-- Laporan Kerusakan -->
        <div class="col-md-6 col-lg-3 mb-4">
            <div class="card h-100 shadow-sm hover-shadow transition">
                <div class="card-body text-center p-4">
                    <div class="mb-3">
                        <i class="bi bi-exclamation-triangle text-danger" style="font-size: 3rem;"></i>
                    </div>
                    <h5 class="card-title">Laporan Kerusakan</h5>
                    <p class="card-text text-muted small">Rekap laporan kerusakan alat dan status perbaikan.</p>
                    <a href="{{ route('admin.laporan-lab.kerusakan') }}" class="btn btn-danger w-100 mt-2">Lihat Laporan</a>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .hover-shadow:hover {
        transform: translateY(-5px);
        box-shadow: 0 .5rem 1rem rgba(0,0,0,.15)!important;
    }
    .transition {
        transition: all 0.3s ease;
    }
</style>
@endsection
