<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Inventaris;
use App\Models\PinjamInventaris;
use App\Models\ActivityLog;
use App\Models\LabSetting;
use App\Models\User;
use App\Models\Siswa;
use App\Models\Labor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class PinjamAlatAdminController extends Controller
{
    /**
     * Display a listing of all borrowings
     */
    public function index(Request $request)
    {
        $title = 'Kelola Peminjaman Alat';
        $header = 'Daftar Peminjaman Alat';
        
        $query = PinjamInventaris::with(['user', 'inventarisItem', 'createdBy'])
            ->orderBy('created_at', 'desc');
        
        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        // Filter by date range
        if ($request->filled('dari_tanggal')) {
            $query->whereDate('tanggal_peminjaman', '>=', $request->dari_tanggal);
        }
        if ($request->filled('sampai_tanggal')) {
            $query->whereDate('tanggal_peminjaman', '<=', $request->sampai_tanggal);
        }
        
        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->whereHas('user', function($u) use ($search) {
                    $u->where('nama', 'like', "%{$search}%");
                })
                ->orWhereHas('inventarisItem', function($i) use ($search) {
                    $i->where('nama_inventaris', 'like', "%{$search}%");
                })
                ->orWhere('nama', 'like', "%{$search}%")
                ->orWhere('inventaris', 'like', "%{$search}%");
            });
        }
        
        $pinjaman = $query->paginate(15);
        
        // Stats
        $stats = [
            'menunggu' => PinjamInventaris::pending()->count(),
            'disetujui' => PinjamInventaris::approved()->whereNull('returned_at')->count(),
            'dikembalikan' => PinjamInventaris::returned()->count()
        ];
        
        return view('admin.main.pinjam-alat.index', compact('title', 'header', 'pinjaman', 'stats'));
    }

    /**
     * Show form to create borrowing on behalf of a user
     */
    public function create()
    {
        $title = 'Input Peminjaman';
        $header = 'Input Peminjaman Atas Nama User';
        
        // Get students and teachers who can borrow
        $users = User::whereIn('role', ['siswa', 'guru', 'staff', 'teknisi', 'kepala_lab', 'admin_lab'])
            ->orderBy('nama', 'asc')
            ->get();
        
        // Get available inventory items
        $inventaris = Inventaris::where('status', 'Tersedia')
            ->where('jumlah', '>', 0)
            ->orderBy('nama_inventaris', 'asc')
            ->get();
        
        $laborList = Labor::orderBy('nama_labor', 'asc')->get();
        $allowTakeHome = LabSetting::allowTakeHome();
        $maxBorrowDays = LabSetting::maxBorrowDays();
        
        return view('admin.main.pinjam-alat.create', compact(
            'title', 
            'header', 
            'users',
            'inventaris', 
            'laborList',
            'allowTakeHome',
            'maxBorrowDays'
        ));
    }

    /**
     * Store borrowing on behalf of a user
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'peminjam_type' => 'sometimes|in:internal,external',
            'user_id' => 'required_if:peminjam_type,internal|nullable|exists:users,id',
            'nama_external' => 'required_if:peminjam_type,external|nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'no_hp' => 'nullable|string|max:20',
            'inventaris_id' => 'required|exists:inventaris,id',
            'jumlah' => 'required|integer|min:1',
            'tanggal_peminjaman' => 'required|date',
            'tanggal_kembali' => 'required|date|after_or_equal:tanggal_peminjaman',
            'tujuan' => 'required|string|max:500',
            'lokasi_penggunaan' => 'sometimes|in:dalam_lab,dibawa_pulang',
            'auto_approve' => 'sometimes|boolean'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput()
                ->with('status', 'error')
                ->with('title', 'Gagal')
                ->with('message', 'Validasi gagal, mohon periksa form kembali');
        }

        // Handle User/External
        $userId = null;
        $namaPeminjam = '';
        $email = $request->email;
        $no_hp = $request->no_hp;
        $kelas = '-';

        if ($request->peminjam_type == 'external') {
            $namaPeminjam = $request->nama_external;
            $kelas = 'Eksternal';
        } else {
            // Default to internal if not specified or explicitly internal
            $user = User::findOrFail($request->user_id);
            $userId = $user->id;
            $namaPeminjam = $user->nama;
            $email = $user->email;
            $kelas = $user->siswa ? $user->siswa->kelas : ($user->isGuru() ? 'Guru' : '-');
        }

        $inventaris = Inventaris::findOrFail($request->inventaris_id);

        // Check inventory availability
        if ($inventaris->jumlah < $request->jumlah) {
            return redirect()->back()
                ->withInput()
                ->with('status', 'error')
                ->with('title', 'Gagal')
                ->with('message', 'Jumlah yang diminta melebihi stok tersedia');
        }

        // Determine initial status
        $status = PinjamInventaris::STATUS_MENUNGGU;
        $approvedAt = null;
        if ($request->boolean('auto_approve')) {
            $status = PinjamInventaris::STATUS_DISETUJUI;
            $approvedAt = now();
        }

        // Create borrowing
        $pinjam = PinjamInventaris::create([
            'user_id' => $userId,
            'inventaris_id' => $inventaris->id,
            'created_by' => Auth::id(), // Admin who input
            'jumlah' => $request->jumlah,
            'tanggal_peminjaman' => $request->tanggal_peminjaman,
            'tanggal_kembali' => $request->tanggal_kembali,
            'tujuan' => $request->tujuan,
            'lokasi_penggunaan' => $request->lokasi_penggunaan ?? PinjamInventaris::LOKASI_DALAM_LAB,
            'status' => $status,
            'approved_at' => $approvedAt,
            'catatan_admin' => $request->catatan_admin,
            // Legacy fields
            'nama' => $namaPeminjam,
            'email' => $email,
            'no_hp' => $no_hp,
            'kelas' => $kelas,
            'inventaris' => $inventaris->nama_inventaris
        ]);

        // Log activity
        ActivityLog::log(
            Auth::id(),
            ActivityLog::ACTION_INPUT_FOR_OTHER,
            'PinjamInventaris',
            $pinjam->id,
            null,
            $pinjam->toArray(),
            'Admin menginputkan peminjaman atas nama: ' . $user->nama . ' untuk alat: ' . $inventaris->nama_inventaris
        );

        return redirect()->route('admin.pinjam-alat.index')
            ->with('status', 'success')
            ->with('title', 'Berhasil')
            ->with('message', 'Peminjaman berhasil diinputkan');
    }

    /**
     * Display the specified borrowing
     */
    public function show($id)
    {
        $title = 'Detail Peminjaman';
        $header = 'Detail Peminjaman Alat';
        
        $pinjam = PinjamInventaris::with(['user', 'inventarisItem', 'createdBy'])->findOrFail($id);
        
        // Get related activity logs
        $logs = ActivityLog::where('model_type', 'PinjamInventaris')
            ->where('model_id', $id)
            ->with('user')
            ->orderBy('created_at', 'desc')
            ->get();
        
        return view('admin.main.pinjam-alat.show', compact('title', 'header', 'pinjam', 'logs'));
    }

    /**
     * Approve a borrowing request
     */
    public function approve($id)
    {
        $pinjam = PinjamInventaris::findOrFail($id);
        
        if (!$pinjam->canBeApproved()) {
            return redirect()->back()
                ->with('status', 'error')
                ->with('title', 'Gagal')
                ->with('message', 'Peminjaman tidak dapat disetujui');
        }
        
        $oldStatus = $pinjam->status;
        $pinjam->approve();
        
        // Log activity
        ActivityLog::log(
            Auth::id(),
            ActivityLog::ACTION_APPROVE,
            'PinjamInventaris',
            $pinjam->id,
            ['status' => $oldStatus],
            ['status' => $pinjam->status, 'approved_at' => $pinjam->approved_at],
            'Admin menyetujui peminjaman'
        );
        
        return redirect()->back()
            ->with('status', 'success')
            ->with('title', 'Berhasil')
            ->with('message', 'Peminjaman berhasil disetujui');
    }

    /**
     * Reject a borrowing request
     */
    public function reject(Request $request, $id)
    {
        $pinjam = PinjamInventaris::findOrFail($id);
        
        if (!$pinjam->canBeRejected()) {
            return redirect()->back()
                ->with('status', 'error')
                ->with('title', 'Gagal')
                ->with('message', 'Peminjaman tidak dapat ditolak');
        }
        
        $oldStatus = $pinjam->status;
        $reason = $request->input('alasan', null);
        $pinjam->reject($reason);
        
        // Log activity
        ActivityLog::log(
            Auth::id(),
            ActivityLog::ACTION_REJECT,
            'PinjamInventaris',
            $pinjam->id,
            ['status' => $oldStatus],
            ['status' => $pinjam->status, 'catatan_admin' => $reason],
            'Admin menolak peminjaman' . ($reason ? ': ' . $reason : '')
        );
        
        return redirect()->back()
            ->with('status', 'success')
            ->with('title', 'Berhasil')
            ->with('message', 'Peminjaman berhasil ditolak');
    }

    /**
     * Mark borrowing as returned
     */
    public function markReturned($id)
    {
        $pinjam = PinjamInventaris::findOrFail($id);
        
        if (!$pinjam->canBeReturned()) {
            return redirect()->back()
                ->with('status', 'error')
                ->with('title', 'Gagal')
                ->with('message', 'Peminjaman tidak dapat ditandai dikembalikan');
        }
        
        $oldStatus = $pinjam->status;
        $pinjam->markAsReturned();
        
        // Log activity
        ActivityLog::log(
            Auth::id(),
            ActivityLog::ACTION_RETURN,
            'PinjamInventaris',
            $pinjam->id,
            ['status' => $oldStatus, 'returned_at' => null],
            ['status' => $pinjam->status, 'returned_at' => $pinjam->returned_at],
            'Alat dikembalikan'
        );
        
        return redirect()->back()
            ->with('status', 'success')
            ->with('title', 'Berhasil')
            ->with('message', 'Alat berhasil ditandai dikembalikan');
    }

    /**
     * Delete a borrowing record
     */
    public function destroy($id)
    {
        $pinjam = PinjamInventaris::findOrFail($id);
        
        // Log before delete
        ActivityLog::log(
            Auth::id(),
            ActivityLog::ACTION_DELETE,
            'PinjamInventaris',
            $pinjam->id,
            $pinjam->toArray(),
            null,
            'Admin menghapus data peminjaman'
        );
        
        $pinjam->delete();
        
        return redirect()->route('admin.pinjam-alat.index')
            ->with('status', 'success')
            ->with('title', 'Berhasil')
            ->with('message', 'Data peminjaman berhasil dihapus');
    }
}
