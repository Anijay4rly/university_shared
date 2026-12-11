<?php

namespace App\Http\Middleware;

use App\Models\ActivityLog;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TrackUserActivity
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        $user = $request->user();
        if (!$user) {
            return $response;
        }

        $path = trim($request->path(), '/');
        if ($path === 'activity-logs' || str_starts_with($path, 'activity-logs/')) {
            return $response;
        }

        if ($request->routeIs('login', 'logout', 'register')) {
            return $response;
        }

        $method = strtoupper($request->method());
        if (in_array($method, ['POST', 'PUT', 'PATCH', 'DELETE'], true)) {
            $action = match ($method) {
                'POST' => 'created',
                'PUT', 'PATCH' => 'updated',
                'DELETE' => 'deleted',
                default => strtolower($method),
            };

            $module = $this->resolveModule($request);
            $description = strtoupper($method) . ' /' . ($path !== '' ? $path : 'home') . ' (status ' . $response->getStatusCode() . ')';

            ActivityLog::record($action, $module, $description);
        } elseif ($method === 'GET' && !$request->ajax() && !$request->expectsJson()) {
            $trackedRoots = ['dashboard', 'reports', 'results', 'payments', 'settings', 'users', 'roles', 'permissions', 'user-roles'];
            $firstSegment = explode('/', $path)[0] ?? '';

            if (in_array($firstSegment, $trackedRoots, true)) {
                $lastLog = ActivityLog::where('user_id', $user->id)
                    ->where('action', 'visited')
                    ->latest('id')
                    ->first();

                $currentDesc = 'Visited /' . $path;
                $isDuplicateRecently = $lastLog
                    && $lastLog->description === $currentDesc
                    && $lastLog->created_at
                    && $lastLog->created_at->diffInSeconds(now()) < 30;

                if (!$isDuplicateRecently) {
                    ActivityLog::record('visited', ucfirst($firstSegment), $currentDesc);
                }
            }
        }

        return $response;
    }

    private function resolveModule(Request $request): string
    {
        $path = trim($request->path(), '/');
        $first = explode('/', $path)[0] ?? 'system';

        return match ($first) {
            'results' => 'Academic',
            'payments' => 'Finance',
            'settings' => 'Settings',
            'users', 'roles', 'permissions', 'user-roles' => 'Access Control',
            'reports' => 'Reports',
            '' => 'System',
            default => ucfirst($first),
        };
    }
}