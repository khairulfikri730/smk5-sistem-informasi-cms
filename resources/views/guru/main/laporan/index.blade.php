@extends('guru.layouts.main')

@section('content')
<div class="container-fluid">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0">{{ $header }}</h1>
            <p class="text-muted mb-0">Daftar laporan kerusakan yang Anda buat</p>
        </div>
        <a href="{{ route('guru.laporan.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-2"></i>Buat Laporan
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Laboratorium</th>
                            <th>Nama Alat</th>
                            <th>Tingkat</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($laporan as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ \Carbon\Carbon::parse($item->tanggal_laporan)->format('d/m/Y') }}</td>
                            <td>{{ $item->labor->nama_labor ?? '-' }}</td>
                            <td>{{ $item->nama_alat }}</td>
                            <td>
                                @if($item->tingkat_kerusakan == 'ringan')
                                    <span class="badge bg-info">Ringan</span>
                                @elseif($item->tingkat_kerusakan == 'sedang')
                                    <span class="badge bg-warning">Sedang</span>
                                @else
                                    <span class="badge bg-danger">Berat</span>
                                @endif
                            </td>
                            <td>
                                @if($item->status == 'Menunggu')
                                    <span class="badge bg-secondary">Menunggu</span>
                                @elseif($item->status == 'Sedang Diperbaiki')
                                    <span class="badge bg-primary">Sedang Diperbaiki</span>
                                @elseif($item->status == 'Selesai')
                                    <span class="badge bg-success">Selesai</span>
                                @else
                                    <span class="badge bg-danger">{{ $item->status }}</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('guru.laporan.show', $item->id) }}" class="btn btn-sm btn-info">
                                    <i class="bi bi-eye"></i>
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                Belum ada laporan kerusakan
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
