@extends('admin.layouts.main')

@section('css')
<style>
    .form-card {
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        padding: 2rem;
    }
    
    .form-section {
        margin-bottom: 2rem;
    }
    
    .form-section-title {
        font-size: 1.1rem;
        font-weight: 600;
        color: #2b6cb0;
        margin-bottom: 1rem;
        padding-bottom: 0.5rem;
        border-bottom: 2px solid #e2e8f0;
    }
    
    .user-select-item {
        padding: 0.75rem;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.2s;
    }
    
    .user-select-item:hover {
        background: #f7fafc;
        border-color: #4ecdc4;
    }
    
    .user-select-item.selected {
        background: #e6fffa;
        border-color: #4ecdc4;
    }
    
    .info-box {
        background: #e7f3ff;
        border-left: 4px solid #0d6efd;
        padding: 1rem;
        border-radius: 0 8px 8px 0;
        margin-bottom: 1.5rem;
    }
</style>
@endsection

@section('content')
<div class="container-fluid">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0">{{ $header }}</h1>
            <p class="text-muted mb-0">Input peminjaman atas nama siswa atau guru</p>
        </div>
        <a href="{{ route('admin.pinjam-alat.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-2"></i>Kembali
        </a>
    </div>
    
    <div class="info-box">
        <i class="bi bi-info-circle me-2"></i>
        <strong>Info:</strong> Sebagai admin, Anda dapat menginputkan peminjaman atas nama siswa atau guru. Data akan tercatat bahwa Anda yang melakukan input.
    </div>
    
    <div class="form-card">
        <form action="{{ route('admin.pinjam-alat.store') }}" method="POST">
            @csrf
            
            <!-- Section: Pilih User -->
            <div class="form-section">
                <h5 class="form-section-title">
                    <i class="bi bi-person me-2"></i>Pilih Peminjam
                </h5>
                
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

                <!-- Internal User Selection -->
                <div id="field_internal">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="filterRole" class="form-label">Filter Role</label>
                            <select class="form-select" id="filterRole">
                                <option value="">Semua</option>
                                <option value="siswa">Siswa</option>
                                <option value="guru">Guru</option>
                                <option value="staff">Staff</option>
                                <option value="teknisi">Teknisi</option>
                                <option value="kepala_lab">Kepala Lab</option>
                                <option value="admin_lab">Admin Lab</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="searchUser" class="form-label">Cari Nama</label>
                            <input type="text" class="form-control" id="searchUser" placeholder="Ketik nama...">
                        </div>
                    </div>
                    
                    <select name="user_id" id="user_id" class="form-select @error('user_id') is-invalid @enderror">
                        <option value="">-- Pilih Peminjam --</option>
                        @foreach($users as $user)
                            <option value="{{ $user->id }}" 
                                    data-role="{{ $user->role }}" 
                                    data-name="{{ strtolower($user->nama) }}"
                                    data-email="{{ strtolower($user->email) }}"
                                    {{ old('user_id') == $user->id ? 'selected' : '' }}>
                                [{{ strtoupper(str_replace('_', ' ', $user->role)) }}] {{ $user->nama }} - {{ $user->email }}
                            </option>
                        @endforeach
                    </select>
                    @error('user_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- External User Input -->
                <div id="field_external" class="d-none">
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Nama Peminjam / Instansi <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('nama_external') is-invalid @enderror" name="nama_external" placeholder="Masukkan nama peminjam atau instansi...">
                            @error('nama_external')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" name="email" placeholder="email@contoh.com">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">No. HP</label>
                            <input type="text" class="form-control" name="no_hp" placeholder="08xxxxxxxxxx">
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Section: Pilih Alat -->
            <div class="form-section">
                <h5 class="form-section-title">
                    <i class="bi bi-box-seam me-2"></i>Pilih Alat
                </h5>
                
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="filterLabor" class="form-label">Filter Laboratorium</label>
                        <select class="form-select" id="filterLabor">
                            <option value="">Semua Laboratorium</option>
                            @foreach($laborList as $labor)
                                <option value="{{ strtolower($labor->nama_labor) }}">{{ $labor->nama_labor }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label for="searchAlat" class="form-label">Cari Alat</label>
                        <input type="text" class="form-control" id="searchAlat" placeholder="Ketik nama alat...">
                    </div>
                </div>
                
                <select name="inventaris_id" id="inventaris_id" class="form-select @error('inventaris_id') is-invalid @enderror" required>
                    <option value="">-- Pilih Alat --</option>
                    @foreach($inventaris as $item)
                        <option value="{{ $item->id }}" 
                                data-lokasi="{{ strtolower($item->lokasi) }}"
                                data-name="{{ strtolower($item->nama_inventaris) }}"
                                data-stock="{{ $item->jumlah }}"
                                {{ old('inventaris_id') == $item->id ? 'selected' : '' }}>
                            {{ $item->nama_inventaris }} ({{ $item->lokasi }}) - Stok: {{ $item->jumlah }}
                        </option>
                    @endforeach
                </select>
                @error('inventaris_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            <!-- Section: Detail Peminjaman -->
            <div class="form-section">
                <h5 class="form-section-title">
                    <i class="bi bi-calendar-check me-2"></i>Detail Peminjaman
                </h5>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="jumlah" class="form-label">Jumlah <span class="text-danger">*</span></label>
                        <input type="number" class="form-control @error('jumlah') is-invalid @enderror" 
                               id="jumlah" name="jumlah" min="1" value="{{ old('jumlah', 1) }}" required>
                        @error('jumlah')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label for="tanggal_peminjaman" class="form-label">Tanggal Peminjaman <span class="text-danger">*</span></label>
                        <input type="date" class="form-control @error('tanggal_peminjaman') is-invalid @enderror" 
                               id="tanggal_peminjaman" name="tanggal_peminjaman" 
                               value="{{ old('tanggal_peminjaman', date('Y-m-d')) }}" required>
                        @error('tanggal_peminjaman')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label for="tanggal_kembali" class="form-label">Tanggal Pengembalian <span class="text-danger">*</span></label>
                        <input type="date" class="form-control @error('tanggal_kembali') is-invalid @enderror" 
                               id="tanggal_kembali" name="tanggal_kembali" 
                               value="{{ old('tanggal_kembali') }}" required>
                        @error('tanggal_kembali')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    @if($allowTakeHome)
                    <div class="col-md-6 mb-3">
                        <label for="lokasi_penggunaan" class="form-label">Lokasi Penggunaan</label>
                        <select class="form-select" id="lokasi_penggunaan" name="lokasi_penggunaan">
                            <option value="dalam_lab" {{ old('lokasi_penggunaan') == 'dalam_lab' ? 'selected' : '' }}>Di dalam Laboratorium</option>
                            <option value="dibawa_pulang" {{ old('lokasi_penggunaan') == 'dibawa_pulang' ? 'selected' : '' }}>Dibawa Pulang</option>
                        </select>
                    </div>
                    @endif
                </div>
                
                <div class="mb-3">
                    <label for="tujuan" class="form-label">Tujuan/Keperluan <span class="text-danger">*</span></label>
                    <textarea class="form-control @error('tujuan') is-invalid @enderror" 
                              id="tujuan" name="tujuan" rows="3" 
                              placeholder="Jelaskan tujuan peminjaman..." required>{{ old('tujuan') }}</textarea>
                    @error('tujuan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="mb-3">
                    <label for="catatan_admin" class="form-label">Catatan Admin (Opsional)</label>
                    <textarea class="form-control" id="catatan_admin" name="catatan_admin" rows="2" 
                              placeholder="Catatan tambahan...">{{ old('catatan_admin') }}</textarea>
                </div>
                
                <div class="form-check mb-3">
                    <input class="form-check-input" type="checkbox" id="auto_approve" name="auto_approve" value="1" {{ old('auto_approve') ? 'checked' : '' }}>
                    <label class="form-check-label" for="auto_approve">
                        <strong>Langsung Setujui</strong> - Peminjaman akan otomatis disetujui tanpa menunggu approval
                    </label>
                </div>
            </div>
            
            <!-- Submit -->
            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('admin.pinjam-alat.index') }}" class="btn btn-outline-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save me-2"></i>Simpan Peminjaman
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('script')
<script>
    function togglePeminjamType() {
        const type = document.querySelector('input[name="peminjam_type"]:checked').value;
        const internalField = document.getElementById('field_internal');
        const externalField = document.getElementById('field_external');
        const userSelect = document.getElementById('user_id');
        const nameInput = document.querySelector('input[name="nama_external"]');
        
        if (type === 'internal') {
            internalField.classList.remove('d-none');
            externalField.classList.add('d-none');
            userSelect.required = true;
            nameInput.required = false;
        } else {
            internalField.classList.add('d-none');
            externalField.classList.remove('d-none');
            userSelect.required = false;
            nameInput.required = true;
        }
    }

    // User filter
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
    
    // Inventaris filter
    document.getElementById('filterLabor').addEventListener('change', filterInventaris);
    document.getElementById('searchAlat').addEventListener('input', filterInventaris);
    
    function filterInventaris() {
        const laborFilter = document.getElementById('filterLabor').value.toLowerCase();
        const searchFilter = document.getElementById('searchAlat').value.toLowerCase();
        const select = document.getElementById('inventaris_id');
        
        Array.from(select.options).forEach(option => {
            if (option.value === '') {
                option.style.display = '';
                return;
            }
            
            const lokasi = option.dataset.lokasi || '';
            const name = option.dataset.name || '';
            
            let show = true;
            if (laborFilter && !lokasi.includes(laborFilter)) show = false;
            if (searchFilter && !name.includes(searchFilter)) show = false;
            
            option.style.display = show ? '' : 'none';
        });
    }
    
    // Update max jumlah based on stock
    document.getElementById('inventaris_id').addEventListener('change', function() {
        const selected = this.options[this.selectedIndex];
        const stock = selected.dataset.stock || 999;
        document.getElementById('jumlah').max = stock;
    });
</script>
@endsection
