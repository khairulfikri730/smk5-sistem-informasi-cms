<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Inventaris;
use App\Models\PinjamLabor;
use App\Models\Laporan;
use App\Models\Labor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * Dashboard Controller untuk Wakil Kepala Sekolah Bidang Akademik
 * Fokus: PROSES PEMBELAJARAN & PRAKTIKUM
 */
class WakasekAkademikDashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            if (!Gate::allows('lab.view-academic-reports')) {
                abort(403, 'Akses ditolak. Anda tidak memiliki hak akses sebagai Wakasek Akademik.');
            }
            return $next($request);
        });
    }

    /**
     * Dashboard utama Wakasek Akademik
     */
    public function index()
    {
        $title = 'Dashboard Wakasek Akademik';
        $header = 'Pusat Monitoring Pembelajaran Praktikum';
        
        // Summary Statistics
        $stats = [
            'total_laboratorium' => Labor::count(),
            'laboratorium_aktif' => Labor::count(), 
            'laboratorium_tidak_tersedia' => 0, 
            'jadwal_hari_ini' => PinjamLabor::whereDate('tanggal', today())
                ->where('status', PinjamLabor::STATUS_DISETUJUI)
                ->count(),
            'jadwal_minggu_ini' => PinjamLabor::whereBetween('tanggal', [now()->startOfWeek(), now()->endOfWeek()])
                ->where('status', PinjamLabor::STATUS_DISETUJUI)
                ->count(),
            'peminjaman_ruangan_aktif' => PinjamLabor::where('status', PinjamLabor::STATUS_DISETUJUI)
                ->whereDate('tanggal', '>=', today())
                ->count(),
            'gangguan_praktikum' => Laporan::whereIn('tingkat_kerusakan', ['sedang', 'berat'])
                ->where('status', '!=', 'Selesai')
                ->count(),
        ];
        
        // Today's lab schedule (From PinjamLabor - AdHoc/Real Usage)
        $todaySchedule = PinjamLabor::with(['labor', 'user'])
            ->whereDate('tanggal', today())
            ->where('status', PinjamLabor::STATUS_DISETUJUI)
            ->orderBy('waktu')
            ->get();
        
        // This week's usage summary
        $weeklySchedule = PinjamLabor::with(['labor'])
            ->whereBetween('tanggal', [now()->startOfWeek(), now()->endOfWeek()])
            ->where('status', PinjamLabor::STATUS_DISETUJUI)
            ->selectRaw('labor_id, COUNT(*) as total_penggunaan')
            ->groupBy('labor_id')
            ->get();
        
        // Lab usage intensity by lab
        $labUsageIntensity = $this->getLabUsageIntensity();
        
        // Teacher usage summary
        $teacherUsageSummary = $this->getTeacherUsageSummary();
        
        // Labs with issues affecting practicum
        $labsWithIssues = Labor::whereHas('inventaris', function($q) {
            $q->whereIn('kondisi', ['Rusak Sedang', 'Rusak Berat']);
        })->with(['inventaris' => function($q) {
            $q->whereIn('kondisi', ['Rusak Sedang', 'Rusak Berat']);
        }])->get();
        
        // Recent damage reports affecting practicum
        $practikumAffectingIssues = Laporan::with(['inventaris', 'user'])
            ->whereIn('tingkat_kerusakan', ['sedang', 'berat'])
            ->where('status', '!=', 'Selesai')
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();
        
        return view('admin.main.dashboard.wakasek-akademik', compact(
            'title', 
            'header', 
            'stats',
            'todaySchedule',
            'weeklySchedule',
            'labUsageIntensity',
            'teacherUsageSummary',
            'labsWithIssues',
            'practikumAffectingIssues'
        ));
    }

    /**
     * Halaman jadwal penggunaan laboratorium
     */
    public function schedule(Request $request)
    {
        $title = 'Jadwal Penggunaan Laboratorium';
        $header = 'Monitor Jadwal Praktikum';
        
        $query = PinjamLabor::with(['labor', 'user'])
            ->where('status', PinjamLabor::STATUS_DISETUJUI);
        
        // Filter by date range
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('tanggal', [$request->start_date, $request->end_date]);
        } else {
            // Default: this week
            $query->whereBetween('tanggal', [now()->startOfWeek(), now()->endOfWeek()]);
        }
        
        // Filter by lab
        if ($request->filled('labor_id')) {
            $query->where('labor_id', $request->labor_id);
        }
        
        // Filter by teacher
        if ($request->filled('guru_id')) {
            $query->where('user_id', $request->guru_id);
        }
        
        $jadwal = $query->orderBy('tanggal')->orderBy('waktu')->paginate(20);
        $labors = Labor::all();
        
        return view('admin.main.wakasek.schedule', compact('title', 'header', 'jadwal', 'labors'));
    }

    /**
     * Halaman intensitas pemakaian labor
     */
    public function usageIntensity(Request $request)
    {
        $title = 'Intensitas Pemakaian Laboratorium';
        $header = 'Analisis Penggunaan Lab';
        
        $period = $request->get('period', 'month');
        
        switch ($period) {
            case 'week':
                $startDate = now()->startOfWeek();
                break;
            case 'month':
                $startDate = now()->startOfMonth();
                break;
            case 'semester':
                $startDate = now()->subMonths(6)->startOfMonth();
                break;
            default:
                $startDate = now()->startOfMonth();
        }
        
        $labUsageData = $this->getLabUsageData($startDate);
        $peakHours = $this->getPeakUsageHours($startDate);
        $labComparisonData = $this->getLabComparisonData($startDate);
        
        return view('admin.main.wakasek.usage-intensity', compact(
            'title', 
            'header', 
            'labUsageData',
            'peakHours',
            'labComparisonData',
            'period'
        ));
    }

    /**
     * Halaman laporan kelas dan guru yang menggunakan lab
     */
    public function classUsage(Request $request)
    {
        $title = 'Penggunaan Lab per Kelas & Guru';
        $header = 'Laporan Penggunaan oleh Kelas & Guru';
        
        $startDate = $request->get('start_date', now()->startOfMonth()->toDateString());
        $endDate = $request->get('end_date', now()->endOfMonth()->toDateString());
        
        // Usage by teacher
        $teacherUsage = PinjamLabor::with('user')
            ->where('status', PinjamLabor::STATUS_DISETUJUI)
            ->whereBetween('tanggal', [$startDate, $endDate])
            ->selectRaw('user_id, COUNT(*) as total_sesi')
            ->groupBy('user_id')
            ->orderByDesc('total_sesi')
            ->get();
            
        // Usage by class/subject - Extracted from 'keperluan'
        $classUsage = PinjamLabor::where('status', PinjamLabor::STATUS_DISETUJUI)
            ->whereBetween('tanggal', [$startDate, $endDate])
            ->get()
            ->groupBy('keperluan')
            ->map(function($items, $key) {
                return (object)[
                    'kelas' => 'Lihat Detail',
                    'mata_pelajaran' => $key,
                    'total_sesi' => $items->count()
                ];
            })->sortByDesc('total_sesi');
        
        return view('admin.main.wakasek.class-usage', compact(
            'title', 
            'header', 
            'teacherUsage',
            'classUsage',
            'startDate',
            'endDate'
        ));
    }

    /**
     * Halaman laporan akademik lab
     */
    public function academicReport(Request $request)
    {
        $title = 'Laporan Akademik Laboratorium';
        $header = 'Laporan untuk Evaluasi Kurikulum';
        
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
        
        // Summary data
        $summary = [
            'total_sesi_praktikum' => PinjamLabor::where('tanggal', '>=', $startDate)->where('status', PinjamLabor::STATUS_DISETUJUI)->count(),
            'total_jam_praktikum' => 0, // Placeholder
            'lab_paling_sering_digunakan' => PinjamLabor::where('tanggal', '>=', $startDate)
                ->where('status', PinjamLabor::STATUS_DISETUJUI)
                ->selectRaw('labor_id, COUNT(*) as total')
                ->groupBy('labor_id')
                ->orderByDesc('total')
                ->with('labor')
                ->first(),
            'mata_pelajaran_terbanyak' => (object)['mata_pelajaran' => 'Beragam', 'total' => 0], // Placeholder
            'gangguan_praktikum' => Laporan::where('created_at', '>=', $startDate)
                ->whereIn('tingkat_kerusakan', ['sedang', 'berat'])
                ->count(),
        ];
        
        // Monthly breakdown
        $monthlyData = PinjamLabor::where('tanggal', '>=', $startDate)
            ->where('status', PinjamLabor::STATUS_DISETUJUI)
            ->selectRaw('YEAR(tanggal) as tahun, MONTH(tanggal) as bulan, COUNT(*) as total_sesi')
            ->groupBy('tahun', 'bulan')
            ->orderBy('tahun')
            ->orderBy('bulan')
            ->get();
        
        return view('admin.main.wakasek.academic-report', compact(
            'title', 
            'header', 
            'summary',
            'monthlyData',
            'period'
        ));
    }

    private function getLabUsageIntensity()
    {
        // Manual calculation since relationship might not exist on Labor model
        $usageCounts = PinjamLabor::whereMonth('tanggal', now()->month)
            ->where('status', PinjamLabor::STATUS_DISETUJUI)
            ->selectRaw('labor_id, COUNT(*) as count')
            ->groupBy('labor_id')
            ->pluck('count', 'labor_id');
            
        return Labor::all()->map(function($lab) use ($usageCounts) {
            $lab->jadwal_count = $usageCounts[$lab->id] ?? 0;
            $lab->usage_percentage = $lab->jadwal_count > 0 
                ? min(100, round(($lab->jadwal_count / 20) * 100)) 
                : 0;
            return $lab;
        });
    }

    private function getTeacherUsageSummary()
    {
        return PinjamLabor::with('user')
            ->whereMonth('tanggal', now()->month)
            ->where('status', PinjamLabor::STATUS_DISETUJUI)
            ->selectRaw('user_id, COUNT(*) as total_penggunaan')
            ->groupBy('user_id')
            ->orderByDesc('total_penggunaan')
            ->take(10)
            ->get();
    }

    private function getLabUsageData($startDate)
    {
        return PinjamLabor::where('tanggal', '>=', $startDate)
            ->where('status', PinjamLabor::STATUS_DISETUJUI)
            ->selectRaw('labor_id, DATE(tanggal) as date, COUNT(*) as count')
            ->groupBy('labor_id', 'date')
            ->with('labor')
            ->get()
            ->groupBy('labor_id');
    }

    private function getPeakUsageHours($startDate)
    {
        return PinjamLabor::where('tanggal', '>=', $startDate)
            ->where('status', PinjamLabor::STATUS_DISETUJUI)
            ->selectRaw('HOUR(waktu) as hour, COUNT(*) as count')
            ->groupBy('hour')
            ->orderByDesc('count')
            ->get();
    }

    private function getLabComparisonData($startDate)
    {
        $usageCounts = PinjamLabor::where('tanggal', '>=', $startDate)
            ->where('status', PinjamLabor::STATUS_DISETUJUI)
            ->selectRaw('labor_id, COUNT(*) as count')
            ->groupBy('labor_id')
            ->pluck('count', 'labor_id');
            
        return Labor::all()->map(function($lab) use ($usageCounts) {
            $lab->jadwal_count = $usageCounts[$lab->id] ?? 0;
            return $lab;
        });
    }
}
