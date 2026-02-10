# WORKFLOW LAPORAN KERUSAKAN - SISTEM LABORATORIUM SEKOLAH

## 📋 Overview
Sistem laporan kerusakan sekarang menggunakan workflow approval dimana:
- **Siswa** dapat langsung membuat laporan kerusakan
- **Admin Lab** mereview laporan siswa terlebih dahulu
- **Admin Lab** yang meneruskan ke atasan (Kepala Lab, Kepala Sekolah, Wakasek Akademik)

## 🔄 Workflow Detail

### 1. SISWA MELAPORKAN KERUSAKAN
**Akses:** `http://127.0.0.1:8000/siswa/laporan/create`

**Proses:**
- Siswa mengisi form laporan kerusakan
- Data pelapor otomatis terisi dari akun yang login
- Memilih laboratorium dan alat (dengan dropdown yang saling terkoneksi)
- Menjelaskan deskripsi kerusakan
- Upload foto (opsional)

**Yang Terjadi:**
```php
'admin_status' => 'pending_review'  // Status: Perlu Review Admin
'status' => 'Menunggu'              // Status Perbaikan: Menunggu
```

**Notifikasi:** 
- ✉️ Dikirim HANYA ke **Admin Lab & Teknisi**
- ❌ BELUM dikirim ke atasan (Kepala Lab, Kepala Sekolah, Wakasek)

---

### 2. ADMIN LAB MEREVIEW LAPORAN
**Akses:** `http://127.0.0.1:8000/admin/laporan`

**Tab "Perlu Review"** menampilkan laporan siswa yang belum direview (badge kuning)

#### Opsi A: ADMIN MENYETUJUI & MENERUSKAN
**Tombol:** ✅ Setujui & Teruskan (hijau)

**Admin dapat:**
1. Memilih siapa yang akan menerima notifikasi:
   - ☑️ Kepala Lab
   - ☑️ Kepala Sekolah  
   - ☑️ Wakasek Akademik
   
2. Jika tidak ada yang dipilih, menggunakan aturan default:
   - Otomatis ke: Kepala Lab & Wakasek Akademik
   - Untuk tingkat Sedang/Berat: Ditambah Kepala Sekolah

3. Menambahkan catatan admin (opsional)

**Yang Terjadi:**
```php
'admin_status' => 'approved_by_admin'  // Disetujui
'reviewed_by' => Auth::id()            // ID admin yang mereview
'reviewed_at' => now()                 // Waktu review
'notify_to' => json_encode([...])      // Daftar penerima notifikasi
```

**Notifikasi:** 
- ✉️ SEKARANG dikirim ke atasan yang dipilih
- 📧 Notifikasi otomatis terkirim ke Kepala Lab/Kepala Sekolah/Wakasek

#### Opsi B: ADMIN MENOLAK
**Tombol:** ❌ Tolak (merah)

**Admin HARUS:**
- Mengisi alasan penolakan (wajib)

**Yang Terjadi:**
```php
'admin_status' => 'rejected_by_admin'  // Ditolak
'status' => 'Ditolak'                  // Status perbaikan: Ditolak
'admin_notes' => 'Alasan penolakan'    // Catatan ditolak
```

**Notifikasi:** 
- ❌ TIDAK ada notifikasi dikirim
- Siswa dapat melihat status "Ditolak" dan alasan penolakan

---

### 3. ADMIN LAB MEMBUAT LAPORAN LANGSUNG
**Akses:** `http://127.0.0.1:8000/admin/laporan/create`

**Berbeda dengan laporan siswa:**
- Admin dapat memilih "Laporkan Kepada" langsung di form
- Laporan admin **OTOMATIS DISETUJUI** (tidak perlu review)

**Yang Terjadi:**
```php
'admin_status' => 'approved_by_admin'  // Langsung disetujui
'reviewed_by' => Auth::id()            // Admin sendiri
'reviewed_at' => now()                 // Saat dibuat
```

**Notifikasi:** 
- ✉️ LANGSUNG dikirim ke atasan yang dipilih
- Tidak perlu melalui workflow approval

---

## 📊 Tampilan Admin Laporan

### Tab 1: Semua Laporan
Menampilkan semua laporan (dari siswa & admin)

### Tab 2: Perlu Review (dengan badge jumlah)
Hanya menampilkan laporan siswa dengan `admin_status = 'pending_review'`
- Background kuning untuk laporan pending
- Tombol: ✅ Setujui | ❌ Tolak

### Tab 3: Sudah Disetujui  
Menampilkan laporan yang sudah direview/approved
- Tombol: ⚙️ Proses (untuk update status perbaikan)

---

## 🎯 Kolom Status di Tabel

| Kolom | Deskripsi |
|-------|-----------|
| **Status Admin** | `pending_review`, `approved_by_admin`, `rejected_by_admin` |
| **Status Perbaikan** | `Menunggu`, `Sedang Diperbaiki`, `Selesai`, `Ditolak` |

