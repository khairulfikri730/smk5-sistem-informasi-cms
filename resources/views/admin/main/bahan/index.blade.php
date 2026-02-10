@extends('admin.layouts.main')

@section('css')
<style>
    .btn-action {
        width: 40px;
        height: 40px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: var(--radius);
        transition: var(--transition);
    }
    
    .filter-container {
        background-color: var(--bg-light);
        border-radius: var(--radius-lg);
        padding: 1.25rem;
        margin-bottom: 1.5rem;
        box-shadow: var(--shadow);
    }
    
    .status-badge {
        font-weight: 500;
        padding: 0.35rem 0.65rem;
        border-radius: var(--radius-sm);
    }
    
    .empty-state {
        padding: 3rem 1.5rem;
        text-align: center;
    }
    
    .empty-icon {
        font-size: 3rem;
        color: var(--bg-gray);
        margin-bottom: 1rem;
    }
    
    .stats-card {
        border-radius: var(--radius);
        padding: 1rem;
        text-align: center;
    }
    
    .stats-card.warning {
        background-color: #fff3cd;
        border: 1px solid #ffc107;
    }
    
    .stats-card.danger {
        background-color: #f8d7da;
        border: 1px solid #dc3545;
    }
</style>
@endsection

@section('content')
<div class="container-fluid">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h1 class="page-title">Bahan Laboratorium</h1>
            <p class="text-muted">Kelola bahan/material habis pakai di laboratorium</p>
        </div>
        <a href="{{ route('admin.bahan.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i> Tambah Bahan
        </a>
    </div>
    
    <!-- Stock Warning Cards -->
    @if($stokRendahCount > 0 || $stokHabisCount > 0)
    <div class="row mb-4">
        @if($stokHabisCount > 0)
        <div class="col-md-3">
            <div class="stats-card danger">
                <i class="bi bi-exclamation-octagon text-danger fs-4"></i>
                <h4 class="mb-0 mt-2 text-danger">{{ $stokHabisCount }}</h4>
                <small class="text-muted">Stok Habis</small>
            </div>
        </div>
        @endif
        @if($stokRendahCount > 0)
        <div class="col-md-3">
            <div class="stats-card warning">
                <i class="bi bi-exclamation-triangle text-warning fs-4"></i>
                <h4 class="mb-0 mt-2 text-warning">{{ $stokRendahCount }}</h4>
                <small class="text-muted">Stok Rendah</small>
            </div>
        </div>
        @endif
    </div>
    @endif
    
    <!-- Filter by Lab -->
    <div class="filter-container">
        <form action="{{ route('admin.bahan.index') }}" method="GET" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label for="labor_id" class="form-label">Filter Laboratorium</label>
                <select name="labor_id" id="labor_id" class="form-select">
                    <option value="">Semua Laboratorium</option>
                    @foreach($laborList as $labor)
                        <option value="{{ $labor->id }}" {{ $selectedLaborId == $labor->id ? 'selected' : '' }}>
                            {{ $labor->nama_labor }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-secondary w-100">
                    <i class="bi bi-filter me-1"></i> Filter
                </button>
            </div>
            @if($selectedLaborId)
            <div class="col-md-2">
                <a href="{{ route('admin.bahan.index') }}" class="btn btn-outline-secondary w-100">
                    <i class="bi bi-x me-1"></i> Reset
                </a>
            </div>
            @endif
        </form>
    </div>
    
    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover table-striped w-100" id="bahanTable">
                    <thead class="table-light">
                        <tr>
                            <th width="5%">No</th>
                            <th width="22%">Nama Bahan</th>
                            <th width="15%">Laboratorium</th>
                            <th width="12%">Stok</th>
                            <th width="10%">Satuan</th>
                            <th width="12%">Status</th>
                            <th width="14%">Keterangan</th>
                            <th width="10%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($bahan as $index => $item)
                        <tr>
                            <td>{{ $bahan->firstItem() + $index }}</td>
                            <td>{{ $item->nama_bahan }}</td>
                            <td>{{ $item->labor ? $item->labor->nama_labor : '-' }}</td>
                            <td>
                                <strong>{{ $item->jumlah }}</strong>
                                @if($item->isStokRendah() && !$item->isStokHabis())
                                    <i class="bi bi-exclamation-triangle text-warning ms-1" title="Stok Rendah"></i>
                                @endif
                            </td>
                            <td>{{ $item->satuan }}</td>
                            <td>
                                <span class="badge {{ $item->status_stok_badge_class }}">
                                    {{ $item->status_stok }}
                                </span>
                            </td>
                            <td>{{ Str::limit($item->keterangan, 30) ?? '-' }}</td>
                            <td>
                                <div class="d-flex gap-1">
                                    <a href="{{ route('admin.bahan.show', $item->id) }}" class="btn btn-sm btn-info btn-action" data-bs-toggle="tooltip" title="Detail">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.bahan.edit', $item->id) }}" class="btn btn-sm btn-warning btn-action" data-bs-toggle="tooltip" title="Edit">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <button class="btn btn-sm btn-danger btn-action" onclick="confirmDelete('{{ $item->id }}')" data-bs-toggle="tooltip" title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                    
                                    <form id="deleteForm{{ $item->id }}" action="{{ route('admin.bahan.destroy', $item->id) }}" method="POST" class="d-none">
                                        @csrf
                                        @method('DELETE')
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center py-4">
                                <div class="empty-state">
                                    <i class="bi bi-droplet empty-icon"></i>
                                    <p>Belum ada data bahan.</p>
                                    <a href="{{ route('admin.bahan.create') }}" class="btn btn-primary btn-sm">
                                        <i class="bi bi-plus-lg me-1"></i> Tambah Bahan
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination -->
            <div class="d-flex justify-content-center mt-3">
                {{ $bahan->appends(['labor_id' => $selectedLaborId])->links() }}
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
<script>
    $(document).ready(function() {
        // Tooltip
        $('[data-bs-toggle="tooltip"]').tooltip();
    });
    
    // Function to handle delete confirmation
    function confirmDelete(id) {
        Swal.fire({
            title: "Apakah anda yakin?",
            text: "Bahan yang dihapus tidak dapat dikembalikan!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#4ecdc4",
            cancelButtonColor: "#6c757d",
            confirmButtonText: "Ya, hapus!",
            cancelButtonText: "Batal"
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('deleteForm' + id).submit();
            }
        });
    }
</script>
@endsection
