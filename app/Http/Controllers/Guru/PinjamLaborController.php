<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\PinjamLabor;
use App\Models\Labor;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;

class PinjamLaborController extends Controller
{
    /**
     * Display a listing of room borrowings for the current teacher
     */
    public function index()
    {
        $title = 'Peminjaman Ruangan';
        $header = 'Riwayat Peminjaman Ruangan Laboratorium';
        
        $pinjaman = PinjamLabor::with(['labor'])
            ->where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->paginate(10);
        
        return view('guru.main.pinjam-labor.index', compact('title', 'header', 'pinjaman'));
    }

    /**
     * Show the form for creating a new room borrowing request
     */
    public function create()
    {
        $title = 'Peminjaman Ruangan';
        $header = 'Ajukan Peminjaman Ruangan Laboratorium';
        
        // Get available lab rooms
        $laborList = Labor::orderBy('nama_labor', 'asc')->get();
        
        return view('guru.main.pinjam-labor.create', compact('title', 'header', 'laborList'));
    }

    /**
     * Store a newly created room borrowing request
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'labor_id' => 'required|exists:labor,id',
            'tanggal' => 'required|date|after_or_equal:today',
            'waktu_mulai' => 'required',
            'waktu_selesai' => 'required',
            'keperluan' => 'required|string|max:500',
            'kelas_praktikum' => 'nullable|string|max:100',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput()
                ->with('status', 'error')
                ->with('title', 'Gagal')
                ->with('message', 'Validasi gagal, mohon periksa form kembali');
        }

        // Format waktu
        $waktu = $request->waktu_mulai . ' - ' . $request->waktu_selesai;

        // Build keperluan with kelas info if provided
        $keperluanFull = $request->keperluan;
        if ($request->filled('kelas_praktikum')) {
            $keperluanFull .= ' (Kelas: ' . $request->kelas_praktikum . ')';
        }

        // Create room borrowing request
        $pinjam = PinjamLabor::create([
            'user_id' => Auth::id(),
            'nama' => Auth::user()->nama,
            'labor_id' => $request->labor_id,
            'tanggal' => $request->tanggal,
            'waktu' => $waktu,
            'keperluan' => $keperluanFull,
            'status' => PinjamLabor::STATUS_MENUNGGU,
        ]);

        // Send notification to admins and technicians
        $admins = \App\Models\User::whereIn('role', ['super_admin', 'admin_lab', 'teknisi'])->get();
        \Illuminate\Support\Facades\Notification::send($admins, new \App\Notifications\LabRoomBorrowingNotification($pinjam));

        // Log activity
        $labor = Labor::find($request->labor_id);
        ActivityLog::log(
            Auth::id(),
            ActivityLog::ACTION_CREATE,
            'PinjamLabor',
            $pinjam->id,
            null,
            $pinjam->toArray(),
            'Guru mengajukan peminjaman ruangan: ' . ($labor ? $labor->nama_labor : 'Unknown')
        );

        return redirect()->route('guru.pinjam-labor.index')
            ->with('status', 'success')
            ->with('title', 'Berhasil')
            ->with('message', 'Pengajuan peminjaman ruangan berhasil dikirim. Mohon tunggu persetujuan admin.');
    }

    /**
     * Display the specified room borrowing
     */
    public function show($id)
    {
        $title = 'Detail Peminjaman';
        $header = 'Detail Peminjaman Ruangan';
        
        $pinjam = PinjamLabor::with(['labor'])
            ->where('user_id', Auth::id())
            ->findOrFail($id);
        
        return view('guru.main.pinjam-labor.show', compact('title', 'header', 'pinjam'));
    }
}
