<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Laporan;
use App\Models\Inventaris;
use App\Models\Labor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;

class LaporanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $title = 'Laporan Kerusakan';
        $header = 'Daftar Laporan Kerusakan';
        
        // Get laporan by user_id or nama_pelapor (backward compatibility)
        $laporan = Laporan::where('user_id', Auth::id())
            ->orWhere('nama_pelapor', Auth::user()->nama)
            ->orderBy('tanggal_laporan', 'desc')
            ->get();
        
        return view('siswa.main.laporan.index', compact('title', 'header', 'laporan'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $title = 'Buat Laporan';
        $header = 'Buat Laporan Kerusakan';
        
        $laborList = Labor::orderBy('nama_labor', 'asc')->get();
        $inventaris = Inventaris::orderBy('nama_inventaris')->get();
        $tingkatOptions = Laporan::getTingkatOptions();
        
        return view('siswa.main.laporan.create', compact('title', 'header', 'laborList', 'inventaris', 'tingkatOptions'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'labor_id' => 'required|exists:labor,id',
            'inventaris_id' => 'nullable|exists:inventaris,id',
            'nama_alat' => 'required|string|max:255',
            'deskripsi_kerusakan' => 'required|string',
            'tingkat_kerusakan' => 'required|in:ringan,sedang,berat',
            'tanggal_laporan' => 'required|date',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput()
                ->with('status', 'error')
                ->with('title', 'Gagal')
                ->with('message', 'Validasi gagal, mohon periksa form kembali');
        }
        
        // Get inventaris info
        $alat = Inventaris::find($request->inventaris_id);
        
        // Handle foto upload
        $fotoPath = null;
        if ($request->hasFile('foto')) {
            $fotoPath = $request->file('foto')->store('laporan-kerusakan', 'public');
        }
        
        // Get student's class
        $siswa = Auth::user()->siswa;
        $kelas = $siswa ? ($siswa->kelas->nama_kelas ?? $siswa->kelas) : null;

        // Create laporan
        $laporan = Laporan::create([
            'user_id' => Auth::id(),
            'inventaris_id' => $request->inventaris_id,
            'labor_id' => $request->labor_id,
            'kelas' => $kelas,
            'nama_pelapor' => Auth::user()->nama,
            'nama_alat' => $request->nama_alat,
            'deskripsi_kerusakan' => $request->deskripsi_kerusakan,
            'tingkat_kerusakan' => $request->tingkat_kerusakan,
            'kondisi_sebelum' => $request->inventaris_id ? Inventaris::find($request->inventaris_id)->kondisi : null,
            'foto' => $fotoPath,
            'tanggal_laporan' => $request->tanggal_laporan,
            'status' => Laporan::STATUS_MENUNGGU,
            'admin_status' => Laporan::ADMIN_STATUS_PENDING, // Student reports need admin review first
        ]);
        
        // Update inventaris kondisi
        $laporan->updateInventarisCondition();
        
        // Send notifications to Admin Lab only (not to superiors yet)
        $laporan->sendNotifications();
        
        return redirect()->route('siswa.laporan.index')
            ->with('status', 'success')
            ->with('title', 'Berhasil')
            ->with('message', 'Laporan kerusakan berhasil dikirim ke Admin Lab untuk direview');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $title = 'Detail Laporan';
        $header = 'Detail Laporan Kerusakan';
        
        $laporan = Laporan::with(['inventaris', 'handler', 'labor'])->findOrFail($id);
        
        // Verify ownership
        if ($laporan->user_id != Auth::id() && $laporan->nama_pelapor != Auth::user()->nama) {
            return redirect()->route('siswa.laporan.index')
                ->with('status', 'error')
                ->with('title', 'Akses Ditolak')
                ->with('message', 'Anda tidak memiliki akses ke laporan tersebut');
        }
        
        return view('siswa.main.laporan.show', compact('title', 'header', 'laporan'));
    }
}