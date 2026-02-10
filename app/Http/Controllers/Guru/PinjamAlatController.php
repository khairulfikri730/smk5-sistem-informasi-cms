<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Inventaris;
use App\Models\PinjamInventaris;
use App\Models\ActivityLog;
use App\Models\LabSetting;
use App\Models\Labor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class PinjamAlatController extends Controller
{
    /**
     * Display a listing of borrowings for the current teacher
     */
    public function index()
    {
        $title = 'Peminjaman Alat';
        $header = 'Riwayat Peminjaman Alat';
        
        $pinjaman = PinjamInventaris::with(['inventarisItem', 'createdBy'])
            ->where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->paginate(10);
        
        return view('guru.main.pinjam-alat.index', compact('title', 'header', 'pinjaman'));
    }

    /**
     * Show the form for creating a new borrowing request
     */
    public function create()
    {
        $title = 'Peminjaman Alat';
        $header = 'Ajukan Peminjaman Alat';
        
        // Get available inventory items
        $inventaris = Inventaris::where('status', 'Tersedia')
            ->where('jumlah', '>', 0)
            ->orderBy('nama_inventaris', 'asc')
            ->get();
        
        // Get lab list for filtering
        $laborList = Labor::orderBy('nama_labor', 'asc')->get();
        
        // Check if take home is allowed
        $allowTakeHome = LabSetting::allowTakeHome();
        
        // Max borrow days setting
        $maxBorrowDays = LabSetting::maxBorrowDays();
        
        return view('guru.main.pinjam-alat.create', compact(
            'title', 
            'header', 
            'inventaris', 
            'laborList',
            'allowTakeHome',
            'maxBorrowDays'
        ));
    }

    /**
     * Store a newly created borrowing request
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'inventaris_id' => 'required|exists:inventaris,id',
            'jumlah' => 'required|integer|min:1|max:' . LabSetting::maxItemsPerBorrow(),
            'tanggal_peminjaman' => 'required|date|after_or_equal:today',
            'tanggal_kembali' => 'required|date|after_or_equal:tanggal_peminjaman',
            'tujuan' => 'required|string|max:500',
            'kelas_praktikum' => 'nullable|string|max:100',
            'lokasi_penggunaan' => 'sometimes|in:dalam_lab,dibawa_pulang'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput()
                ->with('status', 'error')
                ->with('title', 'Gagal')
                ->with('message', 'Validasi gagal, mohon periksa form kembali');
        }

        // Check inventory availability
        $inventaris = Inventaris::findOrFail($request->inventaris_id);
        if ($inventaris->jumlah < $request->jumlah) {
            return redirect()->back()
                ->withInput()
                ->with('status', 'error')
                ->with('title', 'Gagal')
                ->with('message', 'Jumlah yang diminta melebihi stok tersedia');
        }

        // Validate borrow duration
        $borrowDays = \Carbon\Carbon::parse($request->tanggal_peminjaman)
            ->diffInDays(\Carbon\Carbon::parse($request->tanggal_kembali));
        if ($borrowDays > LabSetting::maxBorrowDays()) {
            return redirect()->back()
                ->withInput()
                ->with('status', 'error')
                ->with('title', 'Gagal')
                ->with('message', 'Maksimal peminjaman adalah ' . LabSetting::maxBorrowDays() . ' hari');
        }

        // Build tujuan with kelas info if provided
        $tujuanFull = $request->tujuan;
        if ($request->filled('kelas_praktikum')) {
            $tujuanFull .= ' (Kelas: ' . $request->kelas_praktikum . ')';
        }

        // Create borrowing request
        $pinjam = PinjamInventaris::create([
            'user_id' => Auth::id(),
            'inventaris_id' => $request->inventaris_id,
            'created_by' => null, // Self input
            'jumlah' => $request->jumlah,
            'tanggal_peminjaman' => $request->tanggal_peminjaman,
            'tanggal_kembali' => $request->tanggal_kembali,
            'tujuan' => $tujuanFull,
            'lokasi_penggunaan' => LabSetting::allowTakeHome() && $request->lokasi_penggunaan 
                ? $request->lokasi_penggunaan 
                : PinjamInventaris::LOKASI_DALAM_LAB,
            'status' => PinjamInventaris::STATUS_MENUNGGU,
            // Legacy fields for backward compatibility
            'nama' => Auth::user()->nama,
            'kelas' => $request->kelas_praktikum ?? '-',
            'inventaris' => $inventaris->nama_inventaris
        ]);

        // Log activity
        ActivityLog::log(
            Auth::id(),
            ActivityLog::ACTION_CREATE,
            'PinjamInventaris',
            $pinjam->id,
            null,
            $pinjam->toArray(),
            'Guru mengajukan peminjaman alat: ' . $inventaris->nama_inventaris
        );

        return redirect()->route('guru.pinjam-alat.index')
            ->with('status', 'success')
            ->with('title', 'Berhasil')
            ->with('message', 'Pengajuan peminjaman berhasil dikirim. Mohon tunggu persetujuan admin.');
    }

    /**
     * Display the specified borrowing
     */
    public function show($id)
    {
        $title = 'Detail Peminjaman';
        $header = 'Detail Peminjaman Alat';
        
        $pinjam = PinjamInventaris::with(['inventarisItem', 'createdBy'])
            ->where('user_id', Auth::id())
            ->findOrFail($id);
        
        return view('guru.main.pinjam-alat.show', compact('title', 'header', 'pinjam'));
    }
}
