@extends('admin.layouts.main')

@section('content')
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">{{ $title }}</h1>
    <button type="button" class="btn btn-primary shadow-sm" data-bs-toggle="modal" data-bs-target="#procurementModal">
        <i class="bi bi-plus-circle me-1"></i> Ajukan Pengadaan Baru
    </button>
</div>

@if(session('status') && session('message'))
<div class="alert alert-{{ session('status') == 'success' ? 'success' : (session('status') == 'danger' ? 'danger' : 'warning') }} alert-dismissible fade show" role="alert">
    <strong>{{ session('title') }}</strong> {{ session('message') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

<div class="row">
    <!-- Low Stock Alert -->
    <div class="col-xl-6 col-lg-6 mb-4">
        <div class="card shadow h-100">
            <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                <h6 class="m-0 font-weight-bold text-danger"><i class="bi bi-exclamation-triangle-fill me-2"></i>Stok Rendah (< 3 unit)</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm table-hover">
                        <thead>
                            <tr>
                                <th>Nama Alat</th>
                                <th>Stok</th>
                                <th>Lokasi</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($lowStockEquipment as $item)
                            <tr>
                                <td>{{ $item->nama_inventaris }}</td>
                                <td><span class="badge bg-danger">{{ $item->jumlah }}</span></td>
                                <td>{{ $item->lokasi }}</td>
                                <td>
                                    <button type="button" class="btn btn-sm btn-outline-primary py-0" 
                                            onclick="fillProcurementForm('{{ $item->nama_inventaris }}', '{{ $item->kategori }}', '{{ $item->labor_id }}')">
                                        Ajukan
                                    </button>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted small py-3">Tidak ada alat dengan stok rendah.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Frequently Damaged -->
    <div class="col-xl-6 col-lg-6 mb-4">
        <div class="card shadow h-100">
            <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                <h6 class="m-0 font-weight-bold text-warning"><i class="bi bi-wrench-adjustable me-2"></i>Sering Rusak (>= 3 Laporan)</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm table-hover">
                        <thead>
                            <tr>
                                <th>Nama Alat</th>
                                <th>Total Rusak</th>
                                <th>Kondisi Kini</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($frequentlyDamaged as $item)
                            <tr>
                                <td>{{ $item->inventaris->nama_inventaris }}</td>
                                <td><span class="badge bg-warning text-dark">{{ $item->damage_count }}x</span></td>
                                <td>{{ $item->inventaris->kondisi }}</td>
                                <td>
                                    <button type="button" class="btn btn-sm btn-outline-primary py-0"
                                            onclick="fillProcurementForm('{{ $item->inventaris->nama_inventaris }}', 'Penggantian alat yang sering rusak', '{{ $item->inventaris->labor_id }}')">
                                        Ganti
                                    </button>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted small py-3">Tidak ada data alat yang sering rusak.</td>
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
        <h6 class="m-0 font-weight-bold text-primary">Status Pengajuan Pengadaan Saya</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-striped" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>Nama Barang</th>
                        <th>Laboratorium</th>
                        <th>Jumlah</th>
                        <th>Estimasi Total</th>
                        <th>Tanggal Pengajuan</th>
                        <th>Status</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($myProcurements as $item)
                    <tr>
                        <td>
                            <div class="font-weight-bold">{{ $item->nama_barang }}</div>
                            <small class="text-muted">{{ Str::limit($item->spesifikasi, 50) }}</small>
                        </td>
                        <td>{{ $item->labor->nama_labor ?? '-' }}</td>
                        <td>{{ $item->jumlah }}</td>
                        <td>Rp {{ number_format($item->estimasi_total_harga, 0, ',', '.') }}</td>
                        <td>{{ $item->created_at->format('d M Y') }}</td>
                        <td>
                            <span class="badge {{ $item->status_badge_class }}">{{ $item->status_label }}</span>
                        </td>
                        <td>
                            @if($item->status == 'rejected')
                                <span class="text-danger small">Ditolak: {{ $item->approval_notes }}</span>
                            @elseif($item->status == 'approved')
                                <span class="text-success small">Disetujui: {{ $item->approval_notes }}</span>
                            @else
                                <span class="text-muted small">Menunggu review Kepala Sekolah</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">Belum ada riwayat pengajuan pengadaan.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Procurement Modal -->
<div class="modal fade" id="procurementModal" tabindex="-1" aria-labelledby="procurementModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form action="{{ route('admin.kepala-lab.procurement-recommendations.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="procurementModalLabel">Form Pengajuan Pengadaan Alat</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Laboratorium <span class="text-danger">*</span></label>
                            <select name="labor_id" id="form_labor_id" class="form-select" required>
                                <option value="" disabled selected>Pilih Laboratorium</option>
                                @foreach($myLabs as $lab)
                                    <option value="{{ $lab->id }}">{{ $lab->nama_labor }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nama Barang <span class="text-danger">*</span></label>
                            <input type="text" name="nama_barang" id="form_nama_barang" class="form-control" required placeholder="Contoh: Mikroskop Binokuler Digital">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Jumlah Unit <span class="text-danger">*</span></label>
                            <input type="number" name="jumlah" id="form_jumlah" class="form-control" required min="1" value="1">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Spesifikasi Detail <span class="text-danger">*</span></label>
                        <textarea name="spesifikasi" id="form_spesifikasi" class="form-control" rows="3" required placeholder="Merk, Tipe, dan fitur utama..."></textarea>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Estimasi Harga Satuan (Rp) <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="number" name="estimasi_harga_satuan" id="form_harga" class="form-control" required min="0">
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted">Estimasi Total</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light">Rp</span>
                                <input type="text" id="form_total" class="form-control bg-light" readonly value="0">
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Alasan Pengadaan <span class="text-danger">*</span></label>
                        <textarea name="alasan_pengadaan" id="form_alasan" class="form-control" rows="3" required placeholder="Mengapa alat ini dibutuhkan?"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Kirim Pengajuan</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    function fillProcurementForm(nama, alasan, laborId) {
        document.getElementById('form_nama_barang').value = nama;
        document.getElementById('form_alasan').value = 'Rekomendasi sistem: ' + alasan;
        if (laborId) {
            document.getElementById('form_labor_id').value = laborId;
        }
        var myModal = new bootstrap.Modal(document.getElementById('procurementModal'));
        myModal.show();
    }

    // Auto calculate total
    document.getElementById('form_jumlah').addEventListener('input', calculateTotal);
    document.getElementById('form_harga').addEventListener('input', calculateTotal);

    function calculateTotal() {
        var jumlah = document.getElementById('form_jumlah').value || 0;
        var harga = document.getElementById('form_harga').value || 0;
        var total = jumlah * harga;
        document.getElementById('form_total').value = new Intl.NumberFormat('id-ID').format(total);
    }
</script>
@endpush
