<div class="modal fade" id="rejectModal{{ $laporan->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">
                    <i class="bi bi-x-circle me-2"></i>Tolak Laporan
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin.kelola.laporan.reject', $laporan->id) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="alert alert-warning">
                        <i class="bi bi-exclamation-triangle me-2"></i>
                        <strong>Perhatian:</strong> Laporan yang ditolak tidak akan diteruskan ke atasan dan statusnya akan menjadi "Ditolak".
                    </div>
                    
                    <div class="mb-3">
                        <p><strong>Pelapor:</strong> {{ $laporan->nama_pelapor }}</p>
                        <p><strong>Alat:</strong> {{ $laporan->nama_alat }}</p>
                    </div>
                    
                    <div class="mb-3">
                        <label for="reject_notes_{{ $laporan->id }}" class="form-label">
                            Alasan Penolakan <span class="text-danger">*</span>
                        </label>
                        <textarea class="form-control" id="reject_notes_{{ $laporan->id }}" name="admin_notes" rows="4" required placeholder="Jelaskan alasan penolakan laporan ini..."></textarea>
                        <small class="text-muted">Alasan ini akan dilihat oleh pelapor</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger">
                        <i class="bi bi-x-circle me-2"></i>Tolak Laporan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
