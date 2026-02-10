<!-- Process Modal -->
<div class="modal fade" id="processModal{{ $laporan->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Proses Laporan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.kelola.laporan-update', $laporan->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Status Perbaikan</label>
                        <select class="form-select" name="status" id="status{{ $laporan->id }}" required>
                            <option value="Menunggu" {{ $laporan->status == 'Menunggu' ? 'selected' : '' }}>Menunggu</option>
                            <option value="Sedang Diperbaiki" {{ $laporan->status == 'Sedang Diperbaiki' ? 'selected' : '' }}>Sedang Diperbaiki</option>
                            <option value="Selesai" {{ $laporan->status == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                            <option value="Ditolak" {{ $laporan->status == 'Ditolak' ? 'selected' : '' }}>Ditolak</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tanggapan</label>
                        <textarea class="form-control" name="tanggapan" rows="4">{{ $laporan->tanggapan }}</textarea>
                    </div>
                    <div class="mb-3" id="kondisiContainer{{ $laporan->id }}" style="display: {{ $laporan->status == 'Selesai' ? 'block' : 'none' }}">
                        <label class="form-label">Kondisi Setelah Perbaikan</label>
                        <select class="form-select" name="kondisi_sesudah">
                            <option value="">-- Pilih --</option>
                            <option value="sangat_baik">Sangat Baik</option>
                            <option value="baik">Baik</option>
                            <option value="cukup">Cukup</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.getElementById('status{{ $laporan->id }}').addEventListener('change', function() {
    document.getElementById('kondisiContainer{{ $laporan->id }}').style.display = 
        this.value === 'Selesai' ? 'block' : 'none';
});
</script>
@endpush
