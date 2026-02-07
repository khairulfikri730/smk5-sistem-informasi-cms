<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Labor;
use App\Models\Laboratorium;
use Illuminate\Http\Request;
use Carbon\Carbon;

class LaborController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $title = 'Laboratorium';
        $header = 'Daftar Laboratorium';
        
        $labor = Labor::orderBy('nama_labor', 'asc')->get();
        
        // Add status information for each lab
        foreach ($labor as $lab) {
            $lab->is_active = Laboratorium::where('labor', $lab->kode)
                ->whereDate('start', now())
                ->where('start', '<=', now())
                ->where('end', '>=', now())
                ->exists();
        }
        
        return view('siswa.main.labor.index', compact('title', 'header', 'labor'));
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $title = 'Detail Laboratorium';
        $header = 'Informasi Laboratorium';
        
        $labor = Labor::findOrFail($id);
        
        // Get today's schedule
        $today = Carbon::now();
        $jadwalToday = Laboratorium::where('labor', $labor->kode)
            ->whereDate('start', $today)
            ->orderBy('start', 'asc')
            ->get();
        
        // Get future schedules
        $jadwalFuture = Laboratorium::where('labor', $labor->kode)
            ->whereDate('start', '>', $today)
            ->orderBy('start', 'asc')
            ->limit(5)
            ->get();
        
        return view('siswa.main.labor.show', compact('title', 'header', 'labor', 'jadwalToday', 'jadwalFuture'));
    }
}