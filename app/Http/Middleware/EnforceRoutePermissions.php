<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnforceRoutePermissions
{
    private const ROUTE_PERMISSIONS = [
        'dashboard' => ['view_dashboard'],

        'users.index' => ['view_users'],
        'users.show' => ['view_users'],
        'users.create' => ['create_users'],
        'users.store' => ['create_users'],
        'users.edit' => ['edit_users'],
        'users.update' => ['edit_users'],
        'users.destroy' => ['delete_users'],

        'roles.index' => ['view_roles'],
        'roles.show' => ['view_roles'],
        'roles.create' => ['create_roles'],
        'roles.store' => ['create_roles'],
        'roles.edit' => ['edit_roles'],
        'roles.update' => ['edit_roles'],
        'roles.destroy' => ['delete_roles'],

        'permissions.index' => ['view_permissions'],
        'permissions.show' => ['view_permissions'],
        'permissions.create' => ['manage_permissions'],
        'permissions.store' => ['manage_permissions'],
        'permissions.edit' => ['manage_permissions'],
        'permissions.update' => ['manage_permissions'],
        'permissions.destroy' => ['manage_permissions'],

        'user-roles.index' => ['view_users'],
        'user-roles.show' => ['view_users'],
        'user-roles.create' => ['assign_roles'],
        'user-roles.store' => ['assign_roles'],
        'user-roles.edit' => ['view_users', 'assign_roles'],
        'user-roles.update' => ['assign_roles'],
        'user-roles.destroy' => ['assign_roles'],

        'students.index' => ['view_students'],
        'students.show' => ['view_students'],
        'students.create' => ['create_students'],
        'students.store' => ['create_students'],
        'students.edit' => ['edit_students'],
        'students.update' => ['edit_students'],
        'students.destroy' => ['delete_students'],

        'workers.index' => ['view_workers'],
        'workers.show' => ['view_workers'],
        'workers.create' => ['create_workers'],
        'workers.store' => ['create_workers'],
        'workers.edit' => ['edit_workers'],
        'workers.update' => ['edit_workers'],
        'workers.destroy' => ['delete_workers'],

        'results.index' => ['view_results'],
        'results.show' => ['view_results'],
        'results.create' => ['enter_results'],
        'results.store' => ['enter_results'],
        'results.edit' => ['edit_results'],
        'results.update' => ['edit_results'],
        'results.destroy' => ['edit_results'],

        'departments.index' => ['view_academic_structure'],
        'departments.show' => ['view_academic_structure'],
        'departments.create' => ['manage_academic_structure'],
        'departments.store' => ['manage_academic_structure'],
        'departments.edit' => ['manage_academic_structure'],
        'departments.update' => ['manage_academic_structure'],
        'departments.destroy' => ['manage_academic_structure'],

        'programmes.index' => ['view_academic_structure'],
        'programmes.show' => ['view_academic_structure'],
        'programmes.create' => ['manage_academic_structure'],
        'programmes.store' => ['manage_academic_structure'],
        'programmes.edit' => ['manage_academic_structure'],
        'programmes.update' => ['manage_academic_structure'],
        'programmes.destroy' => ['manage_academic_structure'],

        'courses.index' => ['view_academic_structure'],
        'courses.show' => ['view_academic_structure'],
        'courses.create' => ['manage_academic_structure'],
        'courses.store' => ['manage_academic_structure'],
        'courses.edit' => ['manage_academic_structure'],
        'courses.update' => ['manage_academic_structure'],
        'courses.destroy' => ['manage_academic_structure'],

        'grades.index' => ['view_academic_structure'],
        'grades.show' => ['view_academic_structure'],
        'grades.create' => ['manage_academic_structure'],
        'grades.store' => ['manage_academic_structure'],
        'grades.edit' => ['manage_academic_structure'],
        'grades.update' => ['manage_academic_structure'],
        'grades.destroy' => ['manage_academic_structure'],

        'education-levels.index' => ['view_academic_structure'],
        'education-levels.show' => ['view_academic_structure'],
        'education-levels.create' => ['manage_academic_structure'],
        'education-levels.store' => ['manage_academic_structure'],
        'education-levels.edit' => ['manage_academic_structure'],
        'education-levels.update' => ['manage_academic_structure'],
        'education-levels.destroy' => ['manage_academic_structure'],

        'academic-years.index' => ['view_academic_calendar'],
        'academic-years.show' => ['view_academic_calendar'],
        'academic-years.create' => ['manage_academic_calendar'],
        'academic-years.store' => ['manage_academic_calendar'],
        'academic-years.edit' => ['manage_academic_calendar'],
        'academic-years.update' => ['manage_academic_calendar'],
        'academic-years.destroy' => ['manage_academic_calendar'],
        'academic-years.activate' => ['manage_academic_calendar'],

        'semesters.index' => ['view_academic_calendar'],
        'semesters.show' => ['view_academic_calendar'],
        'semesters.create' => ['manage_academic_calendar'],
        'semesters.store' => ['manage_academic_calendar'],
        'semesters.edit' => ['manage_academic_calendar'],
        'semesters.update' => ['manage_academic_calendar'],
        'semesters.destroy' => ['manage_academic_calendar'],

        'applications.index' => ['view_applications'],
        'applications.show' => ['view_applications'],
        'applications.status' => ['manage_applications'],
        'applications.destroy' => ['manage_applications'],
        'applications.convert-to-student' => [
            'manage_applications',
            'create_students',
        ],

        'integrations.index' => ['manage_settings'],
        'integrations.create' => ['manage_settings'],
        'integrations.store' => ['manage_settings'],
        'integrations.show' => ['manage_settings'],
        'integrations.edit' => ['manage_settings'],
        'integrations.update' => ['manage_settings'],
        'integrations.destroy' => ['manage_settings'],
        'integrations.control-number' => ['manage_settings'],
        'integrations.test' => ['manage_settings'],

        'payments.index' => ['view_payments'],
        'payments.show' => ['view_payments'],
        'payments.create' => ['record_payments'],
        'payments.store' => ['record_payments'],
        'payments.complete' => ['manage_payments'],

        'settings.edit' => ['manage_settings'],
        'settings.update' => ['manage_settings'],

        'reports.index' => ['view_reports'],
        'activity-logs.index' => ['view_activity_logs'],
    ];

    public function handle(
        Request $request,
        Closure $next
    ): Response {
        $routeName = $request->route()?->getName();
        $permissions = self::ROUTE_PERMISSIONS[$routeName] ?? [];

        $user = $request->user();

        // Ruhusu auth middleware kushughulikia wageni.
        if (!$user) {
            return $next($request);
        }

        foreach ($permissions as $permission) {
            if (!$user->hasPermissionSlug($permission)) {
                abort(403, 'You are not authorized to access this resource.');
            }
        }

        return $next($request);
    }
}