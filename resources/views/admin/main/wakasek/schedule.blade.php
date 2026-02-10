@extends('admin.layouts.main')

@section('content')
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">{{ $title }}</h1>
    <a href="{{ route('admin.wakasek.schedule', ['export' => 'pdf']) }}" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm"><i class="bi bi-download fa-sm text-white-50"></i> Cetak Laporan</a>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Filter Jadwal</h6>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.wakasek.schedule') }}" method="GET" class="row g-3">
            <div class="col-md-3">
                <label for="start_date" class="form-label">Tanggal Mulai</label>
                <input type="date" class="form-control" id="start_date" name="start_date" value="{{ request('start_date') }}">
            </div>
            <div class="col-md-3">
                <label for="end_date" class="form-label">Tanggal Selesai</label>
                <input type="date" class="form-control" id="end_date" name="end_date" value="{{ request('end_date') }}">
            </div>
            <div class="col-md-3">
                <label for="labor_id" class="form-label">Laboratorium</label>
                <select class="form-select" id="labor_id" name="labor_id">
                    <option value="">Semua Laboratorium</option>
                    @foreach($labors as $lab)
                        <option value="{{ $lab->id }}" {{ request('labor_id') == $lab->id ? 'selected' : '' }}>{{ $lab->nama_labor }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 d-flex align-items-end">
                <button type="submit" class="btn btn-primary w-100"><i class="bi bi-search me-1"></i> Tampilkan</button>
            </div>
        </form>
    </div>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">{{ $header }}</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-striped" id="dataTable" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <th>Tanggal</th>
                        <th>Waktu</th>
                        <th>Laboratorium</th>
                        <th>Kegiatan/Mapel</th>
                        <th>Guru Pengampu</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($jadwal as $index => $item)
                    <tr>
                        <td>{{ $jadwal->firstItem() + $index }}</td>
                        <td>{{ \Carbon\Carbon::parse($item->tanggal)->isoFormat('dddd, D MMMM Y') }}</td>
                        <td>
                            <span class="badge bg-info text-dark">
                                {{ \Carbon\Carbon::parse($item->waktu)->format('H:i') }}
                            </span>
                        </td>
                        <td>{{ $item->labor->nama_labor ?? '-' }}</td>
                        <td>{{ $item->keperluan }}</td>
                        <td>{{ $item->user->nama ?? '-' }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">Tidak ada jadwal praktikum yang ditemukan.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="d-flex justify-content-end mt-3">
            {{ $jadwal->appends(request()->query())->links() }}
        </div>
    </div>
</div>
@endsection
