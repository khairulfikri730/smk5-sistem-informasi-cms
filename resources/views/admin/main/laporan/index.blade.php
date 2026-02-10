@extends('admin.layouts.main')

@section('content')
<div class="container-fluid">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0">{{ $header }}</h1>
            <p class="text-muted mb-0">Kelola dan proses laporan kerusakan dari siswa</p>
        </div>
        <a href="{{ route('admin.kelola.laporan.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-2"></i>Input Laporan
        </a>
    </div>
    
    <!-- Tabs for filtering -->
    <ul class="nav nav-tabs mb-3" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="all-tab" data-bs-toggle="tab" data-bs-target="#all" type="button">
                Semua Laporan
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="pending-tab" data-bs-toggle="tab" data-bs-target="#pending" type="button">
                <span class="badge bg-warning text-dark">{{ $laporan->where('admin_status', 'pending_review')->count() }}</span>
                Perlu Review
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="approved-tab" data-bs-toggle="tab" data-bs-target="#approved" type="button">
                Sudah Disetujui
            </button>
        </li>
    </ul>
    
    <div class="tab-content">
        <!-- All Reports Tab -->
        <div class="tab-pane fade show active" id="all" role="tabpanel">
            @include('admin.main.laporan.partials.table', ['data' => $laporan])
        </div>
        
        <!-- Pending Review Tab -->
        <div class="tab-pane fade" id="pending" role="tabpanel">
            @include('admin.main.laporan.partials.table', ['data' => $laporan->where('admin_status', 'pending_review')])
        </div>
        
        <!-- Approved Tab -->
        <div class="tab-pane fade" id="approved" role="tabpanel">
            @include('admin.main.laporan.partials.table', ['data' => $laporan->where('admin_status', 'approved_by_admin')])
        </div>
    </div>
</div>
@endsection