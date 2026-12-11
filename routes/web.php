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
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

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

    // Admin application management (auth required)
    Route::prefix('applications')->name('applications.')->group(function () {
        Route::get('/', [\App\Http\Controllers\ApplicationController::class, 'index'])->name('index');
        Route::get('/{application}', [\App\Http\Controllers\ApplicationController::class, 'show'])->name('show');
        Route::put('/{application}/status', [\App\Http\Controllers\ApplicationController::class, 'updateStatus'])->name('status');
        Route::delete('/{application}', [\App\Http\Controllers\ApplicationController::class, 'destroy'])->name('destroy');
    });
});
