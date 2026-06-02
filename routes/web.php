<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\IpcrFormController;
use App\Http\Middleware\RoleMiddleware;

/*
|--------------------------------------------------------------------------
| AUTH ROUTES
|--------------------------------------------------------------------------
*/

// LOGIN
Route::get('/', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

// REGISTER (FIXED)
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']); // ✅ THIS WAS MISSING

/*
|--------------------------------------------------------------------------
| DASHBOARDS - PROTECTED BY ROLE MIDDLEWARE
|--------------------------------------------------------------------------
*/

Route::get('/admin/dashboard', [DashboardController::class, 'admin'])
    ->name('admin.dashboard')
    ->middleware(RoleMiddleware::class.':admin');

Route::get('/faculty/dashboard', [DashboardController::class, 'faculty'])
    ->name('faculty.dashboard')
    ->middleware(RoleMiddleware::class.':faculty');

Route::get('/dean/dashboard', [DashboardController::class, 'dean'])
    ->name('dean.dashboard')
    ->middleware(RoleMiddleware::class.':dean');

Route::get('/director/dashboard', [DashboardController::class, 'director'])
    ->name('director.dashboard')
    ->middleware(RoleMiddleware::class.':director');

Route::get('/evaluator/dashboard', [DashboardController::class, 'evaluator'])
    ->name('evaluator.dashboard')
    ->middleware(RoleMiddleware::class.':evaluator');

Route::get('/head/dashboard', [DashboardController::class, 'head'])
    ->name('head.dashboard')
    ->middleware(RoleMiddleware::class.':head');

Route::get('/hr/dashboard', [DashboardController::class, 'hr'])
    ->name('hr.dashboard')
    ->middleware(RoleMiddleware::class.':hr');

Route::get('/staff/dashboard', [DashboardController::class, 'staff'])
    ->name('staff.dashboard')
    ->middleware(RoleMiddleware::class.':staff');

Route::get('/vp/dashboard', [DashboardController::class, 'vp'])
    ->name('vp.dashboard')
    ->middleware(RoleMiddleware::class.':vp');

Route::get('/president/dashboard', [DashboardController::class, 'president'])
    ->name('president.dashboard')
    ->middleware(RoleMiddleware::class.':president');

Route::get('/it/dashboard', [DashboardController::class, 'it'])
    ->name('it.dashboard')
    ->middleware(RoleMiddleware::class.':it');

Route::get('/admin/ipcr', [IpcrFormController::class, 'adminIndex'])
    ->name('admin.ipcr.index')
    ->middleware(RoleMiddleware::class.':admin');

Route::get('/faculty/ipcr', [IpcrFormController::class, 'facultyIndex'])
    ->name('faculty.ipcr.index')
    ->middleware(RoleMiddleware::class.':faculty');

Route::get('/faculty/ipcr/create', [IpcrFormController::class, 'facultyCreate'])
    ->name('faculty.ipcr.create')
    ->middleware(RoleMiddleware::class.':faculty');

Route::post('/faculty/ipcr', [IpcrFormController::class, 'facultyStore'])
    ->name('faculty.ipcr.store')
    ->middleware(RoleMiddleware::class.':faculty');

Route::get('/faculty/ipcr/{form}/edit', [IpcrFormController::class, 'facultyEdit'])
    ->name('faculty.ipcr.edit')
    ->middleware(RoleMiddleware::class.':faculty');

Route::put('/faculty/ipcr/{form}', [IpcrFormController::class, 'facultyUpdate'])
    ->name('faculty.ipcr.update')
    ->middleware(RoleMiddleware::class.':faculty');

Route::get('/faculty/ipcr/{form}', [IpcrFormController::class, 'facultyShow'])
    ->name('faculty.ipcr.show')
    ->middleware(RoleMiddleware::class.':faculty');

Route::get('/faculty/ipcr/{form}/export', [IpcrFormController::class, 'export'])
    ->name('faculty.ipcr.export')
    ->middleware(RoleMiddleware::class.':faculty');

Route::get('/head/ipcr', [IpcrFormController::class, 'headIndex'])
    ->name('head.ipcr.index')
    ->middleware(RoleMiddleware::class.':head');

Route::get('/head/ipcr/{form}/review', [IpcrFormController::class, 'headReview'])
    ->name('head.ipcr.review')
    ->middleware(RoleMiddleware::class.':head');

Route::post('/head/ipcr/{form}/review', [IpcrFormController::class, 'headAction'])
    ->name('head.ipcr.action')
    ->middleware(RoleMiddleware::class.':head');

Route::get('/dean/ipcr', [IpcrFormController::class, 'deanIndex'])
    ->name('dean.ipcr.index')
    ->middleware(RoleMiddleware::class.':dean');

Route::get('/dean/ipcr/{form}/review', [IpcrFormController::class, 'deanReview'])
    ->name('dean.ipcr.review')
    ->middleware(RoleMiddleware::class.':dean');

Route::post('/dean/ipcr/{form}/review', [IpcrFormController::class, 'deanAction'])
    ->name('dean.ipcr.action')
    ->middleware(RoleMiddleware::class.':dean');

Route::get('/dashboard', function () {
    if (!Auth::check()) {
        return redirect()->route('login');
    }

    return match (Auth::user()->role) {
        'admin' => redirect()->route('admin.dashboard'),
        'hr' => redirect()->route('hr.dashboard'),
        'faculty' => redirect()->route('faculty.dashboard'),
        'staff' => redirect()->route('staff.dashboard'),
        'evaluator' => redirect()->route('evaluator.dashboard'),
        'dean' => redirect()->route('dean.dashboard'),
        'director' => redirect()->route('director.dashboard'),
        'head' => redirect()->route('head.dashboard'),
        'vp' => redirect()->route('vp.dashboard'),
        'president' => redirect()->route('president.dashboard'),
        'it' => redirect()->route('it.dashboard'),
        default => abort(403),
    };
})->name('dashboard')->middleware('auth');

/*
|--------------------------------------------------------------------------
| LOGOUT
|--------------------------------------------------------------------------
*/

Route::post('/logout', function () {
    Auth::logout();
    return redirect('/');
})->name('logout');

Route::get('/force-logout', function () {
    Auth::logout();
    return redirect('/login');
});