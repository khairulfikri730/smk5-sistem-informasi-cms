<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class ActivityLogController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $query = ActivityLog::with('user')->latest();

        // Filter by user
        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        // Filter by action
        if ($request->filled('action')) {
            $query->where('action', $request->action);
        }

        // Filter by date range
        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }
        
        // Search description
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('description', 'like', "%$search%");
        }

        $logs = $query->paginate(20);
        
        // Get users for filter dropdown
        $users = \App\Models\User::whereHas('activityLogs')->get();
        
        // Get unique actions for filter
        $actions = ActivityLog::select('action')->distinct()->pluck('action');

        return view('admin.main.activity-log.index', compact('logs', 'users', 'actions'));
    }
}
