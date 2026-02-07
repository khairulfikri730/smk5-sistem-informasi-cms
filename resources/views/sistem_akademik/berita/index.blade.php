@extends('sistem_akademik.layouts.main')

@section('content')
    <div class="container mt-3 mb-3">
        <h1>Data Berita</h1>
        <div class="card p-3 ">
            <a href="{{ route('sistem_akademik.berita.create') }}" class="px-2 py-1 rounded-3 text-decoration-none mb-3" style="width:12%;">Tambah Berita</a>
            <table class="table table-bordered" id="data-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Foto</th>
                        <th>Judul</th>
                        <th>Isi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($berita as $index => $b)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td><img src="{{ asset('assets/berita/' . $b->foto) }}" alt="" style="height: 100px; object-fit:cover; aspect-ratio: 4/3;"></td>
                            <td>{{ $b->judul }}</td>
                            <td>{{ Str::limit($b->isi, 100)}}</td>
                            <td>
                                <a href="{{ route('sistem_akademik.berita.edit', $b->id) }}" class="btn btn-warning"><i class="bi bi-pencil-square"></i></a>
                                <form action="{{ route('sistem_akademik.berita.destroy', $b->id) }}" method="post" id="deleteForm{{ $b->id }}">
                                    @csrf
                                    @method('delete')
                                    <a href="javascript:void(0)" onclick="confirmDelete('{{ $b->id }}')" class="btn btn-danger"><i class="bi bi-trash"></i></a>
                                </form>
                            </td>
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
            $('#data-table').DataTable();
        });
    </script>
@endsection