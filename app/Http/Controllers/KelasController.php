<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use Illuminate\Http\Request;

class KelasController extends Controller
{
    public function index()
    {
        $title = 'Kelola Kelas';
        $header = 'Data Kelas';
        $kelas = Kelas::all();
        
        return view('sistem_akademik.kelas.index', compact('kelas', 'title', 'header'));
    }

    public function create()
    {
        $title = 'Kelola Kelas';
        $header = 'Tambah Data Kelas';
        
        return view('sistem_akademik.kelas.createOrEdit', compact('title', 'header'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kelas' => 'required|string|max:255',
            'jurusan' => 'required|string|max:255',
            'tahun_ajaran' => 'required|string|max:255',
        ]);

        Kelas::create([
            'nama_kelas' => $request->nama_kelas,
            'jurusan' => $request->jurusan,
            'tahun_ajaran' => $request->tahun_ajaran,
        ]);

        return redirect()->route('sistem_akademik.kelas.index')
            ->with('status', 'success')
            ->with('title', 'Berhasil')
            ->with('message', 'Data kelas berhasil ditambahkan');
    }

    public function edit(Kelas $kela)
    {
        $title = 'Kelola Kelas';
        $header = 'Edit Data Kelas';
        $kelas = $kela;
        
        return view('sistem_akademik.kelas.createOrEdit', compact('kelas', 'title', 'header'));
    }

    public function update(Request $request, Kelas $kela)
    {
        $request->validate([
            'nama_kelas' => 'required|string|max:255',
            'jurusan' => 'required|string|max:255',
            'tahun_ajaran' => 'required|string|max:255',
        ]);

        $kela->update([
            'nama_kelas' => $request->nama_kelas,
            'jurusan' => $request->jurusan,
            'tahun_ajaran' => $request->tahun_ajaran,
        ]);

        return redirect()->route('sistem_akademik.kelas.index')
            ->with('status', 'success')
            ->with('title', 'Berhasil')
            ->with('message', 'Data kelas berhasil diperbarui');
    }

    public function destroy(Kelas $kela)
    {
        $kela->delete();

        return redirect()->route('sistem_akademik.kelas.index')
            ->with('status', 'success')
            ->with('title', 'Berhasil')
            ->with('message', 'Data kelas berhasil dihapus');
    }
}