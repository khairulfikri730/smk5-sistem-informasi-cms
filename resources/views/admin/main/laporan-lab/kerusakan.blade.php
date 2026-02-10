@extends('admin.layouts.main')

@section('content')
<div class="container-fluid">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0">{{ $header }}</h1>
            <p class="text-muted mb-0">Laporan kerusakan dan perbaikan alat laboratorium</p>
        </div>
        <div>
            <a href="{{ route('admin.laporan-lab.index') }}" class="btn btn-secondary me-2">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
            <a href="{{ request()->fullUrlWithQuery(['print' => true]) }}" target="_blank" class="btn btn-primary">
                <i class="bi bi-printer me-2"></i> Cetak Laporan
            </a>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-body">
            <form action="{{ route('admin.laporan-lab.kerusakan') }}" method="GET" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="Menunggu" {{ request('status') == 'Menunggu' ? 'selected' : '' }}>Menunggu</option>
                        <option value="Sedang Diperbaiki" {{ request('status') == 'Sedang Diperbaiki' ? 'selected' : '' }}>Sedang Diperbaiki</option>
                        <option value="Selesai" {{ request('status') == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                        <option value="Ditolak" {{ request('status') == 'Ditolak' ? 'selected' : '' }}>Ditolak</option>
                    </select>
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-secondary w-100">Filter</button>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Tanggal Lapor</th>
                            <th>Pelapor</th>
                            <th>Nama Alat</th>
                            <th>Deskripsi Kerusakan</th>
                            <th>Status</th>
                            <th>Tanggapan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($data as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ \Carbon\Carbon::parse($item->tanggal_laporan)->format('d/m/Y') }}</td>
                            <td>{{ $item->nama_pelapor }}</td>
                            <td>{{ $item->nama_alat }}</td>
                            <td>{{ $item->deskripsi_kerusakan }}</td>
                            <td>
                                <span class="badge {{ $item->status == 'Selesai' ? 'bg-success' : ($item->status == 'Sedang Diperbaiki' ? 'bg-info' : 'bg-warning') }}">
                                    {{ $item->status }}
                                </span>
                            </td>
                            <td>{{ $item->tanggapan ?? '-' }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-4">Tidak ada data kerusakan.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
