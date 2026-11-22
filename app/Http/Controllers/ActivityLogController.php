<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Illuminate\Http\Request;

class ActivityLogController extends Controller
{
    /**
     * Menampilkan riwayat aktivitas pengguna.
     */
    public function index(Request $request)
    {
        $query = ActivityLog::with('user')
            ->latest();

        // Pencarian berdasarkan nama atau keterangan aktivitas
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('action', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where('name', 'like', "%{$search}%");
                    });
            });
        }

        // Filter berdasarkan jenis aktivitas
        if ($request->filled('action')) {
            $query->where('action', $request->action);
        }

        // Filter berdasarkan pengguna
        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        // Filter berdasarkan tanggal
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $activityLogs = $query->paginate(15)->withQueryString();

        $users = \App\Models\User::orderBy('name')->get();

        $actions = ActivityLog::select('action')
            ->distinct()
            ->orderBy('action')
            ->pluck('action');

        $totalActivities = ActivityLog::count();

        $todayActivities = ActivityLog::whereDate(
            'created_at',
            today()
        )->count();

        return view('activity-logs.index', compact(
            'activityLogs',
            'users',
            'actions',
            'totalActivities',
            'todayActivities'
        ));
    }
}
