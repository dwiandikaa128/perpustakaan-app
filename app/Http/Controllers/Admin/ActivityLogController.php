<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class ActivityLogController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');
        $action = $request->query('action');
        $tanggal = $request->query('tanggal');

        $logs = ActivityLog::with('user')
            ->when($search, function ($q) use ($search) {
                $q->where('description', 'like', "%{$search}%")
                  ->orWhere('model_type', 'like', "%{$search}%")
                  ->orWhereHas('user', fn($uq) => $uq->where('email', 'like', "%{$search}%"));
            })
            ->when($action, fn($q) => $q->where('action', $action))
            ->when($tanggal, fn($q) => $q->whereDate('created_at', $tanggal))
            ->orderByDesc('created_at')
            ->paginate(20)
            ->withQueryString();

        $actionList = ActivityLog::select('action')->distinct()->orderBy('action')->pluck('action');

        return view('admin.activity-log.index', compact('logs', 'search', 'action', 'tanggal', 'actionList'));
    }
}
