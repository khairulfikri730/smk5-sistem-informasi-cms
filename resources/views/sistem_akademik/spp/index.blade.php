@extends('sistem_akademik.layouts.main')

@section('content')
    <div class="container mt-3 mb-3">
        <h1>{{ $header }}</h1>
        <div class="card p-3 ">
            @if(Auth::check() && Auth::user()->role == 'admin')
                <a href="{{ route('sistem_akademik.spp.create') }}" class="px-2 py-1 rounded-3 text-decoration-none mb-3" style="width:16%;">Tambah {{ $header }}</a>
            @endif
            <table class="table table-bordered" id="data-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>NISN</th>
                        <th>Jumlah SPP</th>
                        <th>Tanggal Bayar</th>
                        <th>Status</th>
                        @if(Auth::check() && Auth::user()->role == 'admin')
                            <th>Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @foreach ($spps as $index => $spp)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $spp->nama }}</td>
                            <td>{{ $spp->nisn }}</td>
                            <td>Rp. {{ number_format($spp->jumlah_spp, 0, ',', '.') }}</td>
                            <td>{{ ($spp->tanggal_pembayaran) ? \Carbon\Carbon::parse($spp->tanggal_pembayaran)->format('d F Y') : '-' }}</td>
                            <td>{{ $spp->status_pembayaran }}</td>
                            @if (Auth::check() && Auth::user()->role == 'admin')
                                <td>
                                    <a href="{{ route('sistem_akademik.spp.edit', $spp->id) }}" class="btn btn-warning"><i class="bi bi-pencil-square"></i></a>
                                    <form action="{{ route('sistem_akademik.spp.destroy', $spp->id) }}" method="post" id="deleteForm{{ $spp->id }}">
                                        @csrf
                                        @method('delete')
                                        <a href="javascript:void(0)" onclick="confirmDelete('{{ $spp->id }}')" class="btn btn-danger"><i class="bi bi-trash"></i></a>
                                    </form>
                                </td>
                            @endif
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection

@section('script')
<script>
    $(document).ready(function(){
        // Check if DataTable is already initialized before initializing it
        if (!$.fn.DataTable.isDataTable('#data-table')) {
            $('#data-table').DataTable({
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
                }
            });
        }
    });
    
    function confirmDelete(id) {
        Swal.fire({
            title: "Apakah anda yakin?",
            text: "Data kelas akan dihapus secara permanen!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#dc3545",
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