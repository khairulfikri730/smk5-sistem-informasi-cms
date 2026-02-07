<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MataPelajaranController extends Controller
{
    public function index()
    {
        $title = 'Data Mata Pelajaran';
        $header = 'Data Mata Pelajaran';
        $query_mapels = MataPelajaran::query();

        if (Auth::check() && Auth::user()->role == 'siswa') {
            $query_mapels->whereHas('kelas.siswa.user', function($query) {
                $query->where('user_id', Auth::user()->id);
            });
        } else if(Auth::check() && Auth::user()->role == 'guru') {
            $query_mapels->where('user_id', Auth::user()->id);
        }

        $mapels = $query_mapels->get();

        return view('sistem_akademik.mata_pelajaran.index', compact('mapels', 'title', 'header'));
    }

    public function create()
    {
        $title = 'Mata Pelajaran';
        $header = 'Tambah Data Mata Pelajaran';
        $users = User::where('role', 'guru')->get();
        $kelas = Kelas::get();

        return view('sistem_akademik.mata_pelajaran.createOrEdit', compact('title', 'header', 'users', 'kelas'));
    }

    public function store(Request $request)
    {
        $messages = [
            'user_id.required' => 'Guru pengajar wajib dipilih!',
            'kelas_id.required' => 'Kelas wajib dipilih!',
            'nama_mata_pelajaran.required' => 'Nama mata pelajaran wajib diisi!',
            'nama_mata_pelajaran.max' => 'Nama mata pelajaran maksimal 255 karakter!',
            'nama_mata_pelajaran.unique' => 'Nama mata pelajaran sudah ada!',
            'jadwal.required' => 'Jadwal wajib diisi!',
        ];

        $request->validate([
            'user_id' => 'required',
            'kelas_id' => 'required',
            'nama_mata_pelajaran' => 'required|string|max:255',
            'jadwal' => 'required|string',
        ], $messages);

        // Get data user
        $user = User::find($request->user_id);

        // Jiika user tidak ditemukan
        if (!$user) {
            return redirect()->back()->with('status', 'error')->with('title', 'Gagal')->with('message', 'Data user tidak ditemukan !');
        }

        // Get data kelas
        $kelas = Kelas::find($request->kelas_id);

        // Jiika kelas tidak ditemukan
        if (!$kelas) {
            return redirect()->back()->with('status', 'error')->with('title', 'Gagal')->with('message', 'Data kelas tidak ditemukan !');
        }
    
        // Create mapel table
        MataPelajaran::create([
            'user_id' => $user->id,
            'kelas_id' => $request->kelas_id,
            'nama_kelas' => $kelas->nama_kelas,
            'nama_guru' => $user->nama,
            'nama_mata_pelajaran' => $request->nama_mata_pelajaran,
            'jadwal' => $request->jadwal,
        ]);
    
        return redirect()->route('sistem_akademik.mataPelajaran.index')->with('status', 'success')->with('title', 'Berhasil')->with('message', 'Data berhasil ditambah');
    }

    public function edit(MataPelajaran $mapel)
    {
        $title = 'Mata Pelajaran';
        $header = 'Edit Data Mata Pelajaran';
        $users = User::where('role', 'guru')->get();
        $kelas = Kelas::get();

        return view('sistem_akademik.mata_pelajaran.createOrEdit', compact('mapel', 'title', 'header', 'users', 'kelas'));
    }

    public function update(Request $request, MataPelajaran $mapel)
    {
        $messages = [
            'user_id.required' => 'Guru pengajar wajib dipilih!',
            'kelas_id.required' => 'Kelas wajib dipilih!',
            'nama_mata_pelajaran.required' => 'Nama mata pelajaran wajib diisi!',
            'nama_mata_pelajaran.max' => 'Nama mata pelajaran maksimal 255 karakter!',
            'nama_mata_pelajaran.unique' => 'Nama mata pelajaran sudah ada!',
            'jadwal.required' => 'Jadwal wajib diisi!',
        ];

        $request->validate([
            'user_id' => 'required',
            'kelas_id' => 'required',
            'nama_mata_pelajaran' => 'required|string|max:255',
            'jadwal' => 'required|string',
        ], $messages);

        // Get data user
        $user = User::find($request->user_id);

        // Jiika user tidak ditemukan
        if (!$user) {
            return redirect()->back()->with('status', 'error')->with('title', 'Gagal')->with('message', 'Data user tidak ditemukan !');
        }

        // Get data kelas
        $kelas = Kelas::find($request->kelas_id);

        // Jiika kelas tidak ditemukan
        if (!$kelas) {
            return redirect()->back()->with('status', 'error')->with('title', 'Gagal')->with('message', 'Data kelas tidak ditemukan !');
        }

        // Update mapel table
        $mapel->update([
            'user_id' => $user->id,
            'kelas_id' => $request->kelas_id,
            'nama_kelas' => $kelas->nama_kelas,
            'nama_guru' => $user->nama,
            'nama_mata_pelajaran' => $request->nama_mata_pelajaran,
            'jadwal' => $request->jadwal,
        ]);

        return redirect()->route('sistem_akademik.mataPelajaran.index')->with('status', 'success')->with('title', 'Berhasil')->with('message', 'Data berhasil diupdate');
    }

    public function destroy(MataPelajaran $mapel)
    {
        $mapel->delete();
        return redirect()->route('sistem_akademik.mataPelajaran.index')->with('status', 'success')->with('title', 'Berhasil')->with('message', 'Data berhasil dihapus');
    }
}