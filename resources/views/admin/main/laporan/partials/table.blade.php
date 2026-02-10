<div class="card shadow-sm">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Pelapor</th>
                        <th>Lab/Kelas</th>
                        <th>Alat</th>
                        <th>Tingkat</th>
                        <th>Status Admin</th>
                        <th>Status Perbaikan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($data as $laporan)
                    <tr class="{{ $laporan->admin_status === 'pending_review' ? 'table-warning' : '' }}">
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ \Carbon\Carbon::parse($laporan->tanggal_laporan)->format('d/m/Y') }}</td>
                        <td>
                            <div>
                                <strong>{{ $laporan->nama_pelapor }}</strong>
                                @if($laporan->user)
                                <br><small class="text-muted">{{ $laporan->user->role_label }}</small>
                                @endif
                            </div>
                        </td>
                        <td>
                            @if($laporan->labor)
                            <span class="badge bg-info">{{ $laporan->labor->nama_labor }}</span><br>
                            @endif
                            <small class="text-muted">{{ $laporan->kelas ?? '-' }}</small>
                        </td>
                        <td>{{ $laporan->nama_alat }}</td>
                        <td>
                            <span class="badge {{ $laporan->tingkat_badge_class }}">
                                {{ $laporan->tingkat_label }}
                            </span>
                        </td>
                        <td>
                            @if($laporan->admin_status === 'pending_review')
                                <span class="badge bg-warning text-dark">
                                    <i class="bi bi-clock me-1"></i>Perlu Review
                                </span>
                            @elseif($laporan->admin_status === 'approved_by_admin')
                                <span class="badge bg-success">
                                    <i class="bi bi-check-circle me-1"></i>Disetujui
                                </span>
                            @else
                                <span class="badge bg-danger">
                                    <i class="bi bi-x-circle me-1"></i>Ditolak
                                </span>
                            @endif
                        </td>
                        <td>
                            <span class="badge {{ $laporan->status_badge_class }}">
                                {{ $laporan->status }}
                            </span>
                        </td>
                        <td>
                            <div class="btn-group">
                                <button type="button" class="btn btn-sm btn-info text-white" data-bs-toggle="modal" data-bs-target="#viewModal{{ $laporan->id }}" title="Detail">
                                    <i class="bi bi-eye"></i>
                                </button>
                                
                                @if($laporan->admin_status === 'pending_review')
                                    <!-- Approve/Reject buttons for pending reports -->
                                    <button type="button" class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#approveModal{{ $laporan->id }}" title="Setujui & Teruskan">
                                        <i class="bi bi-check-circle"></i>
                                    </button>
                                    <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#rejectModal{{ $laporan->id }}" title="Tolak">
                                        <i class="bi bi-x-circle"></i>
                                    </button>
                                @else
                                    <!-- Process button for approved reports -->
                                    <button type="button" class="btn btn-sm btn-warning text-dark" data-bs-toggle="modal" data-bs-target="#processModal{{ $laporan->id }}" title="Proses">
                                        <i class="bi bi-gear"></i>
                                    </button>
                                @endif
                                
                                <form action="{{ route('admin.kelola.laporan.destroy', $laporan->id) }}" method="POST" onsubmit="return confirm('Hapus laporan ini?')" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    
                    <!-- View Modal -->
                    @include('admin.main.laporan.partials.view-modal', ['laporan' => $laporan])
                    
                    <!-- Approve Modal -->
                    @include('admin.main.laporan.partials.approve-modal', ['laporan' => $laporan])
                    
                    <!-- Reject Modal -->
                    @include('admin.main.laporan.partials.reject-modal', ['laporan' => $laporan])
                    
                    <!-- Process Modal -->
                    @include('admin.main.laporan.partials.process-modal', ['laporan' => $laporan])
                    
                    @empty
                    <tr>
                        <td colspan="9" class="text-center py-4">Belum ada laporan kerusakan</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
