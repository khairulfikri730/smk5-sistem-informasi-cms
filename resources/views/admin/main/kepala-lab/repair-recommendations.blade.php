@extends('admin.layouts.main')

@section('content')
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">{{ $title }}</h1>
</div>

<div class="row">
    <div class="col-lg-12">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">{{ $header }}</h6>
            </div>
            <div class="card-body">
                <div class="alert alert-info">
                    <i class="bi bi-info-circle-fill me-2"></i> Alat-alat berikut direkomendasikan untuk diperbaiki berdasarkan kondisi kerusakan ringan hingga sedang.
                </div>
                
                <div class="table-responsive">
                    <table class="table table-bordered table-hover" id="dataTable" width="100%" cellspacing="0">
                        <thead class="table-light">
                            <tr>
                                <th>Nama Alat</th>
                                <th>Kode</th>
                                <th>Kondisi</th>
                                <th>Lokasi</th>
                                <th>Tgl Rusak</th>
                                <th>Catatan</th>
                                <th style="width: 15%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($equipment as $item)
                            <tr>
                                <td>{{ $item->nama_inventaris }}</td>
                                <td><span class="badge bg-secondary">{{ $item->kode_inventaris }}</span></td>
                                <td>
                                    @if($item->kondisi == 'Rusak Ringan')
                                        <span class="badge bg-warning text-dark">Rusak Ringan</span>
                                    @else
                                        <span class="badge bg-orange text-white" style="background-color: #fd7e14;">Rusak Sedang</span>
                                    @endif
                                </td>
                                <td>{{ $item->lokasi }}</td>
                                <td>{{ \Carbon\Carbon::parse($item->updated_at)->format('d M Y') }}</td>
                                <td>{{ Str::limit($item->keterangan ?? '-', 50) }}</td>
                                <td>
                                    <form action="{{ route('admin.kepala-lab.approve-repair', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Setujui perbaikan untuk alat ini?');">
                                        @csrf
                                        <button type="submit" class="btn btn-primary btn-sm w-100 mb-1">
                                            <i class="bi bi-check-circle me-1"></i> Approve
                                        </button>
                                    </form>
                                    <a href="{{ route('admin.inventaris.show', $item->id) }}" class="btn btn-outline-secondary btn-sm w-100">
                                        <i class="bi bi-eye me-1"></i> Detail
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center py-5 text-muted">
                                    <i class="bi bi-clipboard-check display-4"></i>
                                    <p class="mt-3">Tidak ada rekomendasi perbaikan saat ini.</p>
                                </td>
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
