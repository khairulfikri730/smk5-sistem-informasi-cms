<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Laporan;
use App\Models\Inventaris;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;

class KerusakanController extends Controller
{
    public function index(Request $request)
    {
        $title = 'Laporan Kerusakan';
        $header = 'Laporan Kerusakan';
        
        $query = Laporan::with(['user', 'inventaris', 'handler', 'labor'])
            ->orderBy('created_at', 'desc');
        
        // Filter by tingkat kerusakan
        if ($request->filled('tingkat')) {
            $query->where('tingkat_kerusakan', $request->tingkat);
        }
        
        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        $laporan = $query->get();
        $tingkatOptions = Laporan::getTingkatOptions();

        return view('admin.main.laporan.index', compact('title', 'header', 'laporan', 'tingkatOptions'));
    }
    
    public function create()
    {
        $title = 'Input Laporan Kerusakan';
        $header = 'Input Laporan Kerusakan';
        
        // Get Inventaris for dropdown
        $inventaris = Inventaris::orderBy('nama_inventaris')->get();
        $laborList = \App\Models\Labor::orderBy('nama_labor')->get();
        $tingkatOptions = Laporan::getTingkatOptions();
        
        // Get users list for reporting to superiors
        $users = \App\Models\User::whereIn('role', ['kepala_lab', 'kepala_sekolah', 'wakasek_akademik'])
            ->orderBy('nama')
            ->get();
        
        return view('admin.main.laporan.create', compact('title', 'header', 'inventaris', 'laborList', 'tingkatOptions', 'users'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama_pelapor' => 'required|string|max:255',
            'kelas' => 'nullable|string|max:100',
            'labor_id' => 'required|exists:labor,id',
            'inventaris_id' => 'required|exists:inventaris,id',
            'deskripsi_kerusakan' => 'required|string',
            'tingkat_kerusakan' => 'required|in:ringan,sedang,berat',
            'tanggal_laporan' => 'required|date',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'notify_to' => 'nullable|array',
            'notify_to.*' => 'exists:users,id',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput()
                ->with('status', 'error')
                ->with('title', 'Gagal')
                ->with('message', 'Validasi gagal');
        }

        // Get inventaris
        $alat = Inventaris::find($request->inventaris_id);
        
        // Handle foto upload
        $fotoPath = null;
        if ($request->hasFile('foto')) {
            $fotoPath = $request->file('foto')->store('laporan-kerusakan', 'public');
        }

        $laporan = Laporan::create([
            'user_id' => Auth::id(),
            'inventaris_id' => $request->inventaris_id,
            'labor_id' => $request->labor_id,
            'kelas' => $request->kelas,
            'nama_pelapor' => $request->nama_pelapor,
            'nama_alat' => $alat->nama_inventaris,
            'deskripsi_kerusakan' => $request->deskripsi_kerusakan,
            'tingkat_kerusakan' => $request->tingkat_kerusakan,
            'kondisi_sebelum' => $alat->kondisi,
            'foto' => $fotoPath,
            'tanggal_laporan' => $request->tanggal_laporan,
            'status' => Laporan::STATUS_MENUNGGU,
            'notify_to' => $request->notify_to ? json_encode($request->notify_to) : null,
            'admin_status' => Laporan::ADMIN_STATUS_APPROVED, // Admin reports are pre-approved
            'reviewed_by' => Auth::id(),
            'reviewed_at' => now(),
        ]);

        // Update inventaris kondisi
        $laporan->updateInventarisCondition();

        // Send notifications (will use notify_to if provided)
        $laporan->sendNotifications();

        return redirect()->route('admin.kelola.laporan')
            ->with('status', 'success')
            ->with('title', 'Berhasil')
            ->with('message', 'Laporan kerusakan berhasil ditambahkan dan notifikasi telah dikirim');
    }

    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'status' => 'required|in:Menunggu,Sedang Diperbaiki,Selesai,Ditolak',
            'tanggapan' => 'nullable|string',
            'kondisi_sesudah' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->with('status', 'error')
                ->with('title', 'Gagal')
                ->with('message', 'Validasi gagal, mohon periksa form kembali');
        }

        $laporan = Laporan::findOrFail($id);
        $laporan->status = $request->status;
        $laporan->tanggapan = $request->tanggapan;
        
        // If status is selesai, record handler info
        if ($request->status === Laporan::STATUS_SELESAI) {
            $laporan->ditangani_oleh = Auth::id();
            $laporan->tanggal_penanganan = now();
            $laporan->kondisi_sesudah = $request->kondisi_sesudah;
            
            // Update inventaris kondisi if fixed
            if ($laporan->inventaris && $request->kondisi_sesudah) {
                $laporan->inventaris->kondisi = $request->kondisi_sesudah;
                $laporan->inventaris->save();
            }
        }
        
        $laporan->save();

        return redirect()->route('admin.kelola.laporan')
            ->with('status', 'success')
            ->with('title', 'Berhasil')
            ->with('message', 'Status laporan berhasil diperbarui');
    }

    public function destroy($id)
    {
        $laporan = Laporan::findOrFail($id);
        
        // Delete foto if exists
        if ($laporan->foto) {
            Storage::disk('public')->delete($laporan->foto);
        }
        
        $laporan->delete();

        return redirect()->route('admin.kelola.laporan')
            ->with('status', 'success')
            ->with('title', 'Berhasil')
            ->with('message', 'Data laporan berhasil dihapus');
    }
    
    /**
     * Approve student damage report and forward to superiors
     */
    public function approve(Request $request, $id)
    {
        $laporan = Laporan::findOrFail($id);
        
        $validator = Validator::make($request->all(), [
            'notify_to' => 'nullable|array',
            'notify_to.*' => 'exists:users,id',
            'admin_notes' => 'nullable|string',
        ]);
        
        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->with('status', 'error')
                ->with('title', 'Gagal')
                ->with('message', 'Validasi gagal');
        }
        
        // Update admin approval status
        $laporan->admin_status = Laporan::ADMIN_STATUS_APPROVED;
        $laporan->reviewed_by = Auth::id();
        $laporan->reviewed_at = now();
        $laporan->admin_notes = $request->admin_notes;
        
        // Set notify_to if provided
        if ($request->notify_to) {
            $laporan->notify_to = json_encode($request->notify_to);
        }
        
        $laporan->save();
        
        // Now send notifications to superiors
        $laporan->sendNotifications();
        
        return redirect()->route('admin.kelola.laporan')
            ->with('status', 'success')
            ->with('title', 'Berhasil')
            ->with('message', 'Laporan telah disetujui dan diteruskan ke atasan');
    }
    
    /**
     * Reject student damage report
     */
    public function reject(Request $request, $id)
    {
        $laporan = Laporan::findOrFail($id);
        
        $validator = Validator::make($request->all(), [
            'admin_notes' => 'required|string',
        ]);
        
        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->with('status', 'error')
                ->with('title', 'Gagal')
                ->with('message', 'Alasan penolakan harus diisi');
        }
        
        // Update admin approval status
        $laporan->admin_status = Laporan::ADMIN_STATUS_REJECTED;
        $laporan->reviewed_by = Auth::id();
        $laporan->reviewed_at = now();
        $laporan->admin_notes = $request->admin_notes;
        $laporan->status = Laporan::STATUS_DITOLAK;
        
        $laporan->save();
        
        return redirect()->route('admin.kelola.laporan')
            ->with('status', 'success')
            ->with('title', 'Berhasil')
            ->with('message', 'Laporan telah ditolak');
    }
}