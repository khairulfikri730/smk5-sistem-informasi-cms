<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Inventaris;
use App\Models\PinjamInventaris;
use App\Models\PinjamLabor;
use App\Models\PinjamEksternal;
use App\Models\Laporan;
use App\Models\Labor;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Carbon\Carbon;

/**
 * Dashboard Controller untuk Kepala Laboratorium
 * Fokus: TEKNIS & ASET LAB
 * 
 * Tugas:
 * - Melihat seluruh data laboratorium
 * - Melihat inventaris alat dan bahan
 * - Melihat status kondisi alat
 * - Menerima notifikasi semua kerusakan alat
 * - Menentukan tindak lanjut alat (diperbaiki, dipelihara, diusulkan penghapusan)
 * - Menyetujui atau menolak peminjaman alat tertentu dan peminjaman pihak luar
 * - Memberi rekomendasi (perbaikan, pengadaan, penghapusan aset)
 */
class KepalaLabDashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            if (!Gate::allows('lab.approve-repair')) {
                abort(403, 'Akses ditolak. Anda tidak memiliki hak akses sebagai Kepala Laboratorium.');
            }
            return $next($request);
        });
    }

    /**
     * Dashboard utama Kepala Lab
     */
    public function index()
    {
        $title = 'Dashboard Kepala Laboratorium';
        $header = 'Pusat Kendali Teknis & Aset Lab';
        
        // Summary Statistics
        $stats = [
            'total_alat' => Inventaris::count(),
            'total_bahan' => \App\Models\Bahan::count(),
            'alat_baik' => Inventaris::where('kondisi', 'Baik')->count(),
            'alat_rusak' => Inventaris::whereIn('kondisi', ['Rusak Ringan', 'Rusak Sedang', 'Rusak Berat'])->count(),
            'alat_perlu_perbaikan' => Inventaris::whereIn('kondisi', ['Rusak Ringan', 'Rusak Sedang'])->count(),
            'alat_perlu_penghapusan' => Inventaris::where('kondisi', 'Rusak Berat')->count(),
            'peminjaman_pending' => PinjamInventaris::where('status', PinjamInventaris::STATUS_MENUNGGU)->count(),
            'peminjaman_eksternal_pending' => class_exists('App\Models\PinjamEksternal') 
                ? PinjamEksternal::where('status_kepala_lab', 'pending')->count() 
                : 0,
            'laporan_kerusakan_baru' => Laporan::where('status', 'Menunggu')->count(),
            'total_laboratorium' => Labor::count(),
        ];
        
        // Recent damage reports (all severity levels)
        $recentDamageReports = Laporan::with(['inventaris', 'user'])
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();
        
        // Equipment needing attention (repair/maintain/dispose)
        $equipmentNeedingAction = Inventaris::whereIn('kondisi', ['Rusak Ringan', 'Rusak Sedang', 'Rusak Berat'])
            ->orderByRaw("FIELD(kondisi, 'Rusak Berat', 'Rusak Sedang', 'Rusak Ringan')")
            ->take(15)
            ->get();
        
        // Pending external borrowing requests (awaiting Kepala Lab approval)
        $pendingExternalBorrowings = [];
        if (class_exists('App\Models\PinjamEksternal')) {
            $pendingExternalBorrowings = PinjamEksternal::where('status_kepala_lab', 'pending')
                ->orderBy('created_at', 'desc')
                ->take(10)
                ->get();
        }
        
        // Pending special equipment borrowings
        $pendingSpecialBorrowings = PinjamInventaris::with(['user', 'inventarisItem'])
            ->where('status', PinjamInventaris::STATUS_MENUNGGU)
            ->whereHas('inventarisItem', function($q) {
                $q->where('is_special', true);
            })
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();
        
        // Kondisi alat summary by condition
        // Kondisi alat summary by condition
        $kondisiSummary = Inventaris::selectRaw('kondisi, COUNT(*) as total')
            ->groupBy('kondisi')
            ->get()
            ->pluck('total', 'kondisi');
        
        return view('admin.main.dashboard.kepala-lab', compact(
            'title', 
            'header', 
            'stats',
            'recentDamageReports',
            'equipmentNeedingAction',
            'pendingExternalBorrowings',
            'pendingSpecialBorrowings',
            'kondisiSummary'
        ));
    }

    /**
     * Halaman untuk menentukan tindak lanjut alat
     */
    public function equipmentActions(Request $request)
    {
        $title = 'Tindak Lanjut Alat';
        $header = 'Tentukan Tindak Lanjut Kondisi Alat';
        
        $query = Inventaris::whereIn('kondisi', ['Rusak Ringan', 'Rusak Sedang', 'Rusak Berat']);
        
        if ($request->filled('kondisi')) {
            $query->where('kondisi', $request->kondisi);
        }
        
        if ($request->filled('lokasi')) {
            $query->where('lokasi', 'like', '%' . $request->lokasi . '%');
        }
        
        $equipment = $query->orderByRaw("FIELD(kondisi, 'Rusak Berat', 'Rusak Sedang', 'Rusak Ringan')")
            ->paginate(20);
        
        return view('admin.main.kepala-lab.equipment-actions', compact('title', 'header', 'equipment'));
    }

    /**
     * Update tindak lanjut alat
     */
    public function updateEquipmentAction(Request $request, $id)
    {
        $request->validate([
            'tindak_lanjut' => 'required|in:perbaikan,pemeliharaan,penghapusan',
            'catatan' => 'nullable|string|max:500',
        ]);
        
        $inventaris = Inventaris::findOrFail($id);
        $inventaris->tindak_lanjut = $request->tindak_lanjut;
        $inventaris->catatan_kepala_lab = $request->catatan;
        $inventaris->tindak_lanjut_at = now();
        $inventaris->tindak_lanjut_by = Auth::id();
        $inventaris->save();
        
        // Log activity
        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'determine_equipment_action',
            'description' => "Menentukan tindak lanjut alat '{$inventaris->nama_inventaris}': {$request->tindak_lanjut}",
            'model_type' => 'App\Models\Inventaris',
            'model_id' => $id,
        ]);
        
        return redirect()->back()
            ->with('status', 'success')
            ->with('title', 'Berhasil')
            ->with('message', "Tindak lanjut alat '{$inventaris->nama_inventaris}' berhasil ditentukan.");
    }

    /**
     * Halaman rekomendasi perbaikan
     */
    public function repairRecommendations()
    {
        $title = 'Rekomendasi Perbaikan';
        $header = 'Daftar Alat Perlu Perbaikan';
        
        $equipment = Inventaris::whereIn('kondisi', ['Rusak Ringan', 'Rusak Sedang'])
            ->where('tindak_lanjut', 'perbaikan')
            ->get();
        
        return view('admin.main.kepala-lab.repair-recommendations', compact('title', 'header', 'equipment'));
    }

    /**
     * Setujui perbaikan (mulai proses perbaikan)
     */
    public function approveRepair(Request $request, $id)
    {
        $inventaris = Inventaris::findOrFail($id);
        
        // Log activity
        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'approve_repair',
            'description' => "Menyetujui/Memulai perbaikan untuk alat: {$inventaris->nama_inventaris}",
            'model_type' => 'App\Models\Inventaris',
            'model_id' => $id,
        ]);

        return redirect()->back()
            ->with('status', 'success')
            ->with('title', 'Berhasil')
            ->with('message', 'Perbaikan alat telah disetujui.');
    }

    /**
     * Halaman rekomendasi pengadaan
     */
    public function procurementRecommendations()
    {
        $title = 'Rekomendasi Pengadaan';
        $header = 'Usulan Pengadaan Alat Baru';
        
        // Alat yang stoknya rendah atau banyak rusak
        $lowStockEquipment = Inventaris::where('jumlah', '<=', 2)
            ->get();
        
        $frequentlyDamaged = Laporan::selectRaw('inventaris_id, COUNT(*) as damage_count')
            ->groupBy('inventaris_id')
            ->having('damage_count', '>=', 3)
            ->with('inventaris')
            ->get();

        // Riwayat pengajuan pengadaan oleh user ini
        $myProcurements = \App\Models\Pengadaan::where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();
        
        // Labs where this user is the Head (Penanggung Jawab)
        $myLabs = \App\Models\Labor::where('penanggung_jawab', Auth::id())->get();
        // If they are super admin or have special access, maybe show all
        if (Auth::user()->isSuperAdmin() && $myLabs->isEmpty()) {
            $myLabs = \App\Models\Labor::all();
        }

        return view('admin.main.kepala-lab.procurement-recommendations', compact(
            'title', 
            'header', 
            'lowStockEquipment',
            'frequentlyDamaged',
            'myProcurements',
            'myLabs'
        ));
    }

    /**
     * Simpan pengajuan pengadaan baru
     */
    public function submitProcurementRecommendation(Request $request)
    {
        $request->validate([
            'nama_barang' => 'required|string|max:255',
            'labor_id' => 'required|exists:labor,id',
            'spesifikasi' => 'required|string',
            'jumlah' => 'required|integer|min:1',
            'estimasi_harga_satuan' => 'required|numeric|min:0',
            'alasan_pengadaan' => 'required|string',
        ]);

        $pengadaan = new \App\Models\Pengadaan();
        $pengadaan->nama_barang = $request->nama_barang;
        $pengadaan->labor_id = $request->labor_id;
        $pengadaan->spesifikasi = $request->spesifikasi;
        $pengadaan->jumlah = $request->jumlah;
        $pengadaan->estimasi_harga_satuan = $request->estimasi_harga_satuan;
        $pengadaan->estimasi_total_harga = $request->estimasi_harga_satuan * $request->jumlah;
        $pengadaan->alasan_pengadaan = $request->alasan_pengadaan;
        $pengadaan->user_id = Auth::id();
        $pengadaan->status = \App\Models\Pengadaan::STATUS_PENDING;
        $pengadaan->save();

        // Log activity
        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'submit_procurement',
            'description' => "Mengajukan pengadaan baru: {$request->nama_barang} ({$request->jumlah} unit)",
            'model_type' => 'App\Models\Pengadaan',
            'model_id' => $pengadaan->id,
        ]);

        return redirect()->back()
            ->with('status', 'success')
            ->with('title', 'Berhasil')
            ->with('message', 'Pengajuan pengadaan berhasil dikirim ke Kepala Sekolah.');
    }

    /**
     * Halaman rekomendasi penghapusan aset
     */
    public function disposalRecommendations()
    {
        $title = 'Rekomendasi Penghapusan';
        $header = 'Usulan Penghapusan Aset';
        
        $equipment = Inventaris::where(function($q) {
                $q->where('kondisi', 'Rusak Berat')
                  ->orWhere('tindak_lanjut', 'penghapusan');
            })
            ->get();
        
        return view('admin.main.kepala-lab.disposal-recommendations', compact('title', 'header', 'equipment'));
    }

    /**
     * Submit rekomendasi penghapusan ke Kepala Sekolah
     */
    public function submitDisposalRecommendation(Request $request)
    {
        $request->validate([
            'inventaris_ids' => 'required|array',
            'inventaris_ids.*' => 'exists:inventaris,id',
            'alasan' => 'required|string',
        ]);
        
        foreach ($request->inventaris_ids as $id) {
            $inventaris = Inventaris::findOrFail($id);
            $inventaris->disposal_recommended_at = now();
            $inventaris->disposal_recommended_by = Auth::id();
            $inventaris->disposal_reason = $request->alasan;
            $inventaris->disposal_status = 'pending_approval';
            $inventaris->save();
        }
        
        // Log activity
        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'recommend_disposal',
            'description' => "Mengusulkan penghapusan " . count($request->inventaris_ids) . " aset",
        ]);
        
        // TODO: Send notification to Kepala Sekolah
        
        return redirect()->back()
            ->with('status', 'success')
            ->with('title', 'Berhasil')
            ->with('message', 'Rekomendasi penghapusan berhasil dikirim ke Kepala Sekolah.');
    }
}
