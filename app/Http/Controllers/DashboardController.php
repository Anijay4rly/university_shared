<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Permission;
use App\Models\Role;
use App\Models\Student;
use App\Models\User;
use App\Models\UserRole;
use App\Models\Worker;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $userRole = $user ? $user->roles()->first() : null;
        $roleName = $userRole ? $userRole->name : null;

        $stats = [
            'users' => User::count(),
            'roles' => Role::count(),
            'permissions' => Permission::count(),
            'user_roles' => UserRole::count(),
            'students' => Student::count(),
            'workers' => Worker::count(),
            'results' => \App\Models\Result::count(),
            'applications' => Application::count(),
            'applications_pending' => Application::where('status', 'pending')->count(),
            'applications_accepted' => Application::where('status', 'accepted')->count(),
            'applications_rejected' => Application::where('status', 'rejected')->count(),
        ];

        // My applications for applicants/students
        $myApplications = null;
        $academicInfo = null;
        if ($user && in_array($roleName, ['Student', 'Applicant'])) {
            $myApplications = Application::where('user_id', $user->id)->latest()->get();

            $student = Student::where('user_id', $user->id)->first();
            if ($student) {
                $academicInfo = [
                    'student' => $student,
                    'results' => $student->results()->latest()->take(10)->get(),
                    'programmes' => \App\Models\Programme::count(),
                    'courses' => \App\Models\Course::count(),
                ];
            } else {
                $academicInfo = [
                    'student' => null,
                    'results' => collect(),
                    'programmes' => \App\Models\Programme::count(),
                    'courses' => \App\Models\Course::count(),
                ];
            }
        }

        return view('dashboard', compact('stats', 'userRole', 'roleName', 'myApplications'));
    }
}
