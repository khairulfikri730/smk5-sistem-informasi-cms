<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PinjamLabor;
use App\Models\Labor;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;

class PinjamLaborAdminController extends Controller
{
    public function index(Request $request)
    {
        $title = 'Kelola Peminjaman Ruangan';
        $header = 'Daftar Peminjaman Ruangan';
        
        $query = PinjamLabor::with(['user', 'labor'])
            ->orderBy('created_at', 'desc');
            
        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        $pinjaman = $query->paginate(15);
        
        $stats = [
            'menunggu' => PinjamLabor::where('status', PinjamLabor::STATUS_MENUNGGU)->count(),
            'disetujui' => PinjamLabor::where('status', PinjamLabor::STATUS_DISETUJUI)->count(),
            'selesai' => PinjamLabor::where('status', PinjamLabor::STATUS_SELESAI)->count(),
            'ditolak' => PinjamLabor::where('status', PinjamLabor::STATUS_DITOLAK)->count(),
        ];

        return view('admin.main.pinjam-labor.index', compact('title', 'header', 'pinjaman', 'stats'));
    }

    public function create()
    {
        $title = 'Input Peminjaman Ruangan';
        $header = 'Input Peminjaman Ruangan';
        
        // Teachers and admins
        $users = User::whereIn('role', ['guru', 'teknisi', 'kepala_lab', 'admin_lab'])->orderBy('nama', 'asc')->get();
        
        // Lab Rooms
        $labors = Labor::orderBy('nama_labor', 'asc')->get();
        
        return view('admin.main.pinjam-labor.create', compact('title', 'header', 'users', 'labors'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'peminjam_type' => 'required|in:internal,external',
            'user_id' => 'required_if:peminjam_type,internal|nullable|exists:users,id',
            'nama_external' => 'required_if:peminjam_type,external|nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'no_hp' => 'nullable|string|max:20',
            'labor_id' => 'required|exists:labor,id',
            'tanggal' => 'required|date',
            'waktu_mulai' => 'required', // Format HH:mm
            'waktu_selesai' => 'required', // Format HH:mm
            'keperluan' => 'required|string|max:255',
            'status' => 'required|in:Menunggu,Disetujui',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput()
                ->with('status', 'error')
                ->with('title', 'Gagal')
                ->with('message', 'Validasi gagal, mohon periksa form kembali');
        }

        $waktu = $request->waktu_mulai . ' - ' . $request->waktu_selesai;

        // Determine name and contact
        $nama = null;
        $email = $request->email;
        $no_hp = $request->no_hp;

        if ($request->peminjam_type == 'internal') {
            $user = User::findOrFail($request->user_id);
            $nama = $user->nama;
            $email = $user->email;
            // Note: If User model has no_hp, can add here. But mainly identifying by email.
        } else {
            $nama = $request->nama_external;
        }

        PinjamLabor::create([
            'user_id' => $request->peminjam_type == 'internal' ? $request->user_id : null,
            'nama' => $nama,
            'email' => $email,
            'no_hp' => $no_hp,
            'labor_id' => $request->labor_id,
            'tanggal' => $request->tanggal,
            'waktu' => $waktu,
            'keperluan' => $request->keperluan,
            'status' => $request->status,
            'catatan_admin' => $request->catatan_admin,
        ]);

        return redirect()->route('admin.pinjam-labor.index')
            ->with('status', 'success')
            ->with('title', 'Berhasil')
            ->with('message', 'Peminjaman ruangan berhasil ditambahkan');
    }

    public function show($id)
    {
        $title = 'Detail Peminjaman Ruangan';
        $header = 'Detail Peminjaman Ruangan';
        
        $pinjam = PinjamLabor::with(['user', 'labor'])->findOrFail($id);
        
        return view('admin.main.pinjam-labor.show', compact('title', 'header', 'pinjam'));
    }

    public function updateStatus(Request $request, $id)
    {
        $pinjam = PinjamLabor::findOrFail($id);
        
        $request->validate([
            'status' => 'required|in:Disetujui,Ditolak,Selesai',
            'catatan_admin' => 'nullable|string'
        ]);

        $pinjam->status = $request->status;
        if ($request->filled('catatan_admin')) {
            $pinjam->catatan_admin = $request->catatan_admin;
        }
        $pinjam->save();

        return redirect()->back()
            ->with('status', 'success')
            ->with('title', 'Berhasil')
            ->with('message', 'Status peminjaman berhasil diperbarui');
    }

    public function destroy($id)
    {
        $pinjam = PinjamLabor::findOrFail($id);
        $pinjam->delete();

        return redirect()->route('admin.pinjam-labor.index')
            ->with('status', 'success')
            ->with('title', 'Berhasil')
            ->with('message', 'Data peminjaman berhasil dihapus');
    }
}
