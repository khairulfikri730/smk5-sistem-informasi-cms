<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PinjamEksternal;
use App\Models\Inventaris;
use App\Models\Labor;
use App\Models\User;
use App\Notifications\ExternalBorrowingNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Notification;

class PinjamEksternalController extends Controller
{
    /**
     * Display a listing of external borrowings
     */
    public function index(Request $request)
    {
        $title = 'Peminjaman Pihak Luar';
        $header = 'Daftar Peminjaman Pihak Luar';
        
        $query = PinjamEksternal::with(['inventaris', 'laboratorium', 'creator'])
            ->orderBy('created_at', 'desc');
        
        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        $pinjaman = $query->paginate(15);
        $statusOptions = PinjamEksternal::getStatusOptions();

        return view('admin.main.pinjam-eksternal.index', compact('title', 'header', 'pinjaman', 'statusOptions'));
    }

    /**
     * Show form for creating new external borrowing
     */
    public function create()
    {
        $title = 'Tambah Peminjaman Eksternal';
        $header = 'Tambah Peminjaman Pihak Luar';
        
        $inventaris = Inventaris::goodCondition()->orderBy('nama_inventaris')->get();
        $laboratorium = Labor::orderBy('nama_labor')->get();

        return view('admin.main.pinjam-eksternal.create', compact('title', 'header', 'inventaris', 'laboratorium'));
    }

    /**
     * Store a new external borrowing
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'inventaris_id' => 'required|exists:inventaris,id',
            'laboratorium_id' => 'nullable|exists:labor,id',
            'jumlah' => 'required|integer|min:1',
            'nama_peminjam' => 'required|string|max:255',
            'instansi' => 'nullable|string|max:255',
            'no_hp' => 'required|string|max:20',
            'email' => 'nullable|email|max:255',
            'alamat' => 'nullable|string',
            'no_identitas' => 'required|string|max:50',
            'foto_identitas' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'tanggal_pinjam' => 'required|date|after_or_equal:today',
            'tanggal_kembali' => 'required|date|after:tanggal_pinjam',
            'tujuan' => 'required|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput()
                ->with('status', 'error')
                ->with('title', 'Gagal')
                ->with('message', 'Validasi gagal, mohon periksa form kembali');
        }

        // Handle foto identitas upload
        $fotoPath = null;
        if ($request->hasFile('foto_identitas')) {
            $fotoPath = $request->file('foto_identitas')->store('identitas-peminjam', 'public');
        }

        // Create external borrowing
        $pinjam = PinjamEksternal::create([
            'inventaris_id' => $request->inventaris_id,
            'laboratorium_id' => $request->laboratorium_id,
            'jumlah' => $request->jumlah,
            'nama_peminjam' => $request->nama_peminjam,
            'instansi' => $request->instansi,
            'no_hp' => $request->no_hp,
            'email' => $request->email,
            'alamat' => $request->alamat,
            'no_identitas' => $request->no_identitas,
            'foto_identitas' => $fotoPath,
            'tanggal_pinjam' => $request->tanggal_pinjam,
            'tanggal_kembali' => $request->tanggal_kembali,
            'tujuan' => $request->tujuan,
            'status' => PinjamEksternal::STATUS_MENUNGGU_KEPALA_LAB,
            'created_by' => Auth::id(),
        ]);

        // Notify kepala lab
        $kepalaLab = User::where('role', 'kepala_lab')->get();
        if ($kepalaLab->isNotEmpty()) {
            Notification::send($kepalaLab, new ExternalBorrowingNotification($pinjam, 'new'));
        }

        return redirect()->route('admin.pinjam-eksternal.index')
            ->with('status', 'success')
            ->with('title', 'Berhasil')
            ->with('message', 'Peminjaman berhasil dicatat, menunggu persetujuan Kepala Lab');
    }

    /**
     * Display the specified external borrowing
     */
    public function show($id)
    {
        $title = 'Detail Peminjaman Eksternal';
        $header = 'Detail Peminjaman Pihak Luar';
        
        $pinjam = PinjamEksternal::with(['inventaris', 'laboratorium', 'creator', 'approverKepalaLab', 'approverKepalaSekolah'])
            ->findOrFail($id);
        
        $kondisiOptions = PinjamEksternal::getKondisiKembaliOptions();

        return view('admin.main.pinjam-eksternal.show', compact('title', 'header', 'pinjam', 'kondisiOptions'));
    }

