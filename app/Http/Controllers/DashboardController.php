<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $user = $request->user();

        // Adjust to however roles are stored in your app
        $roleName = $user->role->name ?? $user->roles->first()->name ?? null;

        $data = ['roleName' => $roleName];

        $data += match ($roleName) {
            'Super Admin', 'Department Head' => $this->adminData(),
            'Administrative Staff'          => $this->admissionData(),
            'Student', 'Applicant'          => $this->applicantData($user),
            default                         => [],
        };

        return view('dashboard', $data);
    }

    /* ------------------------------------------------------------------ */

    private function adminData(): array
    {
        return [
            'stats' => [
                'students'     => $this->count(\App\Models\Student::class),
                'workers'      => $this->count(\App\Models\Worker::class),
                'courses'      => $this->count(\App\Models\Course::class),
                'applications' => $this->count(\App\Models\Application::class),
                'departments'  => $this->count(\App\Models\Department::class),
                'programmes'   => $this->count(\App\Models\Programme::class),
                'users'        => $this->count(\App\Models\User::class),
                'pending'      => rescue(fn () => \App\Models\Application::where('status', 'pending')->count(), 0, false),
            ],
            'applicationsByMonth' => $this->applicationsByMonth(),
            'recentApplications'  => rescue(fn () => \App\Models\Application::latest()->take(6)->get(), collect(), false),
            'topDepartments'      => rescue(fn () => \App\Models\Department::withCount('students')
                                        ->orderByDesc('students_count')->take(5)->get(), collect(), false),
        ];
    }

    private function admissionData(): array
    {
        $byStatus = rescue(fn () => \App\Models\Application::selectRaw('status, count(*) as total')
            ->groupBy('status')->pluck('total', 'status'), collect(), false);

        return [
            'appStats' => [
                'total'    => (int) $byStatus->sum(),
                'pending'  => (int) ($byStatus['pending'] ?? 0),
                'approved' => (int) ($byStatus['approved'] ?? 0),
                'rejected' => (int) ($byStatus['rejected'] ?? 0),
                'today'    => rescue(fn () => \App\Models\Application::whereDate('created_at', today())->count(), 0, false),
            ],
            'pendingApplications' => rescue(fn () => \App\Models\Application::where('status', 'pending')
                                        ->oldest()->take(8)->get(), collect(), false),
            'applicationsByMonth' => $this->applicationsByMonth(),
        ];
    }

    private function applicantData($user): array
    {
        return [
            'application' => rescue(fn () => \App\Models\Application::where('email', $user->email)
                                ->latest()->first(), null, false),
        ];
    }

    /* ------------------------------------------------------------------ */

    /** Count rows for a model, or 0 if the model/table doesn't exist yet. */
    private function count(string $model): int
    {
        return class_exists($model) ? rescue(fn () => $model::count(), 0, false) : 0;
    }

    /** Applications per month for the last 6 months: ['Jul' => 12, ...] */
    private function applicationsByMonth(): array
    {
        $months = collect(range(5, 0))->mapWithKeys(fn ($i) => [
            now()->startOfMonth()->subMonths($i)->format('Y-m') => 0,
        ]);

        $counts = rescue(fn () => \App\Models\Application::where('created_at', '>=', now()->startOfMonth()->subMonths(5))
            ->get(['created_at'])
            ->groupBy(fn ($a) => $a->created_at->format('Y-m'))
            ->map->count(), collect(), false);

        return $months->merge($counts)
            ->mapWithKeys(fn ($total, $ym) => [Carbon::createFromFormat('Y-m', $ym)->format('M') => $total])
            ->all();
    }
}