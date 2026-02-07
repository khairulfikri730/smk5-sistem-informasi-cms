<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Berita;

class SistemAkademikController extends Controller
{
    /**
     * Display the dashboard page.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $title = 'Dashboard Sistem Akademik';
        $header = 'Dashboard';
        
        // Get latest news/announcements for the dashboard
        $berita = Berita::latest()->take(6)->get();
        
        return view('sistem_akademik.dashboard', compact('title', 'header', 'berita'));
    }

    public function dashboard()
    {
        $title = 'Dashboard';
        $header = 'Dashboard Sistem Akademik';
        
        // Retrieve any required data for the dashboard
        $berita = \App\Models\Berita::latest()->take(4)->get();
        
        return view('sistem_akademik.dashboard', compact('title', 'header', 'berita'));
    }
}