    /**
     * Show form for editing external borrowing
     */
    public function edit($id)
    {
        $pinjam = PinjamEksternal::findOrFail($id);
        
        // Only allow edit if still pending
        if (!in_array($pinjam->status, [PinjamEksternal::STATUS_MENUNGGU_KEPALA_LAB])) {
            return redirect()->route('admin.pinjam-eksternal.show', $id)
                ->with('status', 'error')
                ->with('title', 'Gagal')
                ->with('message', 'Peminjaman tidak dapat diedit karena sudah diproses');
        }
        
        $title = 'Edit Peminjaman Eksternal';
        $header = 'Edit Peminjaman Pihak Luar';
        
        $inventaris = Inventaris::goodCondition()->orderBy('nama_inventaris')->get();
        $laboratorium = Labor::orderBy('nama_labor')->get();

        return view('admin.main.pinjam-eksternal.edit', compact('title', 'header', 'pinjam', 'inventaris', 'laboratorium'));
    }

    /**
     * Update the specified external borrowing
     */
    public function update(Request $request, $id)
    {
        $pinjam = PinjamEksternal::findOrFail($id);
        
        $validator = Validator::make($request->all(), [
            'inventaris_id' => 'required|exists:inventaris,id',
            'laboratorium_id' => 'nullable|exists:labor,id',
            'jumlah' => 'required|integer|min:1',
            'nama_peminjam' => 'required|string|max:255',
            'instansi' => 'nullable|string|max:255',
            'no_hp' => 'required|string|max:20',
            'email' => 'nullable|email|max:255',
            'alamat' => 'nullable|string',
            'no_identitas' => 'required|string|max:50',
            'foto_identitas' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali' => 'required|date|after:tanggal_pinjam',
            'tujuan' => 'required|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput()
                ->with('status', 'error')
                ->with('title', 'Gagal')
                ->with('message', 'Validasi gagal, mohon periksa form kembali');
        }

        // Handle foto identitas upload
        if ($request->hasFile('foto_identitas')) {
            // Delete old photo
            if ($pinjam->foto_identitas) {
                Storage::disk('public')->delete($pinjam->foto_identitas);
            }
            $pinjam->foto_identitas = $request->file('foto_identitas')->store('identitas-peminjam', 'public');
        }

        $pinjam->fill($request->except('foto_identitas'));
        $pinjam->save();

        return redirect()->route('admin.pinjam-eksternal.show', $id)
            ->with('status', 'success')
            ->with('title', 'Berhasil')
            ->with('message', 'Data peminjaman berhasil diperbarui');
    }

    /**
     * Approve by Kepala Lab
     */
    public function approveKepalaLab($id)
    {
        $pinjam = PinjamEksternal::findOrFail($id);
        
        // Verify user role
        if (!Auth::user()->isKepalaLab() && !Auth::user()->isSuperAdmin()) {
            return redirect()->back()
                ->with('status', 'error')
                ->with('title', 'Gagal')
                ->with('message', 'Anda tidak memiliki akses untuk menyetujui peminjaman ini');
        }
        
        if ($pinjam->approveByKepalaLab(Auth::user())) {
            return redirect()->route('admin.pinjam-eksternal.show', $id)
                ->with('status', 'success')
                ->with('title', 'Berhasil')
                ->with('message', 'Peminjaman berhasil disetujui, menunggu persetujuan Kepala Sekolah');
        }

        return redirect()->back()
            ->with('status', 'error')
            ->with('title', 'Gagal')
            ->with('message', 'Peminjaman tidak dapat disetujui');
    }

    /**
     * Approve by Kepala Sekolah
     */
    public function approveKepalaSekolah($id)
    {
        $pinjam = PinjamEksternal::findOrFail($id);
        
        // Verify user role
        if (!Auth::user()->isKepalaSekolah() && !Auth::user()->isSuperAdmin()) {
            return redirect()->back()
                ->with('status', 'error')
                ->with('title', 'Gagal')
                ->with('message', 'Anda tidak memiliki akses untuk menyetujui peminjaman ini');
        }
        
        if ($pinjam->approveByKepalaSekolah(Auth::user())) {
            return redirect()->route('admin.pinjam-eksternal.show', $id)
                ->with('status', 'success')
                ->with('title', 'Berhasil')
                ->with('message', 'Peminjaman berhasil disetujui sepenuhnya');
        }

        return redirect()->back()
            ->with('status', 'error')
            ->with('title', 'Gagal')
            ->with('message', 'Peminjaman tidak dapat disetujui');
    }

    /**
     * Reject borrowing
     */
    public function reject(Request $request, $id)
    {
        $pinjam = PinjamEksternal::findOrFail($id);
        
        $validator = Validator::make($request->all(), [
            'alasan_penolakan' => 'required|string|max:500',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->with('status', 'error')
                ->with('title', 'Gagal')
                ->with('message', 'Alasan penolakan wajib diisi');
        }
        
        if ($pinjam->reject(Auth::user(), $request->alasan_penolakan)) {
            return redirect()->route('admin.pinjam-eksternal.show', $id)
                ->with('status', 'success')
                ->with('title', 'Berhasil')
                ->with('message', 'Peminjaman berhasil ditolak');
        }

        return redirect()->back()
            ->with('status', 'error')
            ->with('title', 'Gagal')
            ->with('message', 'Peminjaman tidak dapat ditolak');
    }

    /**
     * Mark as borrowed (handed over)
     */
    public function markBorrowed($id)
    {
        $pinjam = PinjamEksternal::findOrFail($id);
        
        if ($pinjam->markAsBorrowed()) {
            return redirect()->route('admin.pinjam-eksternal.show', $id)
                ->with('status', 'success')
                ->with('title', 'Berhasil')
                ->with('message', 'Alat telah diserahkan ke peminjam');
        }

        return redirect()->back()
            ->with('status', 'error')
            ->with('title', 'Gagal')
            ->with('message', 'Tidak dapat menandai alat sebagai dipinjam');
    }

    /**
     * Mark as returned
     */
    public function markReturned(Request $request, $id)
    {
        $pinjam = PinjamEksternal::findOrFail($id);
        
        $validator = Validator::make($request->all(), [
            'kondisi_kembali' => 'required|in:baik,rusak_ringan,rusak_sedang,rusak_berat,hilang',
            'catatan_kerusakan' => 'nullable|string',
            'nilai_ganti_rugi' => 'nullable|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->with('status', 'error')
                ->with('title', 'Gagal')
                ->with('message', 'Validasi gagal');
        }
        
        if ($pinjam->markAsReturned(
            $request->kondisi_kembali,
            $request->catatan_kerusakan,
            $request->nilai_ganti_rugi
        )) {
            $message = 'Pengembalian berhasil dicatat';
            if ($pinjam->hasDamageOrLoss()) {
                $message .= '. Perhatian: Alat dikembalikan dalam kondisi rusak/hilang';
            }
            
            return redirect()->route('admin.pinjam-eksternal.show', $id)
                ->with('status', 'success')
                ->with('title', 'Berhasil')
                ->with('message', $message);
        }

        return redirect()->back()
            ->with('status', 'error')
            ->with('title', 'Gagal')
            ->with('message', 'Tidak dapat mencatat pengembalian');
    }

    /**
     * Delete external borrowing
     */
    public function destroy($id)
    {
        $pinjam = PinjamEksternal::findOrFail($id);
        
        // Only allow delete if still pending
        if (!in_array($pinjam->status, [PinjamEksternal::STATUS_MENUNGGU_KEPALA_LAB, PinjamEksternal::STATUS_DITOLAK])) {
            return redirect()->back()
                ->with('status', 'error')
                ->with('title', 'Gagal')
                ->with('message', 'Peminjaman tidak dapat dihapus karena sudah diproses');
        }
        
        // Delete foto identitas if exists
        if ($pinjam->foto_identitas) {
            Storage::disk('public')->delete($pinjam->foto_identitas);
        }
        
        $pinjam->delete();

        return redirect()->route('admin.pinjam-eksternal.index')
            ->with('status', 'success')
            ->with('title', 'Berhasil')
            ->with('message', 'Data peminjaman berhasil dihapus');
    }
}
