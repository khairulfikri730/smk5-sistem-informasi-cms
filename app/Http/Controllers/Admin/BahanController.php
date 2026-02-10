<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Bahan;
use App\Models\Labor;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class BahanController extends Controller
{
    /**
     * Display a listing of materials by laboratory
     */
    public function index(Request $request)
    {
        $title = 'Kelola Bahan Laboratorium';
        $header = 'Manajemen Bahan Laboratorium';

        $laborList = Labor::orderBy('nama_labor', 'asc')->get();
        $selectedLaborId = $request->get('labor_id');

        $query = Bahan::with('labor');
        
        if ($selectedLaborId) {
            $query->where('labor_id', $selectedLaborId);
        }

        $bahan = $query->orderBy('nama_bahan', 'asc')->paginate(15);

        // Count low stock and empty stock items
        $stokRendahCount = Bahan::stokRendah()->count();
        $stokHabisCount = Bahan::stokHabis()->count();

        return view('admin.main.bahan.index', compact(
            'title', 'header', 'bahan', 'laborList', 'selectedLaborId',
            'stokRendahCount', 'stokHabisCount'
        ));
    }

    /**
     * Show the form for creating a new material
     */
    public function create()
    {
        $title = 'Tambah Bahan';
        $header = 'Tambah Bahan Laboratorium';

        $laborList = Labor::orderBy('nama_labor', 'asc')->get();

        return view('admin.main.bahan.create', compact('title', 'header', 'laborList'));
    }

    /**
     * Store a newly created material
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'labor_id' => 'required|exists:labor,id',
            'nama_bahan' => 'required|string|max:255',
            'jumlah' => 'required|integer|min:0',
            'satuan' => 'required|string|max:50',
            'stok_minimal' => 'required|integer|min:0',
            'keterangan' => 'nullable|string|max:500',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput()
                ->with('status', 'error')
                ->with('title', 'Gagal')
                ->with('message', 'Validasi gagal, mohon periksa form kembali');
        }

        $bahan = Bahan::create($request->only([
            'labor_id', 'nama_bahan', 'jumlah', 'satuan', 'stok_minimal', 'keterangan'
        ]));

        // Log activity
        ActivityLog::log(
            Auth::id(),
            ActivityLog::ACTION_CREATE,
            'Bahan',
            $bahan->id,
            null,
            $bahan->toArray(),
            'Admin menambah bahan: ' . $bahan->nama_bahan
        );

        return redirect()->route('admin.bahan.index')
            ->with('status', 'success')
            ->with('title', 'Berhasil')
            ->with('message', 'Bahan berhasil ditambahkan');
    }

    /**
     * Show the form for editing the specified material
     */
    public function edit($id)
    {
        $title = 'Edit Bahan';
        $header = 'Edit Bahan Laboratorium';

        $bahan = Bahan::findOrFail($id);
        $laborList = Labor::orderBy('nama_labor', 'asc')->get();

        return view('admin.main.bahan.edit', compact('title', 'header', 'bahan', 'laborList'));
    }

    /**
     * Update the specified material
     */
    public function update(Request $request, $id)
    {
        $bahan = Bahan::findOrFail($id);
        $oldData = $bahan->toArray();

        $validator = Validator::make($request->all(), [
            'labor_id' => 'required|exists:labor,id',
            'nama_bahan' => 'required|string|max:255',
            'jumlah' => 'required|integer|min:0',
            'satuan' => 'required|string|max:50',
            'stok_minimal' => 'required|integer|min:0',
            'keterangan' => 'nullable|string|max:500',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput()
                ->with('status', 'error')
                ->with('title', 'Gagal')
                ->with('message', 'Validasi gagal, mohon periksa form kembali');
        }

        $bahan->update($request->only([
            'labor_id', 'nama_bahan', 'jumlah', 'satuan', 'stok_minimal', 'keterangan'
        ]));

        // Log activity
        ActivityLog::log(
            Auth::id(),
            ActivityLog::ACTION_UPDATE,
            'Bahan',
            $bahan->id,
            $oldData,
            $bahan->toArray(),
            'Admin mengupdate bahan: ' . $bahan->nama_bahan
        );

        return redirect()->route('admin.bahan.index')
            ->with('status', 'success')
            ->with('title', 'Berhasil')
            ->with('message', 'Bahan berhasil diupdate');
    }

    /**
     * Remove the specified material
     */
    public function destroy($id)
    {
        $bahan = Bahan::findOrFail($id);
        $oldData = $bahan->toArray();
        $namaBahan = $bahan->nama_bahan;

        $bahan->delete();

        // Log activity
        ActivityLog::log(
            Auth::id(),
            ActivityLog::ACTION_DELETE,
            'Bahan',
            $id,
            $oldData,
            null,
            'Admin menghapus bahan: ' . $namaBahan
        );

        return redirect()->route('admin.bahan.index')
            ->with('status', 'success')
            ->with('title', 'Berhasil')
            ->with('message', 'Bahan berhasil dihapus');
    }

    /**
     * Display the specified material
     */
    public function show($id)
    {
        $title = 'Detail Bahan';
        $header = 'Detail Bahan Laboratorium';

        $bahan = Bahan::with('labor')->findOrFail($id);

        return view('admin.main.bahan.show', compact('title', 'header', 'bahan'));
    }

    /**
     * Reduce stock of a material (for usage)
     */
    public function kurangiStok(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'jumlah' => 'required|integer|min:1',
            'keterangan' => 'nullable|string|max:500',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->with('status', 'error')
                ->with('title', 'Gagal')
                ->with('message', 'Validasi gagal');
        }

        $bahan = Bahan::findOrFail($id);
        $oldData = $bahan->toArray();
        
        if (!$bahan->kurangiStok($request->jumlah)) {
            return redirect()->back()
                ->with('status', 'error')
                ->with('title', 'Gagal')
                ->with('message', 'Stok tidak mencukupi');
        }

        // Log activity
        ActivityLog::log(
            Auth::id(),
            ActivityLog::ACTION_UPDATE,
            'Bahan',
            $bahan->id,
            $oldData,
            $bahan->toArray(),
            'Admin mengurangi stok bahan: ' . $bahan->nama_bahan . ' sebanyak ' . $request->jumlah . ' ' . $bahan->satuan
        );

        return redirect()->back()
            ->with('status', 'success')
            ->with('title', 'Berhasil')
            ->with('message', 'Stok berhasil dikurangi');
    }

    /**
     * Add stock to a material (restocking)
     */
    public function tambahStok(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'jumlah' => 'required|integer|min:1',
            'keterangan' => 'nullable|string|max:500',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->with('status', 'error')
                ->with('title', 'Gagal')
                ->with('message', 'Validasi gagal');
        }

        $bahan = Bahan::findOrFail($id);
        $oldData = $bahan->toArray();
        
        $bahan->tambahStok($request->jumlah);

        // Log activity
        ActivityLog::log(
            Auth::id(),
            ActivityLog::ACTION_UPDATE,
            'Bahan',
            $bahan->id,
            $oldData,
            $bahan->toArray(),
            'Admin menambah stok bahan: ' . $bahan->nama_bahan . ' sebanyak ' . $request->jumlah . ' ' . $bahan->satuan
        );

        return redirect()->back()
            ->with('status', 'success')
            ->with('title', 'Berhasil')
            ->with('message', 'Stok berhasil ditambahkan');
    }
}
