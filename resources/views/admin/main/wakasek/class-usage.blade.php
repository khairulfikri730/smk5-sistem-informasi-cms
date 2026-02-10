@extends('admin.layouts.main')

@section('content')
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">{{ $title }}</h1>
    <a href="#" class="d-none d-sm-inline-block btn btn-sm btn-success shadow-sm" onclick="window.print()"><i class="bi bi-printer fa-sm text-white-50"></i> Cetak Laporan</a>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Filter Periode Laporan</h6>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.wakasek.class-usage') }}" method="GET" class="row g-3">
            <div class="col-md-4">
                <label for="start_date" class="form-label">Tanggal Mulai</label>
                <input type="date" class="form-control" id="start_date" name="start_date" value="{{ $startDate ?? date('Y-m-d') }}">
            </div>
            <div class="col-md-4">
                <label for="end_date" class="form-label">Tanggal Selesai</label>
                <input type="date" class="form-control" id="end_date" name="end_date" value="{{ $endDate ?? date('Y-m-d') }}">
            </div>
            <div class="col-md-4 d-flex align-items-end">
                <button type="submit" class="btn btn-primary w-100"><i class="bi bi-filter me-1"></i> Terapkan Filter</button>
            </div>
        </form>
    </div>
</div>

<div class="row">
    <!-- Teacher Usage Table -->
    <div class="col-lg-6">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Keaktifan Guru Menggunakan Lab</h6>
                <p class="text-muted small mb-0">Periode: {{ \Carbon\Carbon::parse($startDate)->isoFormat('D MMM Y') }} s/d {{ \Carbon\Carbon::parse($endDate)->isoFormat('D MMM Y') }}</p>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-sm" width="100%" cellspacing="0">
                        <thead class="bg-light">
                            <tr>
                                <th>Nama Guru</th>
                                <th class="text-center">Total Sesi</th>
                                <th class="text-center">Durasi (Menit)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($teacherUsage as $tu)
                            <tr>
                                <td>{{ $tu->user->nama ?? 'Unknown' }}</td>
                                <td class="text-center">{{ $tu->total_sesi }}</td>
                                <td class="text-center">{{ $tu->total_menit ?? '-' }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="text-center text-muted">Belum ada data penggunaan.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Class Usage Table -->
    <div class="col-lg-6">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Keaktifan Kelas & Mata Pelajaran</h6>
                <p class="text-muted small mb-0">Total distribusi penggunaan lab per kelas</p>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-sm" width="100%" cellspacing="0">
                        <thead class="bg-light">
                            <tr>
                                <th>Kelas</th>
                                <th>Mata Pelajaran</th>
                                <th class="text-center">Total Sesi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($classUsage as $cu)
                            <tr>
                                <td><span class="badge bg-secondary">{{ $cu->kelas }}</span></td>
                                <td>{{ $cu->mata_pelajaran }}</td>
                                <td class="text-center fw-bold">{{ $cu->total_sesi }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="text-center text-muted">Belum ada data.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
