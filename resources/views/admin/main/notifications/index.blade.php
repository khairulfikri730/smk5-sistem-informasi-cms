@extends('admin.layouts.main')

@section('content')
<div class="container-fluid">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0">{{ $header }}</h1>
            <p class="text-muted mb-0">{{ $unreadCount }} notifikasi belum dibaca</p>
        </div>
        @if($unreadCount > 0)
        <form action="{{ route('admin.notifications.mark-all-read') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-outline-primary">
                <i class="bi bi-check-all me-2"></i>Tandai Semua Dibaca
            </button>
        </form>
        @endif
    </div>

    <div class="card shadow-sm">
        <div class="card-body p-0">
            @forelse($notifications as $notification)
            <div class="notification-item d-flex align-items-start p-3 border-bottom {{ $notification->read_at ? '' : 'bg-light' }}">
                <div class="flex-shrink-0 me-3">
                    @if(isset($notification->data['type']) && $notification->data['type'] == 'damage_report')
                        <div class="avatar-icon bg-danger text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 45px; height: 45px;">
                            <i class="bi bi-exclamation-triangle"></i>
                        </div>
                    @elseif(isset($notification->data['type']) && $notification->data['type'] == 'external_borrowing')
                        <div class="avatar-icon bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 45px; height: 45px;">
                            <i class="bi bi-box-seam"></i>
                        </div>
                    @else
                        <div class="avatar-icon bg-secondary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 45px; height: 45px;">
                            <i class="bi bi-bell"></i>
                        </div>
                    @endif
                </div>
                <div class="flex-grow-1">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <h6 class="mb-1">{{ $notification->data['title'] ?? 'Notifikasi' }}</h6>
                            <p class="mb-1 text-muted">{{ $notification->data['message'] ?? '' }}</p>
                            <small class="text-muted">{{ $notification->created_at->diffForHumans() }}</small>
                        </div>
                        @if(!$notification->read_at)
                            <span class="badge bg-primary">Baru</span>
                        @endif
                    </div>
                </div>
                <div class="flex-shrink-0 ms-3">
                    <form action="{{ route('admin.notifications.read', $notification->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-arrow-right"></i>
                        </button>
                    </form>
                </div>
            </div>
            @empty
            <div class="text-center py-5">
                <i class="bi bi-bell-slash fs-1 text-muted d-block mb-3"></i>
                <h5 class="text-muted">Tidak ada notifikasi</h5>
            </div>
            @endforelse
        </div>
        
        @if($notifications->hasPages())
        <div class="card-footer">
            {{ $notifications->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
