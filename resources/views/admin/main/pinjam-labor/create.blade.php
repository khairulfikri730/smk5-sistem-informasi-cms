@extends('admin.layouts.main')

@section('content')
<div class="container-fluid">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0">{{ $header }}</h1>
            <p class="text-muted mb-0">Form input peminjaman ruangan data</p>
        </div>
        <a href="{{ route('admin.pinjam-labor.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-2"></i>Kembali
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ route('admin.pinjam-labor.store') }}" method="POST">
                @csrf
                
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Tipe Peminjam</label>
                        <div class="d-flex gap-3">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="peminjam_type" id="type_internal" value="internal" checked onchange="togglePeminjamType()">
                                <label class="form-check-label" for="type_internal">Internal (Guru/Staff/Siswa)</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="peminjam_type" id="type_external" value="external" onchange="togglePeminjamType()">
                                <label class="form-check-label" for="type_external">Pihak Luar</label>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6" id="field_internal">
                        <label class="form-label">Pilih Peminjam <span class="text-danger">*</span></label>
                        
                        <!-- Search & Filter -->
                        <div class="row g-2 mb-2">
                            <div class="col-md-5">
                                <select class="form-select form-select-sm" id="filterRole">
                                    <option value="">Semua Role</option>
                                    <option value="guru">Guru</option>
                                    <option value="teknisi">Teknisi</option>
                                    <option value="kepala_lab">Kepala Lab</option>
                                    <option value="admin_lab">Admin Lab</option>
                                </select>
                            </div>
                            <div class="col-md-7">
                                <input type="text" class="form-control form-control-sm" id="searchUser" placeholder="Cari nama atau email...">
                            </div>
                        </div>

                        <select class="form-select @error('user_id') is-invalid @enderror" name="user_id" id="user_id">
                            <option value="">-- Pilih User --</option>
                            @foreach($users as $user)
                            <option value="{{ $user->id }}" 
                                    data-role="{{ $user->role }}" 
                                    data-name="{{ strtolower($user->nama) }}"
                                    data-email="{{ strtolower($user->email) }}">
                                [{{ strtoupper(str_replace('_', ' ', $user->role)) }}] {{ $user->nama }} - {{ $user->email }}
                            </option>
                            @endforeach
                        </select>
                        @error('user_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6 d-none" id="field_external">
                        <div class="row">
                            <div class="col-md-12 mb-2">
                                <label class="form-label">Nama Peminjam <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('nama_external') is-invalid @enderror" name="nama_external" placeholder="Masukkan nama peminjam / instansi">
                                @error('nama_external')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Email</label>
                                <input type="email" class="form-control" name="email" placeholder="email@contoh.com">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">No. HP</label>
                                <input type="text" class="form-control" name="no_hp" placeholder="08xxxxxxxxxx">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Ruangan <span class="text-danger">*</span></label>
                        <select class="form-select @error('labor_id') is-invalid @enderror" name="labor_id">
                            <option value="">-- Pilih Ruangan --</option>
                            @foreach($labors as $lab)
                            <option value="{{ $lab->id }}">{{ $lab->nama_labor }}</option>
                            @endforeach
                        </select>
                        @error('labor_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Tanggal Peminjaman <span class="text-danger">*</span></label>
                        <input type="date" class="form-control @error('tanggal') is-invalid @enderror" name="tanggal" value="{{ date('Y-m-d') }}">
                        @error('tanggal')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Waktu Mulai <span class="text-danger">*</span></label>
                        <input type="time" class="form-control @error('waktu_mulai') is-invalid @enderror" name="waktu_mulai" value="08:00">
                        @error('waktu_mulai')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Waktu Selesai <span class="text-danger">*</span></label>
                        <input type="time" class="form-control @error('waktu_selesai') is-invalid @enderror" name="waktu_selesai" value="10:00">
                        @error('waktu_selesai')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Keperluan <span class="text-danger">*</span></label>
                    <textarea class="form-control @error('keperluan') is-invalid @enderror" name="keperluan" rows="3" placeholder="Jelaskan keperluan peminjaman..."></textarea>
                    @error('keperluan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Status Awal</label>
                        <select class="form-select" name="status">
                            <option value="Menunggu">Menunggu Persetujuan</option>
                            <option value="Disetujui" selected>Langsung Disetujui</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Catatan Admin</label>
                        <textarea class="form-control" name="catatan_admin" rows="1"></textarea>
                    </div>
                </div>

                <div class="d-flex justify-content-end">
                    <button type="submit" class="btn btn-primary">Simpan Peminjaman</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function togglePeminjamType() {
        const type = document.querySelector('input[name="peminjam_type"]:checked').value;
        const internalField = document.getElementById('field_internal');
        const externalField = document.getElementById('field_external');
        
        if (type === 'internal') {
            internalField.classList.remove('d-none');
            externalField.classList.add('d-none');
        } else {
            internalField.classList.add('d-none');
            externalField.classList.remove('d-none');
        }
    }

    // User Filter Logic
    document.getElementById('filterRole').addEventListener('change', filterUsers);
    document.getElementById('searchUser').addEventListener('input', filterUsers);

    function filterUsers() {
        const roleFilter = document.getElementById('filterRole').value.toLowerCase();
        const searchFilter = document.getElementById('searchUser').value.toLowerCase();
        const select = document.getElementById('user_id');
        
        Array.from(select.options).forEach(option => {
            if (option.value === '') {
                option.style.display = '';
                return;
            }
            
            const role = option.dataset.role || '';
            const name = option.dataset.name || '';
            const email = option.dataset.email || '';
            
            let show = true;
            if (roleFilter && role !== roleFilter) show = false;
            if (searchFilter && !name.includes(searchFilter) && !email.includes(searchFilter)) show = false;
            
            option.style.display = show ? '' : 'none';
        });
    }
</script>
@endsection
