<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $title = 'Manajemen Kategori';
        $header = 'Daftar Kategori Inventaris';
        $kategoris = \App\Models\Kategori::orderBy('nama_kategori', 'asc')->get();
        
        return view('admin.main.kategori.index', compact('title', 'header', 'kategoris'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $title = 'Tambah Kategori';
        $header = 'Tambah Kategori Baru';
        
        return view('admin.main.kategori.create', compact('title', 'header'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_kategori' => 'required|string|max:255|unique:kategoris',
            'deskripsi' => 'nullable|string',
        ]);

        \App\Models\Kategori::create($request->all());

        return redirect()->route('admin.kategoris.index')
            ->with('status', 'success')
            ->with('title', 'Berhasil')
            ->with('message', 'Kategori berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $title = 'Edit Kategori';
        $header = 'Edit Kategori';
        $kategori = \App\Models\Kategori::findOrFail($id);
        
        return view('admin.main.kategori.edit', compact('title', 'header', 'kategori'));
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
            'nama_kategori' => 'required|string|max:255|unique:kategoris,nama_kategori,' . $id,
            'deskripsi' => 'nullable|string',
        ]);

        $kategori = \App\Models\Kategori::findOrFail($id);
        $kategori->update($request->all());

        return redirect()->route('admin.kategoris.index')
            ->with('status', 'success')
            ->with('title', 'Berhasil')
            ->with('message', 'Kategori berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $kategori = \App\Models\Kategori::findOrFail($id);
        $kategori->delete();

        return redirect()->route('admin.kategoris.index')
            ->with('status', 'success')
            ->with('title', 'Berhasil')
            ->with('message', 'Kategori berhasil dihapus');
    }
}
