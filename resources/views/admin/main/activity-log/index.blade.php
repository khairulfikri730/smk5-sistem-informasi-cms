@extends('admin.layouts.main')

@section('css')
<style>
    .timeline {
        position: relative;
        padding-left: 2rem;
        margin-top: 2rem;
    }
    
    .timeline::before {
        content: '';
        position: absolute;
        left: 20px;
        top: 0;
        bottom: 0;
        width: 2px;
        background-color: #e9ecef;
    }
    
    .timeline-item {
        position: relative;
        margin-bottom: 2rem;
    }
    
    .timeline-badge {
        position: absolute;
        left: -32px;
        top: 0;
        width: 42px;
        height: 42px;
        border-radius: 50%;
        text-align: center;
        line-height: 42px;
        background-color: #fff;
        border: 2px solid #e9ecef;
        z-index: 1;
        font-size: 1.2rem;
    }
    
    .timeline-badge.primary { border-color: #4ecdc4; color: #4ecdc4; }
    .timeline-badge.success { border-color: #198754; color: #198754; }
    .timeline-badge.danger { border-color: #dc3545; color: #dc3545; }
    .timeline-badge.warning { border-color: #ffc107; color: #ffc107; }
    .timeline-badge.info { border-color: #0dcaf0; color: #0dcaf0; }
    
    .timeline-panel {
        background-color: #fff;
        border-radius: 8px;
        padding: 1.25rem;
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        position: relative;
    }
    
    .timeline-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 0.5rem;
    }
    
    .timeline-title {
        margin: 0;
        font-size: 1rem;
        font-weight: 600;
    }
    
    .timeline-time {
        font-size: 0.8rem;
        color: #6c757d;
    }
    
    .timeline-body {
        font-size: 0.95rem;
        color: #495057;
    }
    
    .filter-card {
        background: #f8f9fa;
        border-radius: 12px;
        padding: 1.5rem;
        margin-bottom: 2rem;
    }
    
    .user-info {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        margin-top: 0.5rem;
        font-size: 0.85rem;
        color: #6c757d;
    }
    
    .changes-box {
        background: #f8f9fa;
        border-left: 3px solid #6c757d;
        padding: 0.75rem;
        margin-top: 0.75rem;
        font-size: 0.85rem;
        font-family: monospace;
    }
</style>
@endsection

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0">Activity Log</h1>
            <p class="text-muted mb-0">Riwayat aktivitas pengguna sistem laboratorium</p>
        </div>
    </div>
    
    <!-- Filter -->
    <div class="filter-card">
        <form action="{{ route('admin.activity-log.index') }}" method="GET" class="row g-3">
            <div class="col-md-3">
                <label class="form-label">User</label>
                <select name="user_id" class="form-select">
                    <option value="">Semua User</option>
                    @foreach($users as $user)
                        <option value="{{ $user->id }}" {{ request('user_id') == $user->id ? 'selected' : '' }}>
                            {{ $user->nama }}
                        </option>
                    @endforeach
                </select>
            </div>
            
            <div class="col-md-2">
                <label class="form-label">Action</label>
                <select name="action" class="form-select">
                    <option value="">Semua Action</option>
                    @foreach($actions as $action)
                        <option value="{{ $action }}" {{ request('action') == $action ? 'selected' : '' }}>
                            {{ ucfirst($action) }}
                        </option>
                    @endforeach
                </select>
            </div>
            
            <div class="col-md-2">
                <label class="form-label">Dari Tanggal</label>
                <input type="date" name="start_date" class="form-control" value="{{ request('start_date') }}">
            </div>
            
            <div class="col-md-2">
                <label class="form-label">Sampai Tanggal</label>
                <input type="date" name="end_date" class="form-control" value="{{ request('end_date') }}">
            </div>
            
            <div class="col-md-3">
                <label class="form-label">Cari Keterangan</label>
                <div class="input-group">
                    <input type="text" name="search" class="form-control" placeholder="Search..." value="{{ request('search') }}">
                    <button type="submit" class="btn btn-secondary">
                        <i class="bi bi-search"></i>
                    </button>
                    @if(request()->anyFilled(['user_id', 'action', 'start_date', 'end_date', 'search']))
                        <a href="{{ route('admin.activity-log.index') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-x-lg"></i>
                        </a>
                    @endif
                </div>
            </div>
        </form>
    </div>
    
    <!-- Timeline -->
    <div class="timeline">
        @forelse($logs as $log)
        <div class="timeline-item">
            @php
                $badgeClass = match($log->action) {
                    'create', 'store' => 'success',
                    'update', 'edit' => 'info',
                    'delete', 'destroy', 'reject' => 'danger',
                    'approve' => 'primary',
                    default => 'secondary'
                };
                
                $iconClass = match($log->action) {
                    'create', 'store' => 'bi-plus-lg',
                    'update', 'edit' => 'bi-pencil',
                    'delete', 'destroy' => 'bi-trash',
                    'approve' => 'bi-check-lg',
                    'reject' => 'bi-x-lg',
                    'return' => 'bi-arrow-return-left',
                    default => 'bi-activity'
                };
            @endphp
            
            <div class="timeline-badge {{ $badgeClass }}">
                <i class="bi {{ $iconClass }}"></i>
            </div>
            
            <div class="timeline-panel">
                <div class="timeline-heading">
                    <h5 class="timeline-title">{{ ucfirst($log->action) }} {{ class_basename($log->model_type) }}</h5>
                    <small class="timeline-time text-muted">
                        <i class="bi bi-clock me-1"></i>
                        {{ $log->created_at->diffForHumans() }}
                    </small>
                </div>
                
                <div class="timeline-body">
                    <p class="mb-2">{{ $log->description }}</p>
                    
                    @if($log->model_type === 'App\\Models\\PinjamInventaris')
                        <small class="text-muted d-block">ID Peminjaman: #{{ $log->model_id }}</small>
                    @endif
                    
                    <div class="user-info">
                        <i class="bi bi-person-circle"></i>
                        <span>{{ $log->user->nama ?? 'Unknown User' }}</span>
                        <span class="badge bg-light text-dark border">{{ $log->user->role ?? '-' }}</span>
                    </div>
                    
                    @if($log->new_values)
                    <div class="changes-box">
                        <div class="mb-1"><strong>Changes:</strong></div>
                        @foreach($log->new_values as $key => $value)
                            @if(!in_array($key, ['created_at', 'updated_at', 'id']))
                                <div><span class="text-muted">{{ $key }}:</span> {{ is_array($value) ? json_encode($value) : $value }}</div>
                            @endif
                        @endforeach
                    </div>
                    @endif
                </div>
            </div>
        </div>
        @empty
        <div class="text-center py-5">
            <i class="bi bi-inbox text-muted" style="font-size: 3rem;"></i>
            <p class="text-muted mt-3">Tidak ada aktivitas yang ditemukan</p>
        </div>
        @endforelse
    </div>
    
    <!-- Pagination -->
    @if($logs->hasPages())
    <div class="d-flex justify-content-center mt-4">
        {{ $logs->appends(request()->query())->links() }}
    </div>
    @endif
</div>
@endsection
