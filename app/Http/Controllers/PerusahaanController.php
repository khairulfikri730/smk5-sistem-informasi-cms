<?php

namespace App\Http\Controllers;

use App\Models\Perusahaan;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class PerusahaanController extends Controller
{
    public function index()
    {
        $title = 'Perusahaan';
        $header = 'Data Perusahaan Magang';
        $perusahaan = Perusahaan::all();
        return view('magang.perusahaan.index', compact('perusahaan', 'title', 'header'));
    }

    public function create()
    {
        $title = 'Perusahaan';
        $header = 'Tambah Data Perusahaan';
        return view('magang.perusahaan.createOrEdit', compact('title', 'header'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_perusahaan' => 'required|string|max:255',
            'alamat' => 'required|string',
            'nama_pembimbing' => 'required|string',
            'no_perusahaan' => 'required|string|max:15',
        ]);

        Perusahaan::create($request->all());

        return redirect()->route('magang.perusahaan.index')->with('status', 'success')->with('title', 'Berhasil')->with('message', 'perusahaan berhasil ditambah');
    }

    public function edit(Perusahaan $perusahaan)
    {
        $title = 'Perusahaan';
        $header = 'Edit Data Perusahaan';
        return view('magang.perusahaan.createOrEdit', compact('perusahaan', 'title', 'header'));
    }

    public function update(Request $request, Perusahaan $perusahaan)
    {
        $request->validate([
            'nama_perusahaan' => 'required|string|max:255',
            'alamat' => 'required|string',
            'nama_pembimbing' => 'required|string',
            'no_perusahaan' => 'required|string|max:15',
        ]);

        $perusahaan->update($request->all());

        return redirect()->route('magang.perusahaan.index')->with('status', 'success')->with('title', 'Berhasil')->with('message', 'perusahaan berhasil diperbarui');
    }

    public function destroy(Perusahaan $perusahaan)
    {
        $perusahaan->delete();

        return redirect()->route('magang.perusahaan.index')->with('status', 'success')->with('title', 'Berhasil')->with('message', 'Perusahaan berhasil dihapus');
    }
}