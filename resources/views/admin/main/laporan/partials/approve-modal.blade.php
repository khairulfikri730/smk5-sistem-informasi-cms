<div class="modal fade" id="approveModal{{ $laporan->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title">
                    <i class="bi bi-check-circle me-2"></i>Setujui dan Teruskan Laporan
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin.kelola.laporan.approve', $laporan->id) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle me-2"></i>
                        <strong>Informasi:</strong> Setelah disetujui, laporan ini akan diteruskan ke atasan sesuai pilihan Anda di bawah. 
                        Jika tidak ada yang dipilih, akan menggunakan aturan default.
                    </div>
                    
                    <div class="mb-3">
                        <h6 class="border-bottom pb-2">Detail Laporan</h6>
                        <div class="row">
                            <div class="col-md-6">
                                <p><strong>Pelapor:</strong> {{ $laporan->nama_pelapor }}</p>
                                <p><strong>Lab:</strong> {{ $laporan->labor->nama_labor ?? '-' }}</p>
                                <p><strong>Alat:</strong> {{ $laporan->nama_alat }}</p>
                            </div>
                            <div class="col-md-6">
                                <p><strong>Tingkat:</strong> <span class="badge {{ $laporan->tingkat_badge_class }}">{{ $laporan->tingkat_label }}</span></p>
                                <p><strong>Tanggal:</strong> {{ \Carbon\Carbon::parse($laporan->tanggal_laporan)->format('d M Y') }}</p>
                            </div>
                        </div>
                        <p><strong>Deskripsi:</strong></p>
                        <div class="p-2 bg-light rounded">{{ $laporan->deskripsi_kerusakan }}</div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label"><strong>Teruskan Laporan Ke:</strong> <span class="text-muted">(Opsional)</span></label>
                        <div class="border rounded p-3 bg-light">
                            @php
                                $users = \App\Models\User::whereIn('role', ['kepala_lab', 'kepala_sekolah', 'wakasek_akademik'])->orderBy('nama')->get();
                            @endphp
                            @foreach($users as $user)
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="notify_to[]" value="{{ $user->id }}" id="approve_notify_{{ $laporan->id }}_{{ $user->id }}">
                                <label class="form-check-label" for="approve_notify_{{ $laporan->id }}_{{ $user->id }}">
                                    <strong>{{ $user->nama }}</strong> - <span class="badge bg-primary">{{ $user->role_label }}</span>
                                </label>
                            </div>
                            @endforeach
                        </div>
                        <small class="text-muted">
                            <i class="bi bi-info-circle me-1"></i>
                            Jika tidak ada yang dipilih, laporan akan otomatis dikirim ke Kepala Lab & Wakasek Akademik. 
                            Tingkat {{ $laporan->tingkat_label }} akan {{ $laporan->requiresPrincipalNotification() ? 'otomatis ditambahkan' : 'tidak termasuk' }} Kepala Sekolah.
                        </small>
                    </div>
                    
                    <div class="mb-3">
                        <label for="admin_notes_{{ $laporan->id }}" class="form-label">Catatan Admin <span class="text-muted">(Opsional)</span></label>
                        <textarea class="form-control" id="admin_notes_{{ $laporan->id }}" name="admin_notes" rows="3" placeholder="Tambahkan catatan jika diperlukan..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-check-circle me-2"></i>Setujui & Teruskan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
