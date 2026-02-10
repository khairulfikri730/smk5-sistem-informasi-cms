@extends('admin.layouts.main')

@section('content')
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">{{ $title }}</h1>
</div>

@if(session('status'))
<div class="alert alert-{{ session('status') == 'success' ? 'success' : 'danger' }} alert-dismissible fade show" role="alert">
    <strong>{{ session('title') }}</strong> {{ session('message') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">{{ $header }}</h6>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('admin.kepala-lab.equipment-actions') }}" class="mb-4">
            <div class="row">
                <div class="col-md-4 mb-2">
                    <select name="kondisi" class="form-select">
                        <option value="">Semua Kondisi Rusak</option>
                        <option value="Rusak Ringan" {{ request('kondisi') == 'Rusak Ringan' ? 'selected' : '' }}>Rusak Ringan</option>
                        <option value="Rusak Sedang" {{ request('kondisi') == 'Rusak Sedang' ? 'selected' : '' }}>Rusak Sedang</option>
                        <option value="Rusak Berat" {{ request('kondisi') == 'Rusak Berat' ? 'selected' : '' }}>Rusak Berat</option>
                    </select>
                </div>
                <div class="col-md-4 mb-2">
                    <input type="text" name="lokasi" class="form-control" placeholder="Cari Lokasi/Lab..." value="{{ request('lokasi') }}">
                </div>
                <div class="col-md-4 mb-2">
                    <button type="submit" class="btn btn-primary w-100"><i class="bi bi-filter me-1"></i> Filter</button>
                </div>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-bordered table-hover" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <th>Alat & Kode</th>
                        <th>Kondisi</th>
                        <th>Lokasi</th>
                        <th>Tindak Lanjut Saat Ini</th>
                        <th width="20%">Aksi Keputusan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($equipment as $index => $item)
                    <tr class="{{ $item->kondisi == 'Rusak Berat' ? 'table-danger' : ($item->kondisi == 'Rusak Sedang' ? 'table-warning' : '') }}">
                        <td>{{ $equipment->firstItem() + $index }}</td>
                        <td>
                            <div class="font-weight-bold">{{ $item->nama_inventaris }}</div>
                            <small class="text-muted">{{ $item->kode_inventaris }}</small>
                        </td>
                        <td>
                            <span class="badge {{ $item->kondisi == 'Rusak Berat' ? 'bg-danger' : ($item->kondisi == 'Rusak Sedang' ? 'bg-warning text-dark' : 'bg-info text-dark') }}">
                                {{ $item->kondisi }}
                            </span>
                        </td>
                        <td>{{ $item->lokasi }}</td>
                        <td>
                            @if($item->tindak_lanjut)
                                <span class="text-capitalize font-weight-bold text-primary">{{ $item->tindak_lanjut }}</span>
                                <div class="small text-muted">{{ $item->catatan_kepala_lab }}</div>
                            @else
                                <span class="text-muted italic">Belum ditentukan</span>
                            @endif
                        </td>
                        <td>
                            <button type="button" class="btn btn-sm btn-primary w-100" data-bs-toggle="modal" data-bs-target="#actionModal{{ $item->id }}">
                                <i class="bi bi-pencil-square me-1"></i> Tentukan Tindakan
                            </button>

                            <!-- Action Modal -->
                            <div class="modal fade" id="actionModal{{ $item->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content text-start">
                                        <form action="{{ route('admin.kepala-lab.equipment-actions.update', $item->id) }}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <div class="modal-header">
                                                <h5 class="modal-title">Tindak Lanjut: {{ $item->nama_inventaris }}</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="mb-3">
                                                    <label class="form-label font-weight-bold">Status Kondisi: {{ $item->kondisi }}</label>
                                                    <p class="small text-muted">Berdasarkan kondisi di atas, tentukan langkah selanjutnya.</p>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">Keputusan Tindak Lanjut <span class="text-danger">*</span></label>
                                                    <div class="form-check mb-2">
                                                        <input class="form-check-input" type="radio" name="tindak_lanjut" id="repair{{ $item->id }}" value="perbaikan" {{ $item->tindak_lanjut == 'perbaikan' ? 'checked' : '' }} required>
                                                        <label class="form-check-label" for="repair{{ $item->id }}">
                                                            <strong>Perbaikan</strong> (Ajukan ke Teknisi/Vendor)
                                                        </label>
                                                    </div>
                                                    <div class="form-check mb-2">
                                                        <input class="form-check-input" type="radio" name="tindak_lanjut" id="maintain{{ $item->id }}" value="pemeliharaan" {{ $item->tindak_lanjut == 'pemeliharaan' ? 'checked' : '' }}>
                                                        <label class="form-check-label" for="maintain{{ $item->id }}">
                                                            <strong>Pemeliharaan</strong> (Pembersihan/Kalibrasi Rutin)
                                                        </label>
                                                    </div>
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="radio" name="tindak_lanjut" id="dispose{{ $item->id }}" value="penghapusan" {{ $item->tindak_lanjut == 'penghapusan' || $item->kondisi == 'Rusak Berat' ? 'checked' : '' }}>
                                                        <label class="form-check-label" for="dispose{{ $item->id }}">
                                                            <strong>Penghapusan</strong> (Usulkan Hapus ke Kepala Sekolah)
                                                        </label>
                                                    </div>
                                                </div>
                                                <div class="mb-3">
                                                    <label for="catatan" class="form-label">Catatan Teknis</label>
                                                    <textarea class="form-control" name="catatan" rows="3" placeholder="Contoh: Sparepart sudah tidak tersedia atau biaya perbaikan terlalu mahal.">{{ $item->catatan_kepala_lab }}</textarea>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                <button type="submit" class="btn btn-primary">Simpan Keputusan</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">Tidak ada alat yang memerlukan tindak lanjut saat ini.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="d-flex justify-content-end mt-3">
            {{ $equipment->links() }}
        </div>
    </div>
</div>
@endsection
