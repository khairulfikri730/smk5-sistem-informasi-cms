<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function index()
    {
        $title = 'Login';
        return view('auth.login', compact('title'));
    }

    public function authenticate(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            
            // Check if the request is from laboratory service
            $from = $request->input('from', '');
            $intended = $request->session()->get('url.intended', '');
            $isLabRequest = str_contains($intended, 'lab') || str_contains($intended, 'laboratorium') || $from === 'laboratory';
            
            // Determine where to redirect based on role and requested service
            switch (Auth::user()->role) {
                case 'super_admin':
                    return redirect()->intended('/admin/manage');
                case 'admin_ppdb':
                    return redirect()->intended('/ppdb/laporan');

                case 'admin_sa':
                    return redirect()->intended('/sistem-akademik/dashboard');
                case 'admin_perpus':
                    return redirect()->intended('/perpustakaan/buku');
                case 'admin_magang':
                    return redirect()->intended('/magang/dashboard');
                case 'admin_lab':
                case 'teknisi':
                case 'kepala_lab':
                    return redirect()->intended('/admin/dashboard');
                case 'kepala_sekolah':
                case 'wakasek_akademik':
                    return redirect()->intended('/admin/dashboard');
                case 'wakil_perusahaan':
                    return redirect()->route('magang.wakil_perusahaan.dashboard');
                case 'guru':
                    return redirect()->intended('/sistem-akademik/dashboard');
                case 'siswa':
                    // Check if the intended URL contains "lab" or "laboratorium"
                    if (str_contains($intended, 'lab') || 
                        str_contains($intended, 'laboratorium') || 
                        $from === 'laboratory') {
                        return redirect()->route('siswa.labor.index');
                    } else {
                        return redirect()->intended('/sistem-akademik/dashboard');
                    }
                default:
                    return redirect()->intended('/');
            }
        }

        return redirect()->back()->with('loginError', 'Email atau password salah');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}