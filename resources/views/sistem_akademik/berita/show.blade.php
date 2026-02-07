@extends('sistem_akademik.layouts.main')

@section('css')
    <style>
        a {
            background-color: #004080;
            color: white;
            font-weight: bold;
            cursor: pointer;
            border: none;
        }

        a:hover {
            background-color: #002b5c;
        }

        .card-img-top{
            height: 500px;
            object-fit: cover;
            aspect-ratio: 3/4;
        }
    </style>
@endsection

@section('content')
    <div class="container mt-3 mb-3">
        <h1>{{ $header }}</h1>
        <div class="card p-3">
            <!-- Gambar Berita -->
            <img src="{{ asset('assets/berita/' . $berita->foto) }}" alt="Gambar Berita" class="card-img-top">
            <!-- Judul Berita -->
            <div class="card-body">
                <h2 class="card-title mb-3 fw-semibold">{{ $berita->judul }}</h3>
                <p class="card-text">{!! nl2br(e($berita->isi)) !!}</p>
            </div>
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