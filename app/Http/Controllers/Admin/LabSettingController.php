<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LabSetting;
use Illuminate\Http\Request;
use App\Models\ActivityLog;

class LabSettingController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $settings = LabSetting::getAllSettings();
        return view('admin.main.settings.index', compact('settings'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request)
    {
        // Validation rules based on expected settings
        $request->validate([
            'max_items_per_borrow' => 'required|integer|min:1',
            'max_borrow_days' => 'required|integer|min:1',
        ]);

        try {
            // Handle boolean settings (checkboxes)
            $allowTakeHome = $request->has('allow_take_home') ? 1 : 0;
            LabSetting::set('allow_take_home', $allowTakeHome);
            
            $requireApproval = $request->has('require_approval') ? 1 : 0;
            LabSetting::set('require_approval', $requireApproval);

            // Handle value settings
            LabSetting::set('max_items_per_borrow', $request->max_items_per_borrow);
            LabSetting::set('max_borrow_days', $request->max_borrow_days);
            
            // Log activity
            ActivityLog::log(
                auth()->id(),
                'update',
                'LabSetting',
                0, // Global setting
                null, 
                null,
                'Mengupdate konfigurasi laboratorium'
            );

            return redirect()->back()->with('status', 'success')
                                   ->with('title', 'Berhasil')
                                   ->with('message', 'Pengaturan laboratorium berhasil diperbarui');
        } catch (\Exception $e) {
            return redirect()->back()->with('status', 'error')
                                   ->with('title', 'Gagal')
                                   ->with('message', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}
