@extends('perpustakaan.layouts.main')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-12">
            <h1 class="page-title">Data Peminjaman Buku</h1>
            <p class="text-muted mb-4">Kelola dan pantau status peminjaman buku dari perpustakaan SMK Negeri 5 Padang</p>
            
            <div class="table-container">
                <div class="table-responsive">
                    <table class="table" id="data-table">
                        <thead>
                            <tr>
                                <th class="d-none d-md-table-cell">No</th>
                                <th>Nama</th>
                                <th>Buku</th>
                                <th class="d-none d-md-table-cell">Tanggal</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($peminjaman as $index => $p)
                            <tr>
                                <td class="d-none d-md-table-cell" data-label="No">{{ $index + 1 }}</td>
                                <td data-label="Nama">{{ $p->nama }}</td>
                                <td data-label="Buku">{{ $p->buku->judul }}</td>
                                <td class="d-none d-md-table-cell" data-label="Tanggal">{{ \Carbon\Carbon::parse($p->tanggal_pinjam)->format('d/m/Y') }}</td>
                                <td data-label="Status">
                                    @if ($p->status == 'Menunggu')
                                        <span class="status-badge status-pending">Menunggu</span>
                                    @elseif ($p->status == 'Ditolak')
                                        <span class="status-badge status-rejected">Ditolak</span>
                                    @elseif ($p->status == 'Disetujui')
                                        <span class="status-badge status-approved">Disetujui</span>
                                    @elseif ($p->status == 'Dikembalikan')
                                        <span class="status-badge status-returned">Dikembalikan</span>
                                    @endif
                                </td>
                                <td data-label="Aksi">
                                    <div class="action-buttons">
                                        @if ($p->status != 'Dikembalikan')
                                            <a href="{{ route('perpustakaan.peminjaman.edit', $p->id) }}" class="btn-action btn-edit" title="Edit">
                                                <i class="bi bi-pencil-square"></i>
                                            </a>
                                        @endif
                                        <form action="{{ route('perpustakaan.peminjaman.destroy', $p->id) }}" method="post" id="deleteForm{{ $p->id }}">
                                            @csrf
                                            @method('delete')
                                            <button type="button" onclick="Perpustakaan.confirmDelete('{{ $p->id }}')" class="btn-action btn-delete" title="Hapus">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection