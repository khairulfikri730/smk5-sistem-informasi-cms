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
use App\Models\Pengadaan; // Add Pengadaan model
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Carbon\Carbon;

/**
 * Dashboard Controller untuk Kepala Sekolah
 * Fokus: STRATEGIS & KEBIJAKAN
 * 
 * Tugas:
 * - Pengambil keputusan tertinggi
 * - Penentu kebijakan sarana dan prasarana
 * - Penanggung jawab aset sekolah
 * 
 * Hak Akses:
 * - Melihat laporan global laboratorium
 * - Melihat ringkasan kondisi alat, tingkat kerusakan, frekuensi penggunaan lab
 * - Menerima notifikasi kerusakan sedang & berat
 * - Menyetujui penghapusan aset, pengadaan alat baru, peminjaman pihak luar
 * - Menggunakan laporan sistem sebagai dasar kebijakan sekolah, perencanaan anggaran, audit sarana prasarana
 * 
 * TIDAK DILAKUKAN:
 * - Tidak mengurus operasional lab
 * - Tidak mengatur jadwal
 * - Tidak menginput data teknis
 */
class KepalaSekolahDashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            if (!Gate::allows('lab.approve-disposal')) {
                abort(403, 'Akses ditolak. Anda tidak memiliki hak akses sebagai Kepala Sekolah.');
            }
            return $next($request);
        });
    }

    /**
     * Dashboard utama Kepala Sekolah
     */
    public function index()
    {
        $title = 'Dashboard Kepala Sekolah';
        $header = 'Pusat Kendali Strategis Laboratorium';
        
        // Global Summary Statistics
        $stats = [
            // Asset Summary
            'total_aset' => Inventaris::count(),
            'total_alat' => Inventaris::count(), // Asumsi semua di tabel inventaris adalah alat
            'total_bahan' => \App\Models\Bahan::count(), // Menggunakan model Bahan
            
            // Condition Summary
            'alat_baik' => Inventaris::where('kondisi', 'Baik')->count(),
            'alat_cukup_baik' => Inventaris::where('kondisi', 'Cukup Baik')->count(),
            'alat_rusak_ringan' => Inventaris::where('kondisi', 'Rusak Ringan')->count(),
            'alat_rusak_sedang' => Inventaris::where('kondisi', 'Rusak Sedang')->count(),
            'alat_rusak_berat' => Inventaris::where('kondisi', 'Rusak Berat')->count(),
            
            // Lab Summary
            'total_laboratorium' => $this->getLabStats()['total'],
            'lab_tersedia' => $this->getLabStats()['active'],
            
            // Pending Approvals
            'pending_penghapusan' => Inventaris::where('disposal_status', 'pending_approval')->count(),
            'pending_pengadaan' => class_exists('App\Models\Pengadaan') 
                ? Pengadaan::where('status', 'pending')->count() 
                : 0, 
            'pending_peminjaman_eksternal' => class_exists('App\Models\PinjamEksternal')
                ? PinjamEksternal::where('status', 'menunggu_kepala_sekolah')
                    ->count()
                : 0,
            
            // Damage Statistics
            'kerusakan_baru' => Laporan::where('status', 'Menunggu')->count(),
            'kerusakan_sedang_berat' => Laporan::whereIn('tingkat_kerusakan', ['sedang', 'berat'])
                ->where('status', '!=', 'Selesai')
                ->count(),
        ];
        
        // Calculate asset health percentage
        $totalAlat = $stats['total_alat'];
        $alatBaik = $stats['alat_baik'] + $stats['alat_cukup_baik'];
        $stats['asset_health_percentage'] = $totalAlat > 0 
            ? round(($alatBaik / $totalAlat) * 100, 1) 
            : 0;
        
        // Calculate damage rate
        $totalDamaged = $stats['alat_rusak_ringan'] + $stats['alat_rusak_sedang'] + $stats['alat_rusak_berat'];
        $stats['damage_rate_percentage'] = $totalAlat > 0 
            ? round(($totalDamaged / $totalAlat) * 100, 1) 
            : 0;
        
        // Pending disposal recommendations from Kepala Lab
        $pendingDisposals = Inventaris::where('disposal_status', 'pending_approval')
            ->with('disposalRecommendedBy')
            ->orderBy('disposal_recommended_at', 'desc')
            ->get();
        
        // Pending external borrowing (step 2 - after Kepala Lab approval)
        $pendingExternalBorrowings = [];
        if (class_exists('App\Models\PinjamEksternal')) {
            $pendingExternalBorrowings = PinjamEksternal::where('status', 'menunggu_kepala_sekolah')
                ->orderBy('created_at', 'desc')
                ->get();
        }

        // Pending procurement requests
        $pendingProcurements = [];
        if (class_exists('App\Models\Pengadaan')) {
            $pendingProcurements = Pengadaan::where('status', 'pending')
                ->with('user')
                ->orderBy('created_at', 'desc')
                ->take(5)
                ->get();
        }
        
        // Critical damage notifications (moderate & severe)
        $criticalDamages = Laporan::with(['inventaris', 'user'])
            ->whereIn('tingkat_kerusakan', ['sedang', 'berat'])
            ->where('status', '!=', 'Selesai')
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();
        
        // Lab usage frequency (for strategic planning)
        $labUsageFrequency = $this->getLabUsageFrequency();
        
        // Monthly damage trend
        $damagesTrend = $this->getDamagesTrend();
        
        // Asset value summary (if available)
        $assetValueSummary = $this->getAssetValueSummary();
        
        return view('admin.main.dashboard.kepala-sekolah', compact(
            'title', 
            'header', 
            'stats',
            'pendingDisposals',
            'pendingExternalBorrowings',
            'pendingProcurements',
            'criticalDamages',
            'labUsageFrequency',
            'damagesTrend',
            'assetValueSummary'
        ));
    }

    /**
     * Global report page
     */
    public function globalReport(Request $request)
    {
        $title = 'Laporan Global Laboratorium';
        $header = 'Ringkasan Strategis Sarana Prasarana';
        
        $period = $request->get('period', 'semester');
        
        switch ($period) {
            case 'month':
                $startDate = now()->startOfMonth();
                break;
            case 'semester':
                $startDate = now()->subMonths(6)->startOfMonth();
                break;
            case 'year':
                $startDate = now()->startOfYear();
                break;
            default:
                $startDate = now()->subMonths(6)->startOfMonth();
        }
        
        // Comprehensive report data
        $report = [
            'asset_summary' => $this->getAssetSummaryReport(),
            'damage_summary' => $this->getDamageSummaryReport($startDate),
            'usage_summary' => $this->getUsageSummaryReport($startDate),
            'borrowing_summary' => $this->getBorrowingSummaryReport($startDate),
            'budget_indicators' => $this->getBudgetIndicators(),
        ];
        
        return view('admin.main.kepala-sekolah.global-report', compact(
            'title', 
            'header', 
            'report',
            'period'
        ));
    }

    /**
     * Pending disposal approvals page
     */
    public function disposalApprovals()
    {
        $title = 'Persetujuan Penghapusan Aset';
        $header = 'Usulan Penghapusan dari Kepala Lab';
        
        $pendingDisposals = Inventaris::where('disposal_status', 'pending_approval')
            ->with('disposalRecommendedBy')
            ->orderBy('disposal_recommended_at', 'desc')
            ->paginate(20);
        
        // History of approved/rejected disposals
        $disposalHistory = Inventaris::whereIn('disposal_status', ['approved', 'rejected'])
            ->with(['disposalRecommendedBy', 'disposalApprovedBy'])
            ->orderBy('disposal_approved_at', 'desc')
            ->take(20)
            ->get();
        
        return view('admin.main.kepala-sekolah.disposal-approvals', compact(
            'title', 
            'header', 
            'pendingDisposals',
            'disposalHistory'
        ));
    }

    /**
     * Approve disposal
     */
    public function approveDisposal(Request $request, $id)
    {
        $request->validate([
            'catatan' => 'nullable|string|max:500',
        ]);
        
        $inventaris = Inventaris::findOrFail($id);
        $inventaris->disposal_status = 'approved';
        $inventaris->disposal_approved_at = now();
        $inventaris->disposal_approved_by = Auth::id();
        $inventaris->disposal_approval_notes = $request->catatan;
        $inventaris->status = 'Dihapus';
        $inventaris->save();
        
        // Log activity
        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'approve_disposal',
            'description' => "Menyetujui penghapusan aset: {$inventaris->nama_inventaris}",
            'model_type' => 'App\Models\Inventaris',
            'model_id' => $id,
        ]);
        
        return redirect()->back()
            ->with('status', 'success')
            ->with('title', 'Berhasil')
            ->with('message', "Penghapusan aset '{$inventaris->nama_inventaris}' telah disetujui.");
    }

    /**
     * Reject disposal
     */
    public function rejectDisposal(Request $request, $id)
    {
        $request->validate([
            'alasan_penolakan' => 'required|string|max:500',
        ]);
        
        $inventaris = Inventaris::findOrFail($id);
        $inventaris->disposal_status = 'rejected';
        $inventaris->disposal_approved_at = now();
        $inventaris->disposal_approved_by = Auth::id();
        $inventaris->disposal_approval_notes = $request->alasan_penolakan;
        $inventaris->save();
        
        // Log activity
        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'reject_disposal',
            'description' => "Menolak penghapusan aset: {$inventaris->nama_inventaris}",
            'model_type' => 'App\Models\Inventaris',
            'model_id' => $id,
        ]);
        
        return redirect()->back()
            ->with('status', 'success')
            ->with('title', 'Berhasil')
            ->with('message', "Penghapusan aset '{$inventaris->nama_inventaris}' telah ditolak.");
    }

    /**
     * External borrowing approvals (step 2)
     */
    public function externalBorrowingApprovals()
    {
        $title = 'Persetujuan Peminjaman Eksternal';
        $header = 'Peminjaman oleh Pihak Luar';
        
        $pendingBorrowings = [];
        $borrowingHistory = [];
        
        if (class_exists('App\Models\PinjamEksternal')) {
            $pendingBorrowings = PinjamEksternal::where('status', 'menunggu_kepala_sekolah')
                ->orderBy('created_at', 'desc')
                ->paginate(20);
            
            $borrowingHistory = PinjamEksternal::whereIn('status', ['disetujui', 'ditolak', 'dipinjam', 'dikembalikan'])
                ->orderBy('updated_at', 'desc')
                ->take(20)
                ->get();
        }
        
        return view('admin.main.kepala-sekolah.external-borrowing-approvals', compact(
            'title', 
            'header', 
            'pendingBorrowings', 
            'borrowingHistory'
        ));
    }

    /**
     * Approve external borrowing
     */
    public function approveExternalBorrowing(Request $request, $id)
    {
        $borrowing = PinjamEksternal::findOrFail($id);
        
        if ($borrowing->approveByKepalaSekolah(Auth::user())) {
            // Log activity
            ActivityLog::create([
                'user_id' => Auth::id(),
                'action' => 'approve_external_borrowing',
                'description' => "Menyetujui peminjaman eksternal untuk: {$borrowing->nama_peminjam}",
                'model_type' => 'App\Models\PinjamEksternal',
                'model_id' => $id,
            ]);
            
            return redirect()->back()
                ->with('status', 'success')
                ->with('title', 'Berhasil')
                ->with('message', 'Peminjaman eksternal telah disetujui.');
        }
        
        return redirect()->back()
            ->with('status', 'danger')
            ->with('title', 'Gagal')
            ->with('message', 'Tidak dapat menyetujui peminjaman ini.');
    }

    /**
     * Reject external borrowing
     */
    public function rejectExternalBorrowing(Request $request, $id)
    {
        $request->validate([
            'alasan_penolakan' => 'required|string|max:500',
        ]);
        
        $borrowing = PinjamEksternal::findOrFail($id);
        
        if ($borrowing->reject(Auth::user(), $request->alasan_penolakan)) {
            // Log activity
            ActivityLog::create([
                'user_id' => Auth::id(),
                'action' => 'reject_external_borrowing',
                'description' => "Menolak peminjaman eksternal untuk: {$borrowing->nama_peminjam}",
                'model_type' => 'App\Models\PinjamEksternal',
                'model_id' => $id,
            ]);
            
            return redirect()->back()
                ->with('status', 'success')
                ->with('title', 'Berhasil')
                ->with('message', 'Peminjaman eksternal telah ditolak.');
        }
        
        return redirect()->back()
            ->with('status', 'danger')
            ->with('title', 'Gagal')
            ->with('message', 'Tidak dapat menolak peminjaman ini.');
    }

    /**
     * Procurement approvals page
     */
    public function procurementApprovals()
    {
        $title = 'Persetujuan Pengadaan Alat';
        $header = 'Usulan Pengadaan Baru';
        
        $pendingProcurements = [];
        $procurementHistory = [];
        
        if (class_exists('App\Models\Pengadaan')) {
            $pendingProcurements = Pengadaan::where('status', 'pending')
                ->with('user')
                ->orderBy('created_at', 'desc')
                ->paginate(20);
            
            $procurementHistory = Pengadaan::whereIn('status', ['approved', 'rejected', 'completed'])
                ->with(['user', 'approver'])
                ->orderBy('updated_at', 'desc')
                ->take(20)
                ->get();
        }
        
        return view('admin.main.kepala-sekolah.procurement-approvals', compact(
            'title', 
            'header', 
            'pendingProcurements', 
            'procurementHistory'
        ));
    }

    /**
     * Approve procurement
     */
    public function approveProcurement(Request $request, $id)
    {
        $request->validate([
            'catatan' => 'nullable|string|max:500',
        ]);

        $pengadaan = Pengadaan::findOrFail($id);
        
        // Logical check: only pending can be approved
        if ($pengadaan->status !== 'pending') {
            return redirect()->back()
                ->with('status', 'warning')
                ->with('title', 'Peringatan')
                ->with('message', 'Pengadaan ini sudah diproses sebelumnya.');
        }

        $pengadaan->status = 'approved';
        $pengadaan->approved_at = now();
        $pengadaan->approved_by = Auth::id();
        $pengadaan->approval_notes = $request->catatan;
        $pengadaan->save();
        
        // Log activity
        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'approve_procurement',
            'description' => "Menyetujui pengadaan: {$pengadaan->nama_barang} ({$pengadaan->jumlah} unit)",
            'model_type' => 'App\Models\Pengadaan',
            'model_id' => $id,
        ]);
        
        return redirect()->back()
            ->with('status', 'success')
            ->with('title', 'Berhasil')
            ->with('message', 'Pengadaan alat telah disetujui.');
    }

    /**
     * Reject procurement
     */
    public function rejectProcurement(Request $request, $id)
    {
        $request->validate([
            'alasan_penolakan' => 'required|string|max:500',
        ]);
        
        $pengadaan = Pengadaan::findOrFail($id);

        if ($pengadaan->status !== 'pending') {
            return redirect()->back()
                ->with('status', 'warning')
                ->with('title', 'Peringatan')
                ->with('message', 'Pengadaan ini sudah diproses sebelumnya.');
        }
        
        $pengadaan->status = 'rejected';
        $pengadaan->approved_at = now();
        $pengadaan->approved_by = Auth::id();
        $pengadaan->approval_notes = $request->alasan_penolakan;
        $pengadaan->save();
        
        // Log activity
        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'reject_procurement',
            'description' => "Menolak pengadaan: {$pengadaan->nama_barang}",
            'model_type' => 'App\Models\Pengadaan',
            'model_id' => $id,
        ]);
        
        return redirect()->back()
            ->with('status', 'success')
            ->with('title', 'Berhasil')
            ->with('message', 'Pengadaan alat telah ditolak.');
    }

    /**
     * Budget report page
     */
    public function budgetReport(Request $request)
    {
        $title = 'Laporan Anggaran Laboratorium';
        $header = 'Data untuk Perencanaan Anggaran';
        
        $year = $request->get('year', now()->year);
        
        // Asset value by category (Placeholder as price is not available)
        $assetValueByCategory = [];
        
        // Damage costs (estimated)
        $damageCosts = Laporan::whereYear('created_at', $year)
            ->with('inventaris')
            ->get()
            ->groupBy('tingkat_kerusakan')
            ->map(function($items) {
                return $items->count();
            });
        
        // Disposal summary (assets removed)
        $disposedAssets = Inventaris::where('disposal_status', 'approved')
            ->whereYear('disposal_approved_at', $year)
            ->get();
        
        return view('admin.main.kepala-sekolah.budget-report', compact(
            'title', 
            'header', 
            'assetValueByCategory',
            'damageCosts',
            'disposedAssets',
            'year'
        ));
    }

    // ========================================
    // HELPER METHODS
    // ========================================

    private function getLabStats()
    {
        $total = Labor::count();
        // Labor table does not have 'status' column, assume all are active
        return [
            'total' => $total,
            'active' => $total,
            'maintenance' => 0,
        ];
    }

    private function getLabUsageFrequency()
    {
        // Calculate usage freq based on PinjamLabor (Manual join to avoid modifying Model)
        $stats = PinjamLabor::where('tanggal', '>=', now()->subMonths(3))
            ->whereIn('status', ['Disetujui', 'Selesai'])
            ->selectRaw('labor_id, COUNT(*) as count')
            ->groupBy('labor_id')
            ->pluck('count', 'labor_id');
            
        $labs = Labor::all();
        $labs->each(function($lab) use ($stats) {
            $lab->jadwal_count = $stats[$lab->id] ?? 0;
        });
        
        return $labs->sortByDesc('jadwal_count')->values();
    }

    private function getDamagesTrend()
    {
        return Laporan::selectRaw('YEAR(created_at) as year, MONTH(created_at) as month, COUNT(*) as count')
            ->where('created_at', '>=', now()->subMonths(6))
            ->groupBy('year', 'month')
            ->orderBy('year')
            ->orderBy('month')
            ->get();
    }

    private function getAssetValueSummary()
    {
        return [
            'total_value' => 0,
            'alat_value' => 0,
            'bahan_value' => 0,
        ];
    }

    private function getAssetSummaryReport()
    {
        return [
            'by_type' => Inventaris::selectRaw('kategori, COUNT(*) as total, SUM(jumlah) as total_stok')
                ->groupBy('kategori')->get(),
            'by_condition' => Inventaris::selectRaw('kondisi, COUNT(*) as total')
                ->groupBy('kondisi')->get(),
            'by_lab' => Inventaris::selectRaw('lokasi, COUNT(*) as total')
                ->groupBy('lokasi')->get(),
        ];
    }

    private function getDamageSummaryReport($startDate)
    {
        return [
            'total' => Laporan::where('created_at', '>=', $startDate)->count(),
            'by_severity' => Laporan::where('created_at', '>=', $startDate)
                ->selectRaw('tingkat_kerusakan, COUNT(*) as total')
                ->groupBy('tingkat_kerusakan')->get(),
            'resolved' => Laporan::where('created_at', '>=', $startDate)
                ->where('status', 'Selesai')->count(),
            'pending' => Laporan::where('created_at', '>=', $startDate)
                ->where('status', '!=', 'Selesai')->count(),
        ];
    }

    private function getUsageSummaryReport($startDate)
    {
        // Use PinjamLabor for actual usage statistics since it records daily activities
        return [
            'total_sessions' => \App\Models\PinjamLabor::where('tanggal', '>=', $startDate)
                ->whereIn('status', ['Disetujui', 'Selesai'])
                ->count(),
            'by_lab' => \App\Models\PinjamLabor::where('tanggal', '>=', $startDate)
                ->whereIn('status', ['Disetujui', 'Selesai'])
                ->selectRaw('labor_id, COUNT(*) as total')
                ->groupBy('labor_id')
                ->with('labor')
                ->get(),
        ];
    }

    private function getBorrowingSummaryReport($startDate)
    {
        return [
            'equipment_borrowings' => PinjamInventaris::where('created_at', '>=', $startDate)->count(),
            'room_borrowings' => PinjamLabor::where('created_at', '>=', $startDate)->count(),
            'external_borrowings' => class_exists('App\Models\PinjamEksternal')
                ? PinjamEksternal::where('created_at', '>=', $startDate)->count()
                : 0,
        ];
    }

    private function getBudgetIndicators()
    {
        return [
            'assets_needing_replacement' => Inventaris::where('kondisi', 'Rusak Berat')->count(),
            'assets_needing_repair' => Inventaris::whereIn('kondisi', ['Rusak Ringan', 'Rusak Sedang'])->count(),
            'estimated_replacement_cost' => 0,
        ];
    }
}
