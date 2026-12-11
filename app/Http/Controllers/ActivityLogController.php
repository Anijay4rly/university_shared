<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\Request;

class ActivityLogController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        if (!$user || !method_exists($user, 'canAccessActivityLogs') || !$user->canAccessActivityLogs()) {
            abort(403, 'You do not have permission to view activity logs.');
        }

        $search = trim((string) $request->input('search', ''));
        $selectedUserId = $request->input('user_id', 'all');
        $module = (string) $request->input('module', 'all');
        $action = (string) $request->input('action', 'all');

        $logs = ActivityLog::with('user.roles')
            ->when($selectedUserId !== 'all' && $selectedUserId !== '', function ($q) use ($selectedUserId) {
                $q->where('user_id', (int) $selectedUserId);
            })
            ->when($module !== 'all', fn ($q) => $q->where('module', $module))
            ->when($action !== 'all', fn ($q) => $q->where('action', $action))
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('description', 'like', "%{$search}%")
                        ->orWhere('module', 'like', "%{$search}%")
                        ->orWhere('action', 'like', "%{$search}%")
                        ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%"));
                });
            })
            ->latest()
            ->paginate(25)
            ->appends([
                'search' => $search,
                'user_id' => $selectedUserId,
                'module' => $module,
                'action' => $action,
            ]);

        $users = User::orderBy('name')->get(['id', 'name', 'email']);
        $modules = ActivityLog::query()->select('module')->distinct()->orderBy('module')->pluck('module');
        $actions = ActivityLog::query()->select('action')->distinct()->orderBy('action')->pluck('action');
        $totalLogs = ActivityLog::count();
        $activeUsersCount = ActivityLog::whereNotNull('user_id')->distinct('user_id')->count('user_id');

        return view('activity-logs.index', compact(
            'logs',
            'users',
            'search',
            'selectedUserId',
            'module',
            'action',
            'modules',
            'actions',
            'totalLogs',
            'activeUsersCount'
        ));
    }
}