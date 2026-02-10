<!-- View Modal -->
<div class="modal fade" id="viewModal{{ $laporan->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Detail Laporan #{{ $laporan->id }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <h6 class="border-bottom pb-2">Informasi Pelapor</h6>
                        <p><strong>Nama:</strong> {{ $laporan->nama_pelapor }}</p>
                        @if($laporan->user)
                        <p><strong>User:</strong> {{ $laporan->user->nama }} ({{ $laporan->user->role_label }})</p>
                        @endif
                        <p><strong>Kelas:</strong> {{ $laporan->kelas ?? '-' }}</p>
                        <p><strong>Lab:</strong> {{ $laporan->labor->nama_labor ?? '-' }}</p>
                        <p><strong>Tanggal:</strong> {{ \Carbon\Carbon::parse($laporan->tanggal_laporan)->format('d M Y') }}</p>
                    </div>
                    <div class="col-md-6">
                        <h6 class="border-bottom pb-2">Status</h6>
                        <p><strong>Status Admin:</strong> 
                            @if($laporan->admin_status === 'pending_review')
                                <span class="badge bg-warning text-dark">Perlu Review</span>
                            @elseif($laporan->admin_status === 'approved_by_admin')
                                <span class="badge bg-success">Disetujui</span>
                            @else
                                <span class="badge bg-danger">Ditolak</span>
                            @endif
                        </p>
                        <p><strong>Status Perbaikan:</strong> <span class="badge {{ $laporan->status_badge_class }}">{{ $laporan->status }}</span></p>
                        <p><strong>Tingkat:</strong> <span class="badge {{ $laporan->tingkat_badge_class }}">{{ $laporan->tingkat_label }}</span></p>
                        @if($laporan->reviewer)
                        <p><strong>Direview oleh:</strong> {{ $laporan->reviewer->nama }}</p>
                        @endif
                    </div>
                </div>
                
                <div class="mb-3">
                    <h6 class="border-bottom pb-2">Kerusakan</h6>
                    <p><strong>Alat:</strong> {{ $laporan->nama_alat }}</p>
                    <p><strong>Kondisi Sebelum:</strong> {{ ucfirst($laporan->kondisi_sebelum ?? '-') }}</p>
                    <p><strong>Deskripsi:</strong></p>
                    <div class="p-3 bg-light rounded">{{ $laporan->deskripsi_kerusakan }}</div>
                </div>
                
                @if($laporan->foto)
                <div class="mb-3">
                    <h6 class="border-bottom pb-2">Foto</h6>
                    <img src="{{ asset('storage/' . $laporan->foto) }}" class="img-fluid rounded" style="max-height: 300px;">
                </div>
                @endif
                
                @if($laporan->admin_notes)
                <div class="mb-3">
                    <h6 class="border-bottom pb-2">Catatan Admin</h6>
                    <div class="p-3 bg-light rounded">{{ $laporan->admin_notes }}</div>
                </div>
                @endif
                
                @if($laporan->tanggapan)
                <div class="mb-3">
                    <h6 class="border-bottom pb-2">Tanggapan</h6>
                    <div class="p-3 bg-light rounded">{{ $laporan->tanggapan }}</div>
                </div>
                @endif
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
