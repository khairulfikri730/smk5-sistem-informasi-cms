@extends('admin.layouts.main')

@section('content')
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">{{ $title }}</h1>
    <div>
        <a href="{{ route('admin.kepala-sekolah.global-report', ['period' => 'month']) }}" class="btn btn-sm {{ $period == 'month' ? 'btn-primary' : 'btn-outline-primary' }}">Bulan Ini</a>
        <a href="{{ route('admin.kepala-sekolah.global-report', ['period' => 'semester']) }}" class="btn btn-sm {{ $period == 'semester' ? 'btn-primary' : 'btn-outline-primary' }}">Semester Ini</a>
        <a href="{{ route('admin.kepala-sekolah.global-report', ['period' => 'year']) }}" class="btn btn-sm {{ $period == 'year' ? 'btn-primary' : 'btn-outline-primary' }}">Tahun Ini</a>
    </div>
</div>

<div class="row">

    <!-- Asset Summary -->
    <div class="col-xl-6 col-lg-6">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Ringkasan Aset</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-sm" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>Kategori</th>
                                <th class="text-center">Total Item</th>
                                <th class="text-center">Total Jumlah</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($report['asset_summary']['by_type'] as $item)
                            <tr>
                                <td>{{ $item->kategori }}</td>
                                <td class="text-center">{{ $item->total }}</td>
                                <td class="text-center">{{ $item->total_stok }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                
                <h6 class="mt-4 font-weight-bold text-secondary">Kondisi Aset</h6>
                <div class="progress mb-4" style="height: 25px;">
                    @php
                        $totalConditions = $report['asset_summary']['by_condition']->sum('total');
                    @endphp
                    @foreach($report['asset_summary']['by_condition'] as $cond)
                        @php
                            $width = $totalConditions > 0 ? ($cond->total / $totalConditions) * 100 : 0;
                            $color = 'secondary';
                            if(strpos($cond->kondisi, 'Baik') !== false) $color = 'success';
                            elseif(strpos($cond->kondisi, 'Ringan') !== false) $color = 'warning';
                            elseif(strpos($cond->kondisi, 'Berat') !== false) $color = 'danger';
                        @endphp
                        <div class="progress-bar bg-{{ $color }}" role="progressbar" style="width: {{ $width }}%" aria-valuenow="{{ $width }}" aria-valuemin="0" aria-valuemax="100" title="{{ $cond->kondisi }}: {{ $cond->total }}">
                            {{ $cond->total }}
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <!-- Damage Summary -->
    <div class="col-xl-6 col-lg-6">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Ringkasan Kerusakan & Perbaikan</h6>
            </div>
            <div class="card-body">
                <div class="row mb-4">
                    <div class="col-md-6 border-end text-center">
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $report['damage_summary']['total'] }}</div>
                        <div class="text-xs font-weight-bold text-muted text-uppercase mb-1">Total Laporan Kerusakan</div>
                    </div>
                    <div class="col-md-6 text-center">
                        <div class="h5 mb-0 font-weight-bold text-success">{{ $report['damage_summary']['resolved'] }}</div>
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Terselesaikan</div>
                    </div>
                </div>
                
                <div class="table-responsive">
                    <table class="table table-bordered table-sm" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>Tingkat Kerusakan</th>
                                <th class="text-center">Jumlah</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($report['damage_summary']['by_severity'] as $item)
                            <tr>
                                <td>
                                    @if($item->tingkat_kerusakan == 'ringan')
                                        <span class="badge bg-warning text-dark">Ringan</span>
                                    @elseif($item->tingkat_kerusakan == 'sedang')
                                        <span class="badge bg-orange text-dark" style="background-color: #fd7e14;">Sedang</span>
                                    @else
                                        <span class="badge bg-danger">Berat</span>
                                    @endif
                                </td>
                                <td class="text-center">{{ $item->total }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Usage & Borrowing -->
    <div class="col-xl-6 col-lg-6">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Aktivitas Penggunaan Lab</h6>
            </div>
            <div class="card-body">
                <ul class="list-group list-group-flush">
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        Sesi Praktikum Terjadwal
                        <span class="badge bg-primary rounded-pill">{{ $report['usage_summary']['total_sessions'] }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        Peminjaman Alat (Siswa/Guru)
                        <span class="badge bg-info rounded-pill">{{ $report['borrowing_summary']['equipment_borrowings'] }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        Peminjaman Ruangan Ekstra
                        <span class="badge bg-info rounded-pill">{{ $report['borrowing_summary']['room_borrowings'] }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        Peminjaman Pihak Luar
                        <span class="badge bg-warning text-dark rounded-pill">{{ $report['borrowing_summary']['external_borrowings'] }}</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Budget Indicators -->
    <div class="col-xl-6 col-lg-6">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Indikator Anggaran & Perencanaan</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <div class="card bg-danger text-white shadow">
                            <div class="card-body">
                                <div class="text-white-50 small">Aset Perlu Diganti (Rusak Berat)</div>
                                <div class="h3 mb-0 font-weight-bold">{{ $report['budget_indicators']['assets_needing_replacement'] }}</div>
                                <div class="text-white-50 small mt-2">Unit</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="card bg-warning text-dark shadow">
                            <div class="card-body">
                                <div class="text-gray-800 small">Aset Perlu Perbaikan</div>
                                <div class="h3 mb-0 font-weight-bold">{{ $report['budget_indicators']['assets_needing_repair'] }}</div>
                                <div class="text-gray-800 small mt-2">Unit</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="alert alert-info small mb-0">
                    <i class="bi bi-info-circle me-1"></i> Data ini dapat digunakan sebagai acuan penyusunan RAPBS tahun depan.
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
