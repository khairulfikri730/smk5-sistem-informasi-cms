<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class SuperAdminController extends Controller
{
    public function index()
    {
        $title = 'Super Admin Dashboard';
        $header = 'Super Admin - Manajemen Sistem';
        return view('admin.manage.index', compact('title', 'header'));
    }
    
    public function users()
    {
        $title = 'Manajemen Pengguna';
        $header = 'Kelola Pengguna Sistem';
        $users = User::all();
        return view('admin.manage.users.index', compact('users', 'title', 'header'));
    }
    
    public function createUser()
    {
        $title = 'Tambah Pengguna';
        $header = 'Tambah Pengguna Baru';
        $roles = [
            'super_admin' => 'Super Admin',
            'admin_ppdb' => 'Admin PPDB',
            'admin_sa' => 'Admin Sistem Akademik',
            'admin_perpus' => 'Admin Perpustakaan',
            'admin_lab' => 'Admin Laboratorium',
            'admin_magang' => 'Admin Magang',
            'guru' => 'Guru',
            'siswa' => 'Siswa'
        ];
        
        return view('admin.manage.users.create', compact('title', 'header', 'roles'));
    }
    
    public function storeUser(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6',
            'role' => ['required', Rule::in(['super_admin', 'admin_ppdb', 'admin_sa', 'admin_perpus', 'admin_lab', 'admin_magang', 'guru', 'siswa'])],
        ]);
        
        User::create([
            'nama' => $request->nama,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);
        
        return redirect()->route('admin.manage.users')
            ->with('status', 'success')
            ->with('title', 'Berhasil')
            ->with('message', 'Pengguna berhasil ditambahkan');
    }
    
    public function editUser(User $user)
    {
        $title = 'Edit Pengguna';
        $header = 'Edit Data Pengguna';
        $roles = [
            'super_admin' => 'Super Admin',
            'admin_ppdb' => 'Admin PPDB',
            'admin_sa' => 'Admin Sistem Akademik',
            'admin_perpus' => 'Admin Perpustakaan',
            'admin_lab' => 'Admin Laboratorium',
            'admin_magang' => 'Admin Magang',
            'guru' => 'Guru',
            'siswa' => 'Siswa'
        ];
        
        return view('admin.manage.users.edit', compact('title', 'header', 'user', 'roles'));
    }
    
    public function updateUser(Request $request, User $user)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'role' => ['required', Rule::in(['super_admin', 'admin_ppdb', 'admin_sa', 'admin_perpus', 'admin_lab', 'admin_magang', 'guru', 'siswa'])],
        ]);
        
        $data = [
            'nama' => $request->nama,
            'email' => $request->email,
            'role' => $request->role,
        ];
        
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }
        
        $user->update($data);
        
        return redirect()->route('admin.manage.users')
            ->with('status', 'success')
            ->with('title', 'Berhasil')
            ->with('message', 'Data pengguna berhasil diperbarui');
    }
    
    public function destroyUser(User $user)
    {
        $user->delete();
        
        return redirect()->route('admin.manage.users')
            ->with('status', 'success')
            ->with('title', 'Berhasil')
            ->with('message', 'Pengguna berhasil dihapus');
    }
}