@extends('guru.layouts.main')

@section('content')
<div class="container-fluid">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0">{{ $header }}</h1>
            <p class="text-muted mb-0">Detail laporan kerusakan</p>
        </div>
        <a href="{{ route('guru.laporan.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-2"></i>Kembali
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="row">
                <div class="col-md-8">
                    <table class="table table-borderless">
                        <tr>
                            <th width="30%">Nama Alat</th>
                            <td>{{ $laporan->nama_alat }}</td>
                        </tr>
                        <tr>
                            <th>Laboratorium</th>
                            <td>{{ $laporan->labor->nama_labor ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Tanggal Laporan</th>
                            <td>{{ \Carbon\Carbon::parse($laporan->tanggal_laporan)->format('d F Y') }}</td>
                        </tr>
                        <tr>
                            <th>Tingkat Kerusakan</th>
                            <td>
                                @if($laporan->tingkat_kerusakan == 'ringan')
                                    <span class="badge bg-info">Ringan</span>
                                @elseif($laporan->tingkat_kerusakan == 'sedang')
                                    <span class="badge bg-warning">Sedang</span>
                                @else
                                    <span class="badge bg-danger">Berat</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Status</th>
                            <td>
                                @if($laporan->status == 'Menunggu')
                                    <span class="badge bg-secondary">Menunggu</span>
                                @elseif($laporan->status == 'Sedang Diperbaiki')
                                    <span class="badge bg-primary">Sedang Diperbaiki</span>
                                @elseif($laporan->status == 'Selesai')
                                    <span class="badge bg-success">Selesai</span>
                                @else
                                    <span class="badge bg-danger">{{ $laporan->status }}</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Deskripsi</th>
                            <td>{{ $laporan->deskripsi_kerusakan }}</td>
                        </tr>
                        @if($laporan->tanggapan)
                        <tr>
                            <th>Tanggapan</th>
                            <td>{{ $laporan->tanggapan }}</td>
                        </tr>
                        @endif
                        @if($laporan->handler)
                        <tr>
                            <th>Ditangani Oleh</th>
                            <td>{{ $laporan->handler->nama }}</td>
                        </tr>
                        @endif
                        @if($laporan->tanggal_penanganan)
                        <tr>
                            <th>Tanggal Penanganan</th>
                            <td>{{ \Carbon\Carbon::parse($laporan->tanggal_penanganan)->format('d F Y') }}</td>
                        </tr>
                        @endif
                    </table>
                </div>
                <div class="col-md-4">
                    @if($laporan->foto)
                    <div class="card">
                        <div class="card-header">Foto Kerusakan</div>
                        <div class="card-body text-center">
                            <img src="{{ asset('storage/' . $laporan->foto) }}" alt="Foto Kerusakan" class="img-fluid rounded">
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
