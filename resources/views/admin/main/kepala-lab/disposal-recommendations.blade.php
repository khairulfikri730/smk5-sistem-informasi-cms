@extends('admin.layouts.main')

@section('content')
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">{{ $title }}</h1>
</div>

<div class="row">
    <div class="col-lg-12">
        <form action="{{ route('admin.kepala-lab.submit-disposal') }}" method="POST" id="disposalForm">
            @csrf
            
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">{{ $header ?? 'Daftar Aset Rusak Berat' }}</h6>
                    <button type="button" class="btn btn-danger btn-sm" onclick="showDisposalModal()">
                        <i class="bi bi-trash me-1"></i> Ajukan Penghapusan Terpilih
                    </button>
                </div>
                <div class="card-body">
                    <div class="alert alert-warning">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i> Pilih aset yang akan diajukan penghapusannya kepada Kepala Sekolah.
                    </div>
                    
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover" id="dataTable" width="100%" cellspacing="0">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 5%" class="text-center">
                                        <input type="checkbox" id="selectAll">
                                    </th>
                                    <th>Nama Aset</th>
                                    <th>Kode Inventaris</th>
                                    <th>Kondisi</th>
                                    <th>Lokasi</th>
                                    <th>Status Saat Ini</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($equipment as $item)
                                <tr>
                                    <td class="text-center">
                                        @if($item->disposal_status !== 'pending_approval' && $item->disposal_status !== 'approved')
                                            <input type="checkbox" name="inventaris_ids[]" value="{{ $item->id }}" class="item-checkbox">
                                        @else
                                            <i class="bi bi-check-circle-fill text-success"></i>
                                        @endif
                                    </td>
                                    <td>{{ $item->nama_inventaris }}</td>
                                    <td><span class="badge bg-secondary">{{ $item->kode_inventaris }}</span></td>
                                    <td><span class="badge bg-danger">Rusak Berat</span></td>
                                    <td>{{ $item->lokasi }}</td>
                                    <td>
                                        @if($item->disposal_status == 'pending_approval')
                                            <span class="badge bg-warning text-dark">Menunggu Approval</span>
                                        @elseif($item->disposal_status == 'approved')
                                            <span class="badge bg-success">Disetujui</span>
                                        @elseif($item->disposal_status == 'rejected')
                                            <span class="badge bg-danger">Ditolak</span>
                                        @else
                                            <span class="badge bg-secondary">Belum Diajukan</span>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center py-5 text-muted">
                                        <i class="bi bi-check2-all display-4"></i>
                                        <p class="mt-3">Tidak ada aset rusak berat yang perlu dihapus.</p>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            
            <!-- Disposal Modal -->
            <div class="modal fade" id="disposalReasonModal" tabindex="-1" aria-labelledby="disposalReasonModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="disposalReasonModalLabel">Alasan Penghapusan</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="mb-3">
                                <label for="alasan" class="form-label">Berikan alasan rinci penghapusan aset ini:</label>
                                <textarea class="form-control" id="alasan" name="alasan" rows="3" required placeholder="Contoh: Barang sudah rusak berat dan biaya perbaikan melebihi harga beli baru."></textarea>
                            </div>
                            <p class="text-muted small">Tindakan ini akan mengirim notifikasi ke Kepala Sekolah untuk persetujuan.</p>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-danger">Kirim Pengajuan</button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Toggle Select All
        const selectAll = document.getElementById('selectAll');
        const checkboxes = document.querySelectorAll('.item-checkbox');
        
        selectAll.addEventListener('change', function() {
            checkboxes.forEach(cb => {
                cb.checked = this.checked;
            });
        });
        
        window.showDisposalModal = function() {
            const checkedCount = document.querySelectorAll('.item-checkbox:checked').length;
            if (checkedCount === 0) {
                alert('Pilih setidaknya satu aset untuk dihapus.');
                return;
            }
            
            const modal = new bootstrap.Modal(document.getElementById('disposalReasonModal'));
            modal.show();
        };
    });
</script>
@endsection
