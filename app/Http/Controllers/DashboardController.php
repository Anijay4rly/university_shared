<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\Student;
use App\Models\Worker;
use App\Models\Application;
use App\Models\Programme;
use App\Models\Course;
use App\Models\Department;
use App\Models\Result;
use App\Models\Payment;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $user = $request->user();
        $user->loadMissing('roles');

        $roleSlug = $user->roles
            ->pluck('slug')
            ->first(fn ($slug) => $slug === 'principal_rector');

        if ($roleSlug === 'principal_rector') {
            return view('dashboard.principal', $this->principalData() + [
                'roleName' => 'Principal / Rector',
            ]);
        }

        $role = $user->roles->first();
        $roleSlug = $role?->slug;
        $roleName = $role?->name;

        $data = ['roleName' => $roleName];

        $data += match ($roleSlug) {
            'super_admin', 'department_head' => $this->adminData(),
            'admin_staff' => $this->admissionData(),
            'student', 'applicant' => $this->applicantData($user),
            default => [],
        };

        return view('dashboard', $data);
    }

    private function principalData(): array
    {
        $applicationStatuses = DB::table('applications')
            ->select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status')
            ->all();

        $resultStatuses = DB::table('results')
            ->select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status')
            ->all();

        $paymentStatuses = DB::table('payments')
            ->select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status')
            ->all();

        $applicationTotal = array_sum($applicationStatuses);
        $resultTotal = array_sum($resultStatuses);

        $passedResults = (int) ($resultStatuses['passed'] ?? 0);

        $monthlyApplications = collect(range(5, 0))
            ->map(function ($offset) {
                $date = now()->startOfMonth()->subMonths($offset);

                return [
                    'label' => $date->format('M'),
                    'total' => DB::table('applications')
                        ->whereYear('created_at', $date->year)
                        ->whereMonth('created_at', $date->month)
                        ->count(),
                ];
            })->values()->all();

        return [
            'stats' => [
                'students' => DB::table('students')->count(),
                'workers' => DB::table('workers')->count(),
                'applications' => $applicationTotal,
                'pending' => (int) ($applicationStatuses['pending'] ?? 0),
                'under_review' => (int) ($applicationStatuses['under_review'] ?? 0),
                'accepted' => (int) ($applicationStatuses['accepted'] ?? 0),
                'rejected' => (int) ($applicationStatuses['rejected'] ?? 0),
                'departments' => DB::table('departments')->whereNull('deleted_at')->count(),
                'active_departments' => DB::table('departments')
                    ->whereNull('deleted_at')->where('is_active', true)->count(),
                'programmes' => DB::table('programmes')->count(),
                'courses' => DB::table('courses')->count(),
                'results' => $resultTotal,
                'passed' => $passedResults,
                'pass_rate' => $resultTotal > 0
                    ? round(($passedResults / $resultTotal) * 100, 1)
                    : 0,
                'payments' => array_sum($paymentStatuses),
                'paid_amount' => (float) DB::table('payments')
                    ->where('status', 'completed')->sum('amount'),
                'completed_payments' => (int) ($paymentStatuses['completed'] ?? 0),
                'pending_payments' => (int) ($paymentStatuses['pending'] ?? 0),
            ],
            'applicationStatuses' => $applicationStatuses,
            'resultStatuses' => $resultStatuses,
            'paymentStatuses' => $paymentStatuses,
            'monthlyApplications' => $monthlyApplications,
            'activeAcademicYear' => DB::table('academic_years')
                ->where('is_active', true)->value('year'),
            'activeSemester' => DB::table('semesters')
                ->where('is_active', true)->value('name'),
        ];
    }

    private function adminData(): array
    {
        return [
            'stats' => [
                'students' => $this->count(Student::class),
                'workers' => $this->count(Worker::class),
                'courses' => $this->count(Course::class),
                'applications' => $this->count(Application::class),
                'departments' => $this->count(Department::class),
                'programmes' => $this->count(Programme::class),
                'users' => $this->count(User::class),
                'pending' => rescue(fn () => Application::where('status', 'pending')->count(), 0, false),
            ],
            'applicationsByMonth' => $this->applicationsByMonth(),
            'recentApplications' => rescue(fn () => Application::latest()->take(6)->get(), collect(), false),
            'topDepartments' => rescue(
                fn () => Department::withCount('students')->orderByDesc('students_count')->take(5)->get(),
                collect(),
                false
            ),
        ];
    }

    private function admissionData(): array
    {
        $byStatus = rescue(
            fn () => Application::selectRaw('status, count(*) as total')
                ->groupBy('status')->pluck('total', 'status'),
            collect(),
            false
        );

        return [
            'appStats' => [
                'total' => (int) $byStatus->sum(),
                'pending' => (int) ($byStatus['pending'] ?? 0),
                'approved' => (int) ($byStatus['approved'] ?? 0),
                'rejected' => (int) ($byStatus['rejected'] ?? 0),
                'today' => rescue(fn () => Application::whereDate('created_at', today())->count(), 0, false),
            ],
            'pendingApplications' => rescue(
                fn () => Application::where('status', 'pending')->oldest()->take(8)->get(),
                collect(),
                false
            ),
            'applicationsByMonth' => $this->applicationsByMonth(),
        ];
    }

    private function applicantData($user): array
    {
        return [
            'application' => rescue(
                fn () => Application::where('email', $user->email)->latest()->first(),
                null,
                false
            ),
        ];
    }

    private function count(string $model): int
    {
        return class_exists($model)
            ? rescue(fn () => $model::count(), 0, false)
            : 0;
    }

    private function applicationsByMonth(): array
    {
        $months = collect(range(5, 0))->mapWithKeys(fn ($i) => [
            now()->startOfMonth()->subMonths($i)->format('Y-m') => 0,
        ]);

        $counts = rescue(
            fn () => Application::where('created_at', '>=', now()->startOfMonth()->subMonths(5))
                ->get(['created_at'])
                ->groupBy(fn ($a) => $a->created_at->format('Y-m'))
                ->map->count(),
            collect(),
            false
        );

        return $months->merge($counts)
            ->mapWithKeys(fn ($total, $ym) => [
                Carbon::createFromFormat('Y-m', $ym)->format('M') => $total,
            ])
            ->all();
    }
}