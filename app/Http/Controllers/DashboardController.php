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
        ];

        return view('dashboard', compact('stats'));
    }
}
