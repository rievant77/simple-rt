<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\Request;

class ActivityLogController extends Controller
{
    public function index(Request $request)
    {
        $query = ActivityLog::with('user')->orderBy('created_at', 'desc');

        // Filter by user
        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        // Filter by action
        if ($request->filled('action')) {
            $query->where('action', $request->action);
        }

        // Filter by model type
        if ($request->filled('model_type')) {
            $modelClass = 'App\\Models\\' . $request->model_type;
            $query->where('model_type', $modelClass);
        }

        // Filter by date range
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $perPage = $request->get('per_page', 25);
        $logs = $query->paginate($perPage)->withQueryString();
        $users = User::orderBy('name')->get();

        $actions = ['create', 'update', 'delete', 'login', 'logout', 'approve', 'import', 'export'];
        $models = ['Warga', 'KartuKeluarga', 'Iuran', 'Pengeluaran', 'Surat', 'Bantuan', 'User'];

        return view('admin.activity-logs.index', compact('logs', 'users', 'actions', 'models'));
    }

    public function show(ActivityLog $activityLog)
    {
        return view('admin.activity-logs.show', compact('activityLog'));
    }

    public function destroy(ActivityLog $activityLog)
    {
        $activityLog->delete();
        return redirect()->route('activity-logs.index')->with('success', 'Log berhasil dihapus.');
    }

    public function export(Request $request)
    {
        // Export functionality for future implementation
        return back()->with('info', 'Fitur export sedang dalam pengembangan.');
    }
}
