<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\User;
use App\Models\Siswa;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;

class SiswaController extends Controller
{
    
    public function index()
    {
        $title = 'Siswa';
        $header = 'Kelola Data Siswa';
        $students = Siswa::with('user')->get();
        return view('sistem_akademik.index', compact('students', 'title', 'header'));
    }

    public function create()
    {
        $title = 'Siswa';
        $header = 'Tambah Data Siswa';
        $kelas = Kelas::get();  
        return view('sistem_akademik.createOrEdit', compact('title', 'header', 'kelas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required',
            'nisn' => 'required|string|unique:siswa',
            // 'kelas' => 'required|string',
            // 'jurusan' => 'required|string',
            'kelas_id' => 'required',
            'tanggal_lahir' => 'required|date',
            'alamat' => 'required',
            'no_hp' => 'required',
        ]);

        // Get data kelas
        $kelas = Kelas::find($request->kelas_id);

        // Jiika user tidak ditemukan
        if (!$kelas) {
            return redirect()->back()->with('status', 'error')->with('title', 'Gagal')->with('message', 'Data user tidak ditemukan !');
        }
    
        // Create user in 'users' table
        $user = User::create([
            'nama' => $request->nama,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'siswa', // Default role for new students
        ]);
    
        // Create student record in 'siswa' table
        Siswa::create([
            'user_id' => $user->id,
            'kelas_id' => $kelas->id,
            'nisn' => $request->nisn,
            'kelas' => $kelas->nama_kelas,
            'jurusan' => $kelas->jurusan,
            'tanggal_lahir' => $request->tanggal_lahir,
            'alamat' => $request->alamat,
            'no_hp' => $request->no_hp,
        ]);
    
        return redirect()->route('sistem_akademik.index')->with('status', 'success  ')->with('title', 'Berhasil')->with('message', 'Data berhasil ditambah');
    }

    public function edit(Siswa $siswa)
    {
        $title = 'Siswa';
        $header = 'Edit Data Siswa';
        $kelas = Kelas::get();
        return view('sistem_akademik.createOrEdit', compact('siswa', 'title', 'header', 'kelas'));
    }

    public function update(Request $request, Siswa $siswa)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'nisn' => 'required|string|unique:siswa,nisn,' . $siswa->id,
            'kelas_id' => 'required',
            'tanggal_lahir' => 'required|date',
            'alamat' => 'required',
            'no_hp' => 'required',
            'password' => 'nullable',
            'email' => 'required|email|unique:users,email,' . $siswa->user_id,
        ]);
        
        $kelas = Kelas::find($request->kelas_id);

        if (!$kelas) {
            return redirect()->back()->with('status', 'error')->with('title', 'Gagal')->with('message', 'Data kelas tidak ditemukan !');
        }

        $user = $siswa->user;
        $userData = [
            'nama' => $request->nama,
            'email' => $request->email,
        ];
        
        if ($request->filled('password')) {
            $userData['password'] = Hash::make($request->password);
        }
        
        $user->update($userData);
        
        $siswa->update([
            'nisn' => $request->nisn,
            'kelas_id' => $kelas->id,
            'kelas' => $kelas->nama_kelas,
            'jurusan' => $kelas->jurusan,
            'tanggal_lahir' => $request->tanggal_lahir,
            'alamat' => $request->alamat,
            'no_hp' => $request->no_hp,
        ]);        
    
        return redirect()->route('sistem_akademik.index')->with('status', 'success')->with('title', 'Berhasil')->with('message', 'Data berhasil diupdate');
    }

    public function destroy(Siswa $siswa)
    {
        $siswa->delete();
        return redirect()->route('sistem_akademik.index')->with('status', 'success')->with('title', 'Berhasil')->with('message', 'Data berhasil dihapus');
    }

    public function profile()
    {
        $title = 'Profile';
        $student = auth()->user()->id; // Assuming authentication is implemented
        $user = User::with('siswa')->where('id', $student)->first();
        return view('sistem_akademik.profile', compact('user', 'title'));
    }

    public function updateProfile(Request $request)
    {
        $user = User::where('id', auth()->user()->id)->first();
        $siswa = Siswa::where('user_id', $user->id)->firstOrFail();
    
        $request->validate([
            'nama' => 'required|string|max:255',
            'kelas' => 'required|string',
            'jurusan' => 'required|string',
            'tanggal_lahir' => 'required|date',
            'alamat' => 'required',
            'no_hp' => 'required',
        ]);
    
        // Update user data
        $user->update([
            'nama' => $request->nama,
        ]);
    
        // Update student data
        $siswa->update([
            'kelas' => $request->kelas,
            'jurusan' => $request->jurusan,
            'tanggal_lahir' => $request->tanggal_lahir,
            'alamat' => $request->alamat,
            'no_hp' => $request->no_hp,
        ]);
    
        return redirect()->route('sistem_akademik.profile')->with('status', 'success')->with('title', 'Berhasil')->with('message', 'Data berhasil diupdate');
    }
}
