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
    
    .status-Tersedia {
        background-color: #4ecdc4;
        color: #fff;
    }
    
    .status-Tidak {
        background-color: #ff6b6b;
        color: #fff;
    }
    
    .kondisi-badge {
        font-weight: 500;
        padding: 0.35rem 0.65rem;
        border-radius: var(--radius-sm);
    }
    
    .kondisi-Baik {
        background-color: #2ecc71;
        color: #fff;
    }
    
    .kondisi-Rusak-Ringan {
        background-color: #f39c12;
        color: #fff;
    }
    
    .kondisi-Rusak-Berat {
        background-color: #e74c3c;
        color: #fff;
    }
    
    .inventory-img {
        width: 60px;
        height: 60px;
        object-fit: cover;
        border-radius: var(--radius);
        border: 2px solid #eee;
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
    .labor-card {
        border: none;
        border-radius: 15px;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        overflow: hidden;
        cursor: pointer;
        position: relative;
        background: #fff;
        height: 100%;
        min-height: 180px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        text-align: center;
    }
    
    .labor-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important;
    }
    
    .labor-icon {
        font-size: 3rem;
        margin-bottom: 1rem;
        color: #4ecdc4;
        background: #f0fdfa;
        width: 80px;
        height: 80px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
    }
    
    .labor-name {
        font-weight: 700;
        font-size: 1.1rem;
        margin-bottom: 0.5rem;
    }
    
    .labor-count {
        font-size: 0.85rem;
        color: #6c757d;
        background: #f8f9fa;
        padding: 0.25rem 0.75rem;
        border-radius: 20px;
    }
    
    .section-header {
        position: relative;
        padding-bottom: 10px;
        margin-bottom: 20px;
    }
    
    .section-header::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 50px;
        height: 3px;
        background: #4ecdc4;
        border-radius: 3px;
    }

    .back-btn {
        margin-bottom: 1.5rem;
    }
    
    .labor-grid {
        display: grid;
        grid-template_columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 1.5rem;
    }
</style>
@endsection

@section('content')
<div class="container-fluid">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h1 class="page-title">{{ $header }}</h1>
            <p class="text-muted">Kelola inventaris laboratorium sekolah</p>
        </div>
        <div class="d-flex gap-2">
            @if(request('labor_id') || request('show_all'))
                <a href="{{ route('admin.inventaris.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-grid me-1"></i> Card Per Labor
                </a>
            @endif
            <a href="{{ route('admin.inventaris.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-lg me-1"></i> Tambah Inventaris
            </a>
        </div>
    </div>
    
    @if(!request('labor_id') && !request('show_all'))
        <!-- View Cards Per Labor -->
        <div class="section-header">
            <h4>Pilih Laboratorium</h4>
        </div>
        <div class="row g-4 mb-5">
            <!-- Global Card -->
            <div class="col-md-4 col-sm-6">
                <div class="card labor-card shadow-sm h-100" onclick="window.location='{{ route('admin.inventaris.index', ['show_all' => 1]) }}'">
                    <div class="labor-icon" style="color: #6c757d; background: #f8f9fa;">
                        <i class="bi bi-boxes"></i>
                    </div>
                    <div class="labor-name">Semua Inventaris</div>
                    <div class="labor-count">{{ $inventaris->count() }} Item</div>
                </div>
            </div>
            
            @foreach($laborList as $lab)
                @php 
                    $count = $inventaris->where('labor_id', $lab->id)->count();
                @endphp
                <div class="col-md-4 col-sm-6">
                    <div class="card labor-card shadow-sm h-100" onclick="window.location='{{ route('admin.inventaris.index', ['labor_id' => $lab->id]) }}'">
                        <div class="labor-icon">
                            <i class="bi bi-house-door"></i>
                        </div>
                        <div class="labor-name">{{ $lab->nama_labor }}</div>
                        <div class="labor-count">{{ $count }} Item</div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <!-- View Table (Filtered or All) -->
        <div class="section-header d-flex justify-content-between align-items-center">
            <h4>
                @if(request('labor_id'))
                    @php $currentLab = $laborList->firstWhere('id', request('labor_id')); @endphp
                    Inventaris: {{ $currentLab->nama_labor ?? 'Laboratorium' }}
                @else
                    Semua Inventaris
                @endif
            </h4>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" id="inventarisTable">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-4">No</th>
                                <th>Info Alat</th>
                                <th>Kategori</th>
                                <th>Stok</th>
                                <th>Kondisi</th>
                                <th>Lokasi</th>
                                <th>Status</th>
                                <th class="pe-4 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($inventaris as $index => $item)
                            <tr>
                                <td class="ps-4">{{ $index + 1 }}</td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        @if($item->gambar)
                                            <img src="{{ asset('storage/' . $item->gambar) }}" alt="{{ $item->nama_inventaris }}" class="rounded me-3" style="width: 48px; height: 48px; object-fit: cover;">
                                        @else
                                            <div class="rounded me-3 bg-light d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                                                <i class="bi bi-box text-muted"></i>
                                            </div>
                                        @endif
                                        <div>
                                            <div class="fw-bold">{{ $item->nama_inventaris }}</div>
                                            <small class="text-muted">{{ $item->labor->nama_labor ?? 'Tanpa Lab' }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>{{ $item->kategori }}</td>
                                <td>{{ $item->jumlah }}</td>
                                <td>
                                    <span class="badge {{ $item->kondisi_badge_class }}">
                                        {{ $item->kondisi_label }}
                                    </span>
                                </td>
                                <td>{{ $item->lokasi }}</td>
                                <td>
                                    @if($item->status == 'Tersedia')
                                        <span class="badge bg-success">Tersedia</span>
                                    @else
                                        <span class="badge bg-danger">Tidak Tersedia</span>
                                    @endif
                                </td>
                                <td class="pe-4">
                                    <div class="d-flex justify-content-center gap-1">
                                        <a href="{{ route('admin.inventaris.show', $item->id) }}" class="btn btn-sm btn-info text-white" title="Detail">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.inventaris.edit', $item->id) }}" class="btn btn-sm btn-warning" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <button class="btn btn-sm btn-danger" onclick="confirmDelete('{{ $item->id }}')" title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                        
                                        <form id="deleteForm{{ $item->id }}" action="{{ route('admin.inventaris.destroy', $item->id) }}" method="POST" class="d-none">
                                            @csrf
                                            @method('DELETE')
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="8" class="text-center py-5">
                                    <i class="bi bi-box-seam text-muted d-block mb-3" style="font-size: 3rem;"></i>
                                    <p class="text-muted">Tidak ada data inventaris untuk ditampilkan.</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection

@section('script')
<script>
    $(document).ready(function() {
        // Check if the table is already initialized as a DataTable
        if (!$.fn.DataTable.isDataTable('#inventarisTable')) {
            $('#inventarisTable').DataTable({
                responsive: true,
                language: {
                    search: "Cari:",
                    lengthMenu: "Tampilkan _MENU_ data",
                    info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                    infoEmpty: "Tidak ada data yang ditampilkan",
                    infoFiltered: "(difilter dari _MAX_ total data)",
                    paginate: {
                        first: "Pertama",
                        last: "Terakhir",
                        next: "Selanjutnya",
                        previous: "Sebelumnya"
                    },
                },
                order: [[0, 'asc']]
            });
        }
        
        // Tooltip
        $('[data-bs-toggle="tooltip"]').tooltip();
    });
    
    // Function to handle delete confirmation
    function confirmDelete(id) {
        Swal.fire({
            title: "Apakah anda yakin?",
            text: "Inventaris yang dihapus tidak dapat dikembalikan!",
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