<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Inventaris;
use App\Models\PinjamInventaris;
use App\Models\Laporan;
use App\Models\PinjamLabor;
use Illuminate\Http\Request;
use Carbon\Carbon;
use PDF; // Assuming PDF facade is available (dompdf/barryvdh) - checking composer.json would be ideal but assuming standard setup

class LaporanLabController extends Controller
{
    public function index()
    {
        $title = 'Laporan Laboratorium';
        $header = 'Pusat Laporan Laboratorium';
        
        return view('admin.main.laporan-lab.index', compact('title', 'header'));
    }

    public function inventaris(Request $request)
    {
        $title = 'Laporan Inventaris';
        $header = 'Laporan Data Inventaris';
        
        $query = Inventaris::query();
        
        if ($request->filled('kondisi')) {
            $query->where('kondisi', $request->kondisi);
        }
        
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        if ($request->filled('lokasi')) {
            $query->where('lokasi', 'like', '%' . $request->lokasi . '%');
        }

        $data = $query->orderBy('nama_inventaris')->get();
        
        if ($request->has('print')) {
            return view('admin.main.laporan-lab.print_inventaris', compact('data', 'title'));
        }

        return view('admin.main.laporan-lab.inventaris', compact('title', 'header', 'data'));
    }

    public function peminjaman(Request $request)
    {
        $title = 'Laporan Peminjaman Alat';
        $header = 'Laporan Peminjaman Alat';
        
        $query = PinjamInventaris::with(['user', 'inventarisItem']);
        
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('tanggal_peminjaman', [$request->start_date, $request->end_date]);
        }
        
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $data = $query->orderBy('tanggal_peminjaman', 'desc')->get();
        
        if ($request->has('print')) {
            return view('admin.main.laporan-lab.print_peminjaman', compact('data', 'title'));
        }

        return view('admin.main.laporan-lab.peminjaman', compact('title', 'header', 'data'));
    }
    
    public function peminjamanRuangan(Request $request)
    {
        $title = 'Laporan Peminjaman Ruangan';
        $header = 'Laporan Peminjaman Ruangan';
        
        $query = PinjamLabor::with(['user', 'labor']);
        
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('tanggal', [$request->start_date, $request->end_date]);
        }
        
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $data = $query->orderBy('tanggal', 'desc')->get();
        
        if ($request->has('print')) {
            return view('admin.main.laporan-lab.print_peminjaman_ruangan', compact('data', 'title'));
        }

        return view('admin.main.laporan-lab.peminjaman_ruangan', compact('title', 'header', 'data'));
    }

    public function kerusakan(Request $request)
    {
        $title = 'Laporan Kerusakan';
        $header = 'Laporan Kerusakan Alat';
        
        $query = Laporan::query(); // Assuming Laporan model is for Kerusakan
        
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $data = $query->orderBy('created_at', 'desc')->get();
        
        if ($request->has('print')) {
            return view('admin.main.laporan-lab.print_kerusakan', compact('data', 'title'));
        }

        return view('admin.main.laporan-lab.kerusakan', compact('title', 'header', 'data'));
    }
}
