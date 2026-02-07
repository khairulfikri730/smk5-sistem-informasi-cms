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
        <h2>{{ $header }}</h2>
        <div class="card p-4">
            <form action="{{ isset($spp) ? route('sistem_akademik.spp.update', $spp->id) : route('sistem_akademik.spp.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @if(isset($spp))
                    @method('PUT')
                @endif

                <div class="mb-3">
                    <label>Nama:</label>
                    <select 
                        name="user_id" 
                        id="user_id" 
                        class="form-control" 
                        required>
                            <option value="" disabled selected>-- Pilih Nama --</option>
                            @foreach($users as $user)
                                <option value="{{ $user->id }}" {{ old('user_id', $spp->user_id ?? '') == $user->id ? 'selected' : '' }}>
                                    {{ $user->nama }}
                                </option>
                            @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label>Jumlah:</label>
                    <input class="form-control" type="number" name="jumlah_spp" value="{{ $spp->jumlah_spp ?? '' }}">
                </div>
                <div class="mb-3">
                    <label for="status_pembayaran">Status Bayar:</label>
                    <select class="form-control" name="status_pembayaran" id="status_pembayaran" required>
                        <option value="Belum Lunas" <?php echo (isset($spp) && $spp->status_pembayaran == 'Belum Lunas') ? 'selected' : ''; ?>>
                            Belum Lunas</option>
                        <option value="Lunas" <?php echo (isset($spp) && $spp->status_pembayaran == 'Lunas') ? 'selected' : ''; ?>>
                            Lunas</option>
                    </select>
                </div>

                <button class="px-2 py-1 rounded-3 " type="submit">Simpan</button>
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