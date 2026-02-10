@extends('admin.layouts.main')

@section('content')
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">{{ $title }}</h1>
    <form action="{{ route('admin.kepala-sekolah.budget-report') }}" method="GET" class="d-none d-sm-inline-block form-inline mr-auto ml-md-3 my-2 my-md-0 mw-100 navbar-search">
        <div class="input-group">
            <input type="number" name="year" class="form-control bg-light border-0 small" placeholder="Tahun" aria-label="Search" aria-describedby="basic-addon2" value="{{ $year }}">
            <div class="input-group-append">
                <button class="btn btn-primary" type="button">
                    <i class="fas fa-search fa-sm"></i> Tampilkan
                </button>
            </div>
        </div>
    </form>
</div>

<div class="row">

    <!-- Damage Costs -->
    <div class="col-xl-6 col-lg-6">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Estimasi Biaya Perbaikan (Berdasarkan Laporan)</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>Tingkat Kerusakan</th>
                                <th>Jumlah Kasus</th>
                                <th>Estimasi Tindakan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($damageCosts as $severity => $count)
                            <tr>
                                <td class="text-capitalize">{{ $severity }}</td>
                                <td class="text-center">{{ $count }}</td>
                                <td>
                                    @if($severity == 'ringan') Perbaikan Kecil / Mandiri
                                    @elseif($severity == 'sedang') Perbaikan Teknisi / Vendor
                                    @else Penggantian Aset / Service Besar
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="text-center text-muted">Belum ada data kerusakan untuk tahun {{ $year }}.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Disposed Assets -->
    <div class="col-xl-6 col-lg-6">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-danger">Aset Dihapus (Perlu Penggantian)</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>Nama Aset</th>
                                <th>Alasan</th>
                                <th>Tanggal Hapus</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($disposedAssets as $item)
                            <tr>
                                <td>{{ $item->nama_inventaris }}</td>
                                <td>{{ $item->disposal_reason }}</td>
                                <td>{{ \Carbon\Carbon::parse($item->disposal_approved_at)->format('d M Y') }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="text-center text-muted">Tidak ada aset dihapus tahun {{ $year }}.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-info">Nilai Aset Laboratorium</h6>
    </div>
    <div class="card-body">
        @if(count($assetValueByCategory) > 0)
        <div class="table-responsive">
            <table class="table table-bordered" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>Kategori</th>
                        <th class="text-end">Total Nilai Estimasi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($assetValueByCategory as $cat)
                    <tr>
                        <td>{{ $cat->kategori }}</td>
                        <td class="text-end">Rp {{ number_format($cat->total_nilai, 0, ',', '.') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <div class="alert alert-warning">
            <i class="bi bi-exclamation-triangle me-1"></i> Data nilai aset tidak tersedia (harga satuan belum diinput).
        </div>
        @endif
    </div>
</div>
@endsection
