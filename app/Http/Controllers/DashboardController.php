<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $title = 'Dashboard';
        $header = 'Sistem Informasi SMK Padang';
        return view('home.index', compact('title', 'header'));
    }

    public function labor()
    {
        $title = 'Laboratorium';
        $header = 'Sistem Informasi Laboratorium SMK';
        return view('dashboard.main.index', compact('title', 'header'));
    }

    public function admin()
    {
        $title = 'Dashboard';
        $user = Auth::user();

        // 1. Data Laboratorium (Total Lab)
        $totalLab = \App\Models\Labor::count();

        // 2. Jadwal Praktikum (Total record jadwal)
        $totalJadwal = \App\Models\Laboratorium::count();

        // 3. Inventaris (Total Alat)
        $totalInventaris = \App\Models\Inventaris::count();
        $inventarisRusak = \App\Models\Inventaris::whereIn('kondisi', [
            \App\Models\Inventaris::KONDISI_RUSAK_RINGAN,
            \App\Models\Inventaris::KONDISI_RUSAK_SEDANG,
            \App\Models\Inventaris::KONDISI_RUSAK_BERAT
        ])->count();

        // 4. Kategori (Total Kategori)
        $totalKategori = \App\Models\Kategori::count();

        // 5. Bahan (Total & Stok Rendah)
        $totalBahan = \App\Models\Bahan::count();
        $stokRendah = \App\Models\Bahan::whereColumn('jumlah', '<=', 'stok_minimal')->count();

        // 6. Peminjaman Alat (Menunggu Persetujuan)
        // Note: Check PinjamInventaris status constants if available, using common string status for now
        $pinjamAlatPending = \App\Models\PinjamInventaris::where('status', 'menunggu')->count();

        // 7. Peminjaman Ruangan (Menunggu Persetujuan)
        $pinjamLaborPending = \App\Models\PinjamLabor::where('status', 'menunggu')->count();

        // 8. Laporan Kerusakan (Belum Selesai)
        $laporanPending = \App\Models\Laporan::where('status', '!=', 'Selesai')->count();

        $stats = [
            'total_lab' => $totalLab,
            'total_jadwal' => $totalJadwal,
            'total_inventaris' => $totalInventaris,
            'inventaris_rusak' => $inventarisRusak,
            'total_kategori' => $totalKategori,
            'total_bahan' => $totalBahan,
            'stok_rendah' => $stokRendah,
            'pinjam_alat_pending' => $pinjamAlatPending,
            'pinjam_labor_pending' => $pinjamLaborPending,
            'laporan_pending' => $laporanPending,
        ];

        if ($user->role == 'siswa' && (request()->segment(1) == 'lab' || request()->is('admin/dashboard'))) {
            return view('admin.main.index', compact('title', 'stats'));
        }

        return view('admin.main.index', compact('title', 'stats'));
    }
}