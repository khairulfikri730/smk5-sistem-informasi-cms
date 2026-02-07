<?php

namespace App\Http\Controllers;

use App\Models\WakilPerusahaan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class WakilPerusahaanController extends Controller
{
    public function showRegistrationForm()
    {
        return view('magang.wakil_perusahaan.register');
    }
    
    public function register(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:wakil_perusahaan',
            'nama_perusahaan' => 'required|string|max:255',
            'alamat' => 'required|string',
            'no_perusahaan' => 'required|string',
            'bukti_lampiran' => 'required|file|mimes:pdf|max:2048',
            'password' => 'required|string|min:8|confirmed',
        ]);
        
        // Create directory if it doesn't exist
        if (!file_exists(storage_path('app/public/bukti_lampiran'))) {
            mkdir(storage_path('app/public/bukti_lampiran'), 0755, true);
        }
        
        // Store PDF file with original filename
        $file = $request->file('bukti_lampiran');
        $filename = time() . '_' . $file->getClientOriginalName();
        $filePath = $file->storeAs('bukti_lampiran', $filename, 'public');
        
        // Create new entry
        WakilPerusahaan::create([
            'nama' => $request->nama,
            'email' => $request->email,
            'nama_perusahaan' => $request->nama_perusahaan,
            'alamat' => $request->alamat,
            'no_perusahaan' => $request->no_perusahaan,
            'bukti_lampiran' => $filePath,
            'password' => $request->password,
            'status' => 'Pending',
        ]);
        
        return redirect()->route('magang.wakil_perusahaan.success');
    }
    
    public function showSuccessPage()
    {
        return view('magang.wakil_perusahaan.success');
    }
}