**Status Admin:**
- 🟡 Perlu Review (pending_review)
- 🟢 Disetujui (approved_by_admin)  
- 🔴 Ditolak (rejected_by_admin)

**Status Perbaikan:**
- 🟡 Menunggu
- 🔵 Sedang Diperbaiki
- 🟢 Selesai
- 🔴 Ditolak

---

## 🔗 Koneksi Data

### Data Pelapor
```php
'user_id' => Auth::id()                    // ID user yang login
'nama_pelapor' => Auth::user()->nama       // Nama otomatis terisi
'kelas' => $siswa->kelas                   // Kelas siswa (otomatis)

// Relationship
$laporan->user                             // User yang melapor
$laporan->user->role_label                 // Role pelapor (Siswa/Guru/Admin)
```

### Data Lab & Alat
```php
'labor_id' => $request->labor_id           // ID laboratorium
'inventaris_id' => $request->inventaris_id // ID alat/inventaris

// Relationship
$laporan->labor                            // Laboratorium
$laporan->labor->nama_labor               // Nama lab
$laporan->inventaris                      // Alat yang rusak
$laporan->inventaris->kondisi             // Kondisi alat
```

### Data Review Admin
```php
'reviewed_by' => Auth::id()                // Admin yang review
'reviewed_at' => now()                     // Waktu review
'admin_notes' => 'Catatan...'             // Catatan admin

// Relationship
$laporan->reviewer                         // Admin reviewer
$laporan->reviewer->nama                  // Nama reviewer
```

---

## 💡 Keuntungan Workflow Ini

1. **Kontrol Kualitas:**
   - Admin dapat memfilter laporan yang tidak valid
   - Mencegah spam laporan ke atasan

2. **Fleksibilitas:**
   - Admin dapat memilih siapa yang perlu tahu
   - Tidak semua laporan harus ke Kepala Sekolah

3. **Tracking Lengkap:**
   - Siapa yang melapor
   - Siapa yang mereview  
   - Siapa yang diberitahu
   - Kapan setiap tahap terjadi

4. **Efisiensi:**
   - Atasan hanya menerima laporan yang sudah divalidasi
   - Mengurangi noise notification

---

## 🛣️ Route yang Tersedia

### Siswa:
- GET `/siswa/laporan` - List laporan siswa
- GET `/siswa/laporan/create` - Form buat laporan
- POST `/siswa/laporan` - Submit laporan
- GET `/siswa/laporan/{id}` - Detail laporan

### Admin:
- GET `/admin/laporan` - List semua laporan (dengan tab)
- GET `/admin/laporan/create` - Form buat laporan
- POST `/admin/laporan` - Submit laporan (auto-approved)
- PUT `/admin/laporan/{id}` - Update status perbaikan
- DELETE `/admin/laporan/{id}` - Hapus laporan
- **POST `/admin/laporan/{id}/approve`** - Setujui & teruskan
- **POST `/admin/laporan/{id}/reject`** - Tolak laporan

---

## 📱 Notifikasi Logic

```php
// Di Model Laporan::getNotificationRecipients()

// 1. Jika laporan siswa yang belum direview
if (pending_review && siswa) {
    return Admin Lab + Teknisi;  // HANYA admin
}

// 2. Jika ditolak
if (rejected) {
    return [];  // TIDAK ada notifikasi
}

// 3. Jika sudah approved atau dari admin/guru
if (notify_to dipilih) {
    return Users sesuai pilihan;  // Custom
} else {
    return Kepala Lab + Wakasek + (Kepala Sekolah jika severe);  // Default
}
```

---

## 🗄️ Database Schema (Baru)

**Tabel: `laporan_kerusakan`**

Kolom baru yang ditambahkan:
```sql
admin_status     ENUM('pending_review', 'approved_by_admin', 'rejected_by_admin')
reviewed_by      FOREIGN KEY -> users.id
reviewed_at      TIMESTAMP
admin_notes      TEXT
notify_to        JSON  -- Array of user IDs
```

---

## ✅ Kesimpulan

**SEBELUM (Flow Lama):**
```
Siswa Lapor → Langsung ke Atasan (Kepala Lab, Kepala Sekolah, Wakasek)
```

**SEKARANG (Flow Baru):**
```
Siswa Lapor → Admin Lab Review → Jika Disetujui → Ke Atasan yang Dipilih
                                → Jika Ditolak → Selesai (tidak diteruskan)
```

**Keuntungan:**
- ✅ Admin Lab sebagai gatekeeper
- ✅ Kontrol laporan yang masuk ke atasan  
- ✅ Fleksibilitas routing notifikasi
- ✅ Tracking lengkap siapa review kapan

---

**Dokumentasi dibuat:** 2026-02-09
**Versi Sistem:** Laravel 11.x
**Database:** MySQL
