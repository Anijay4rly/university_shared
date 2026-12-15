<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\UserRoleController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/register', [AuthController::class, 'registerForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Public application route (open to all)
Route::get('/apply', [\App\Http\Controllers\ApplicationController::class, 'create'])->name('apply');
Route::post('/apply', [\App\Http\Controllers\ApplicationController::class, 'store'])->name('apply.store');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    Route::prefix('users')->name('users.')->group(function () {
        Route::get('/', [\App\Http\Controllers\UsersController::class, 'index'])->name('index');
        Route::get('/create', [\App\Http\Controllers\UsersController::class, 'create'])->name('create');
        Route::post('/', [\App\Http\Controllers\UsersController::class, 'store'])->name('store');
        Route::get('/{user}', [\App\Http\Controllers\UsersController::class, 'show'])->name('show');
        Route::get('/{user}/edit', [\App\Http\Controllers\UsersController::class, 'edit'])->name('edit');
        Route::put('/{user}', [\App\Http\Controllers\UsersController::class, 'update'])->name('update');
        Route::delete('/{user}', [\App\Http\Controllers\UsersController::class, 'destroy'])->name('destroy');
    });

    Route::prefix('roles')->name('roles.')->group(function () {
        Route::get('/', [RoleController::class, 'index'])->name('index');
        Route::get('/create', [RoleController::class, 'create'])->name('create');
        Route::post('/', [RoleController::class, 'store'])->name('store');
        Route::get('/{role}', [RoleController::class, 'show'])->name('show');
        Route::get('/{role}/edit', [RoleController::class, 'edit'])->name('edit');
        Route::put('/{role}', [RoleController::class, 'update'])->name('update');
        Route::delete('/{role}', [RoleController::class, 'destroy'])->name('destroy');
    });

    Route::prefix('permissions')->name('permissions.')->group(function () {
        Route::get('/', [PermissionController::class, 'index'])->name('index');
        Route::get('/create', [PermissionController::class, 'create'])->name('create');
        Route::post('/', [PermissionController::class, 'store'])->name('store');
        Route::get('/{permission}', [PermissionController::class, 'show'])->name('show');
        Route::get('/{permission}/edit', [PermissionController::class, 'edit'])->name('edit');
        Route::put('/{permission}', [PermissionController::class, 'update'])->name('update');
        Route::delete('/{permission}', [PermissionController::class, 'destroy'])->name('destroy');
    });

    Route::prefix('user-roles')->name('user-roles.')->group(function () {
        Route::get('/', [UserRoleController::class, 'index'])->name('index');
        Route::get('/create', [UserRoleController::class, 'create'])->name('create');
        Route::post('/', [UserRoleController::class, 'store'])->name('store');
        Route::get('/{userRole}', [UserRoleController::class, 'show'])->name('show');
        Route::get('/{userRole}/edit', [UserRoleController::class, 'edit'])->name('edit');
        Route::put('/{userRole}', [UserRoleController::class, 'update'])->name('update');
        Route::delete('/{userRole}', [UserRoleController::class, 'destroy'])->name('destroy');
    });

    Route::prefix('students')->name('students.')->group(function () {
        Route::get('/', [\App\Http\Controllers\StudentController::class, 'index'])->name('index');
        Route::get('/create', [\App\Http\Controllers\StudentController::class, 'create'])->name('create');
        Route::post('/', [\App\Http\Controllers\StudentController::class, 'store'])->name('store');
        Route::get('/{student}', [\App\Http\Controllers\StudentController::class, 'show'])->name('show');
        Route::get('/{student}/edit', [\App\Http\Controllers\StudentController::class, 'edit'])->name('edit');
        Route::put('/{student}', [\App\Http\Controllers\StudentController::class, 'update'])->name('update');
        Route::delete('/{student}', [\App\Http\Controllers\StudentController::class, 'destroy'])->name('destroy');
    });

    Route::prefix('workers')->name('workers.')->group(function () {
        Route::get('/', [\App\Http\Controllers\WorkerController::class, 'index'])->name('index');
        Route::get('/create', [\App\Http\Controllers\WorkerController::class, 'create'])->name('create');
        Route::post('/', [\App\Http\Controllers\WorkerController::class, 'store'])->name('store');
        Route::get('/{worker}', [\App\Http\Controllers\WorkerController::class, 'show'])->name('show');
        Route::get('/{worker}/edit', [\App\Http\Controllers\WorkerController::class, 'edit'])->name('edit');
        Route::put('/{worker}', [\App\Http\Controllers\WorkerController::class, 'update'])->name('update');
        Route::delete('/{worker}', [\App\Http\Controllers\WorkerController::class, 'destroy'])->name('destroy');
    });

    Route::prefix('results')->name('results.')->group(function () {
        Route::get('/', [\App\Http\Controllers\ResultController::class, 'index'])->name('index');
        Route::get('/create', [\App\Http\Controllers\ResultController::class, 'create'])->name('create');
        Route::post('/', [\App\Http\Controllers\ResultController::class, 'store'])->name('store');
        Route::post('/fetch', [\App\Http\Controllers\ResultController::class, 'fetchFromEndpoint'])->name('fetch');
        Route::get('/{result}', [\App\Http\Controllers\ResultController::class, 'show'])->name('show');
        Route::get('/{result}/edit', [\App\Http\Controllers\ResultController::class, 'edit'])->name('edit');
        Route::put('/{result}', [\App\Http\Controllers\ResultController::class, 'update'])->name('update');
        Route::delete('/{result}', [\App\Http\Controllers\ResultController::class, 'destroy'])->name('destroy');
    });

    Route::prefix('departments')->name('departments.')->group(function () {
        Route::get('/', [\App\Http\Controllers\DepartmentController::class, 'index'])->name('index');
        Route::get('/create', [\App\Http\Controllers\DepartmentController::class, 'create'])->name('create');
        Route::post('/', [\App\Http\Controllers\DepartmentController::class, 'store'])->name('store');
        Route::get('/{department}', [\App\Http\Controllers\DepartmentController::class, 'show'])->name('show');
        Route::get('/{department}/edit', [\App\Http\Controllers\DepartmentController::class, 'edit'])->name('edit');
        Route::put('/{department}', [\App\Http\Controllers\DepartmentController::class, 'update'])->name('update');
        Route::delete('/{department}', [\App\Http\Controllers\DepartmentController::class, 'destroy'])->name('destroy');
    });

    Route::prefix('programmes')->name('programmes.')->group(function () {
        Route::get('/', [\App\Http\Controllers\ProgrammeController::class, 'index'])->name('index');
        Route::get('/create', [\App\Http\Controllers\ProgrammeController::class, 'create'])->name('create');
        Route::post('/', [\App\Http\Controllers\ProgrammeController::class, 'store'])->name('store');
        Route::get('/{programme}', [\App\Http\Controllers\ProgrammeController::class, 'show'])->name('show');
        Route::get('/{programme}/edit', [\App\Http\Controllers\ProgrammeController::class, 'edit'])->name('edit');
        Route::put('/{programme}', [\App\Http\Controllers\ProgrammeController::class, 'update'])->name('update');
        Route::delete('/{programme}', [\App\Http\Controllers\ProgrammeController::class, 'destroy'])->name('destroy');
    });

    Route::prefix('courses')->name('courses.')->group(function () {
        Route::get('/', [\App\Http\Controllers\CourseController::class, 'index'])->name('index');
        Route::get('/create', [\App\Http\Controllers\CourseController::class, 'create'])->name('create');
        Route::post('/', [\App\Http\Controllers\CourseController::class, 'store'])->name('store');
        Route::get('/{course}', [\App\Http\Controllers\CourseController::class, 'show'])->name('show');
        Route::get('/{course}/edit', [\App\Http\Controllers\CourseController::class, 'edit'])->name('edit');
        Route::put('/{course}', [\App\Http\Controllers\CourseController::class, 'update'])->name('update');
        Route::delete('/{course}', [\App\Http\Controllers\CourseController::class, 'destroy'])->name('destroy');
    });

    // Grade management
    Route::prefix('grades')->name('grades.')->group(function () {
        Route::get('/', [\App\Http\Controllers\GradeController::class, 'index'])->name('index');
        Route::get('/create', [\App\Http\Controllers\GradeController::class, 'create'])->name('create');
        Route::post('/', [\App\Http\Controllers\GradeController::class, 'store'])->name('store');
        Route::get('/{grade}', [\App\Http\Controllers\GradeController::class, 'show'])->name('show');
        Route::get('/{grade}/edit', [\App\Http\Controllers\GradeController::class, 'edit'])->name('edit');
        Route::put('/{grade}', [\App\Http\Controllers\GradeController::class, 'update'])->name('update');
        Route::delete('/{grade}', [\App\Http\Controllers\GradeController::class, 'destroy'])->name('destroy');
    });

    // Education level management (NTA 4, 5, 6, 7) bound to grades
    Route::prefix('education-levels')->name('education-levels.')->group(function () {
        Route::get('/', [\App\Http\Controllers\EducationLevelController::class, 'index'])->name('index');
        Route::get('/create', [\App\Http\Controllers\EducationLevelController::class, 'create'])->name('create');
        Route::post('/', [\App\Http\Controllers\EducationLevelController::class, 'store'])->name('store');
        Route::get('/{level}', [\App\Http\Controllers\EducationLevelController::class, 'show'])->name('show');
        Route::get('/{level}/edit', [\App\Http\Controllers\EducationLevelController::class, 'edit'])->name('edit');
        Route::put('/{level}', [\App\Http\Controllers\EducationLevelController::class, 'update'])->name('update');
        Route::delete('/{level}', [\App\Http\Controllers\EducationLevelController::class, 'destroy'])->name('destroy');
    });

    // Academic year management
    Route::prefix('academic-years')->name('academic-years.')->group(function () {
        Route::get('/', [\App\Http\Controllers\AcademicYearController::class, 'index'])->name('index');
        Route::get('/create', [\App\Http\Controllers\AcademicYearController::class, 'create'])->name('create');
        Route::post('/', [\App\Http\Controllers\AcademicYearController::class, 'store'])->name('store');
        Route::get('/{year}', [\App\Http\Controllers\AcademicYearController::class, 'show'])->name('show');
        Route::get('/{year}/edit', [\App\Http\Controllers\AcademicYearController::class, 'edit'])->name('edit');
        Route::put('/{year}', [\App\Http\Controllers\AcademicYearController::class, 'update'])->name('update');
        Route::delete('/{year}', [\App\Http\Controllers\AcademicYearController::class, 'destroy'])->name('destroy');
        Route::post('/{year}/activate', [\App\Http\Controllers\AcademicYearController::class, 'activate'])->name('activate');
    });

    // Semester management
    Route::prefix('semesters')->name('semesters.')->group(function () {
        Route::get('/', [\App\Http\Controllers\SemesterController::class, 'index'])->name('index');
        Route::get('/create', [\App\Http\Controllers\SemesterController::class, 'create'])->name('create');
        Route::post('/', [\App\Http\Controllers\SemesterController::class, 'store'])->name('store');
        Route::get('/{semester}', [\App\Http\Controllers\SemesterController::class, 'show'])->name('show');
        Route::get('/{semester}/edit', [\App\Http\Controllers\SemesterController::class, 'edit'])->name('edit');
        Route::put('/{semester}', [\App\Http\Controllers\SemesterController::class, 'update'])->name('update');
        Route::delete('/{semester}', [\App\Http\Controllers\SemesterController::class, 'destroy'])->name('destroy');
    });

    // Admin application management (auth required)
    Route::prefix('applications')->name('applications.')->group(function () {
        Route::get('/', [\App\Http\Controllers\ApplicationController::class, 'index'])->name('index');
        Route::get('/me', [\App\Http\Controllers\ApplicationController::class, 'me'])->name('me');
        Route::get('/{application}', [\App\Http\Controllers\ApplicationController::class, 'show'])->name('show');
        Route::get('/{application}/download-document', [\App\Http\Controllers\ApplicationController::class, 'downloadDocument'])->name('download-document');
        Route::put('/{application}/status', [\App\Http\Controllers\ApplicationController::class, 'updateStatus'])->name('status');
        Route::post('/{application}/convert-to-student', [\App\Http\Controllers\ApplicationController::class, 'convertToStudent'])->name('convert-to-student');
        Route::get('/{application}/registration', [\App\Http\Controllers\ApplicationController::class, 'studentRegistration'])->name('student-registration');
        Route::get('/{application}/student-details', [\App\Http\Controllers\ApplicationController::class, 'studentDetails'])->name('student-details');
        Route::delete('/{application}', [\App\Http\Controllers\ApplicationController::class, 'destroy'])->name('destroy');
    });

    // Integration management (auth required)
    Route::prefix('integrations')->name('integrations.')->group(function () {
        Route::get('/', [\App\Http\Controllers\IntegrationController::class, 'index'])->name('index');
        Route::get('/create', [\App\Http\Controllers\IntegrationController::class, 'create'])->name('create');
        Route::post('/', [\App\Http\Controllers\IntegrationController::class, 'store'])->name('store');
        Route::get('/{integration}', [\App\Http\Controllers\IntegrationController::class, 'show'])->name('show');
        Route::get('/{integration}/edit', [\App\Http\Controllers\IntegrationController::class, 'edit'])->name('edit');
        Route::put('/{integration}', [\App\Http\Controllers\IntegrationController::class, 'update'])->name('update');
        Route::delete('/{integration}', [\App\Http\Controllers\IntegrationController::class, 'destroy'])->name('destroy');
        Route::post('/{integration}/control-number', [\App\Http\Controllers\IntegrationController::class, 'generateControlNumber'])->name('control-number');
        Route::post('/{integration}/test', [\App\Http\Controllers\IntegrationController::class, 'testConnection'])->name('test');
    });

    // Fee structure management (auth required)
    Route::prefix('fee-structures')->name('fee-structures.')->group(function () {
        Route::get('/', [\App\Http\Controllers\FeeStructureController::class, 'index'])->name('index');
        Route::get('/create', [\App\Http\Controllers\FeeStructureController::class, 'create'])->name('create');
        Route::post('/', [\App\Http\Controllers\FeeStructureController::class, 'store'])->name('store');
        Route::get('/{feeStructure}', [\App\Http\Controllers\FeeStructureController::class, 'show'])->name('show');
        Route::get('/{feeStructure}/edit', [\App\Http\Controllers\FeeStructureController::class, 'edit'])->name('edit');
        Route::put('/{feeStructure}', [\App\Http\Controllers\FeeStructureController::class, 'update'])->name('update');
        Route::delete('/{feeStructure}', [\App\Http\Controllers\FeeStructureController::class, 'destroy'])->name('destroy');
    });

    // SaaS packages (auth required)
    Route::prefix('packages')->name('packages.')->group(function () {
        Route::get('/', [\App\Http\Controllers\PackageController::class, 'index'])->name('index');
        Route::get('/create', [\App\Http\Controllers\PackageController::class, 'create'])->name('create');
        Route::post('/', [\App\Http\Controllers\PackageController::class, 'store'])->name('store');
        Route::get('/{package}', [\App\Http\Controllers\PackageController::class, 'show'])->name('show');
        Route::get('/{package}/edit', [\App\Http\Controllers\PackageController::class, 'edit'])->name('edit');
        Route::put('/{package}', [\App\Http\Controllers\PackageController::class, 'update'])->name('update');
        Route::delete('/{package}', [\App\Http\Controllers\PackageController::class, 'destroy'])->name('destroy');
    });

    // SaaS subscriptions + subscription payments (auth required)
    Route::prefix('subscriptions')->name('subscriptions.')->group(function () {
        Route::get('/', [\App\Http\Controllers\SubscriptionController::class, 'index'])->name('index');
        Route::get('/create', [\App\Http\Controllers\SubscriptionController::class, 'create'])->name('create');
        Route::post('/', [\App\Http\Controllers\SubscriptionController::class, 'store'])->name('store');
        Route::get('/{subscription}', [\App\Http\Controllers\SubscriptionController::class, 'show'])->name('show');
        Route::get('/{subscription}/edit', [\App\Http\Controllers\SubscriptionController::class, 'edit'])->name('edit');
        Route::put('/{subscription}', [\App\Http\Controllers\SubscriptionController::class, 'update'])->name('update');
        Route::delete('/{subscription}', [\App\Http\Controllers\SubscriptionController::class, 'destroy'])->name('destroy');
        Route::post('/{subscription}/payments', [\App\Http\Controllers\SubscriptionPaymentController::class, 'store'])->name('payments.store');
        Route::post('/{subscription}/payments/{payment}/complete', [\App\Http\Controllers\SubscriptionPaymentController::class, 'complete'])->name('payments.complete');
        Route::delete('/{subscription}/payments/{payment}', [\App\Http\Controllers\SubscriptionPaymentController::class, 'destroy'])->name('payments.destroy');
    });

    // Payments (auth required)
    Route::prefix('payments')->name('payments.')->group(function () {
        Route::get('/', [\App\Http\Controllers\PaymentController::class, 'index'])->name('index');
        Route::get('/create', [\App\Http\Controllers\PaymentController::class, 'create'])->name('create');
        Route::post('/', [\App\Http\Controllers\PaymentController::class, 'store'])->name('store');
        Route::get('/{payment}', [\App\Http\Controllers\PaymentController::class, 'show'])->name('show');
        Route::post('/{payment}/complete', [\App\Http\Controllers\PaymentController::class, 'complete'])->name('complete');
    });
});
