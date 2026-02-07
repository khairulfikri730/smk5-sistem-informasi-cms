@extends('sistem_akademik.layouts.main')

@section('css')
    <style>
        button {
            background-color: #004080;
            color: white;
            font-weight: bold;
            cursor: pointer;
            border: none;
        }

        button:hover {
            background-color: #002b5c;
        }
    </style>
@endsection

@section('content')
    <div class="container mt-4 mb-4">
        <h2>{{ isset($spp) ? 'Edit Spp' : 'Tambah Spp' }}</h2>
        <div class="card p-4">
            <form action="{{ isset($berita) ? route('sistem_akademik.berita.update', $berita->id) : route('sistem_akademik.berita.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @if(isset($berita))
                    @method('PUT')
                @endif

                <label for="foto">Foto</label><br>  
                <img src="{{ isset($berita) ? asset('assets/berita/'. $berita->foto) : '' }}" width="120" height="120" id="output_image" class="mb-3" alt="">
                <input type="file" id="upload" name="foto" onchange="preview_image(event)" class="form-control mb-3"/>

                <!-- Nama -->
                <div class="mb-3">
                    <label for="judul" class="form-label">Judul</label>
                    <input 
                        type="text" 
                        class="form-control" 
                        id="judul" 
                        name="judul" 
                        value="{{ old('judul', $berita->judul ?? '') }}" 
                        required>
                </div>

                <div class="mb-3">
                    <label for="isi" class="form-label">Isi</label>
                    <textarea 
                        class="form-control" 
                        id="isi" 
                        name="isi" 
                        rows="3" 
                        required>{{ old('isi', $berita->isi ?? '') }}</textarea>
                </div>

                <!-- Submit Button -->
                <button class="px-2 py-1 rounded-3" type="submit">Simpan</button>
            </form>
        </div>
    </div>
@endsection

@section('script')
    <script>
        $(document).ready(function(){
            $('#data-table').DataTable();
        });
    </script>
    <script type='text/javascript'>
        function preview_image(event) {
            var reader = new FileReader();
            reader.onload = function() {
                var output = document.getElementById('output_image');
                output.src = reader.result;
            }
            reader.readAsDataURL(event.target.files[0]);
        }
    </script>
@endsection