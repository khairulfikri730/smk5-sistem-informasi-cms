<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class BeritaController extends Controller
{

    public function dashboard(){
        $title = 'Siswa';
        $header = 'Berita Terbaru SMK';
        $berita = Berita::all();
        return view('sistem_akademik.dashboard', compact('title', 'header', 'berita'));
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $title = 'Berita';
        $header = 'Sistem Akademik SMK';
        $berita = Berita::all();
        return view('sistem_akademik.berita.index', compact('berita', 'title', 'header'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $title = 'Berita';
        $header = 'Tambah Berita Terbaru';
        return view('sistem_akademik.berita.createOrEdit', compact('title', 'header'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        // return $request->all();
        $request->validate([
            'foto' => 'required|image|mimes:jpeg,png,jpg,gif',
            'judul' => 'required|string|max:255',
            'isi' => 'required|string',
        ]);

        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('assets/berita'), $filename);

            $foto = $filename;
        }

        $berita = new Berita();
        $berita->foto = $foto;
        $berita->judul = $request->judul;
        $berita->isi = $request->isi;
        $berita->save();

        return redirect()->route('sistem_akademik.berita.index')->with('status', 'success')->with('title', 'Berhasil')->with('message', 'Data berhasil ditambah');;
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $title = 'Berita';
        $header = 'Detail Berita';
        $berita = Berita::find($id);
        return view('sistem_akademik.berita.show', compact('title', 'header', 'berita'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $title = 'Berita';
        $header = 'Edit Berita Terbaru';
        $berita = Berita::find($id);
        return view('sistem_akademik.berita.createOrEdit', compact('title', 'header', 'berita'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'foto' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'judul' => 'required|string|max:255',
            'isi' => 'required|string',
        ]);

        $berita = Berita::find($id);

        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('assets/berita'), $filename);

            // Delete old photo if exists
            if ($berita->foto && file_exists(public_path('assets/berita/' . $berita->foto))) {
                unlink(public_path('assets/berita/' . $berita->foto));
            }

            $berita->foto = $filename;
        }

        $berita->judul = $request->judul;
        $berita->isi = $request->isi;
        $berita->save();

        return redirect()->route('sistem_akademik.berita.index')->with('status', 'success')->with('title', 'Berhasil')->with('message', 'Data berhasil diupdate');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $berita = Berita::find($id);

        if ($berita) {
            // Delete photo if exists
            if ($berita->foto && file_exists(public_path('assets/berita/' . $berita->foto))) {
                unlink(public_path('assets/berita/' . $berita->foto));
            }

            $berita->delete();
        }

        return redirect()->route('sistem_akademik.berita.index')->with('status', 'success')->with('title', 'Berhasil')->with('message', 'Data berhasil dihapus');
    }
}
