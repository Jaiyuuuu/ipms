<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\IpcrFormController;
use App\Http\Controllers\OpcrFormController;
use App\Http\Middleware\RoleMiddleware;

/*
|--------------------------------------------------------------------------
| NOTIFICATIONS
|--------------------------------------------------------------------------
*/
Route::post('/notifications/mark-read', function () {
    auth()->user()->unreadNotifications->markAsRead();
    return back();
})->name('notifications.read')->middleware('auth');

Route::get('/notifications/{id}/click', function ($id) {
    // 1. Find the specific notification and mark it as read
    $notification = auth()->user()->notifications()->findOrFail($id);
    $notification->markAsRead();
    
    // 2. Defensively find the URL (fallback to dashboard if missing)
    $url = $notification->data['url'] ?? $notification->data['action'] ?? $notification->data['link'] ?? url('/dashboard');
    
    // 3. Send the user there
    return redirect($url);
})->name('notifications.click')->middleware('auth');

/*
|--------------------------------------------------------------------------
| AUTHENTICATION
|--------------------------------------------------------------------------
*/
Route::get('/', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', function () { Auth::logout(); return redirect('/'); })->name('logout');
Route::get('/force-logout', function () { Auth::logout(); return redirect('/login'); });

/*
|--------------------------------------------------------------------------
| DASHBOARD ROUTER (Redirects users based on role)
|--------------------------------------------------------------------------
*/
Route::get('/dashboard', function () {
    if (!Auth::check()) return redirect()->route('login');
    return match (Auth::user()->role) {
        'admin' => redirect()->route('admin.dashboard'),
        'hr' => redirect()->route('hr.dashboard'),
        'faculty' => redirect()->route('faculty.dashboard'),
        'staff' => redirect()->route('staff.dashboard'),
        'supervisor' => redirect()->route('supervisor.dashboard'),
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
| ROLE-BASED PIPELINES
|--------------------------------------------------------------------------
*/

// 1. FACULTY (IPCR Only)
Route::middleware(RoleMiddleware::class.':faculty')->group(function () {
    Route::get('/faculty/dashboard', [DashboardController::class, 'faculty'])->name('faculty.dashboard');
    Route::get('/faculty/ipcr', [IpcrFormController::class, 'myForms'])->name('faculty.ipcr.index');
    Route::get('/faculty/ipcr/create', [IpcrFormController::class, 'facultyCreate'])->name('faculty.ipcr.create');
    Route::post('/faculty/ipcr/store', [IpcrFormController::class, 'storeSubmission'])->name('faculty.ipcr.store');
    Route::get('/faculty/ipcr/{form}/show', [IpcrFormController::class, 'facultyShow'])->name('faculty.ipcr.show');
});

// 2. STAFF (IPCR Only)
Route::middleware(RoleMiddleware::class.':staff')->group(function () {
    Route::get('/staff/dashboard', [DashboardController::class, 'staff'])->name('staff.dashboard');
    Route::get('/staff/ipcr', [IpcrFormController::class, 'myForms'])->name('staff.ipcr.index');
    Route::get('/staff/ipcr/create', [IpcrFormController::class, 'facultyCreate'])->name('staff.ipcr.create');
    Route::post('/staff/ipcr/store', [IpcrFormController::class, 'storeSubmission'])->name('staff.ipcr.store');
    Route::get('/staff/ipcr/{form}/show', [IpcrFormController::class, 'facultyShow'])->name('staff.ipcr.show');
});

// 3. SUPERVISOR (Dual: IPCR & OPCR)
Route::middleware(RoleMiddleware::class.':supervisor')->group(function () {
    Route::get('/supervisor/dashboard', [DashboardController::class, 'supervisor'])->name('supervisor.dashboard');
    Route::get('/supervisor/ipcr', [IpcrFormController::class, 'myForms'])->name('supervisor.ipcr.my_forms');
    Route::get('/supervisor/ipcr/create', [IpcrFormController::class, 'facultyCreate'])->name('supervisor.ipcr.create');
    Route::post('/supervisor/ipcr/store', [IpcrFormController::class, 'storeSubmission'])->name('supervisor.ipcr.store');
    Route::get('/supervisor/ipcr/{form}/show', [IpcrFormController::class, 'supervisorShow'])->name('supervisor.ipcr.show');
    Route::get('/supervisor/opcr/my-forms', [OpcrFormController::class, 'myForms'])->name('supervisor.opcr.my_forms');
    Route::get('/supervisor/opcr/create', [OpcrFormController::class, 'create'])->name('supervisor.opcr.create');
    Route::post('/supervisor/opcr/store', [OpcrFormController::class, 'store'])->name('supervisor.opcr.store');
    Route::get('/supervisor/ipcr/queue', [IpcrFormController::class, 'supervisorIndex'])->name('supervisor.ipcr.index');
    Route::get('/supervisor/ipcr/{form}/review', [IpcrFormController::class, 'supervisorReview'])->name('supervisor.ipcr.review');
    Route::post('/supervisor/ipcr/{form}/review', [IpcrFormController::class, 'supervisorAction'])->name('supervisor.ipcr.action');
});

// 4. PROGRAM HEAD (OPCR Only + IPCR Rating Queue)
Route::middleware(RoleMiddleware::class.':head')->group(function () {
    Route::get('/head/dashboard', [DashboardController::class, 'head'])->name('head.dashboard');
    Route::get('/head/opcr/my-forms', [OpcrFormController::class, 'myForms'])->name('head.opcr.my_forms');
    Route::get('/head/opcr/create', [OpcrFormController::class, 'create'])->name('head.opcr.create');
    Route::post('/head/opcr/store', [OpcrFormController::class, 'store'])->name('head.opcr.store');
    Route::get('/head/opcr/{form}/show', [OpcrFormController::class, 'show'])->name('head.opcr.show');
    Route::get('/head/ipcr', [IpcrFormController::class, 'headIndex'])->name('head.ipcr.index');
    Route::get('/head/ipcr/{form}/review', [IpcrFormController::class, 'headReview'])->name('head.ipcr.review');
    Route::post('/head/ipcr/{form}/review', [IpcrFormController::class, 'headAction'])->name('head.ipcr.action');
    Route::get('/head/ipcr/{form}/show', [IpcrFormController::class, 'headShow'])->name('head.ipcr.show');
});

// 5. DEAN (OPCR Only + IPCR Endorse + OPCR Rating Queue)
Route::middleware(RoleMiddleware::class.':dean')->group(function () {
    Route::get('/dean/dashboard', [DashboardController::class, 'dean'])->name('dean.dashboard');
    Route::get('/dean/opcr/my-forms', [OpcrFormController::class, 'myForms'])->name('dean.opcr.my_forms');
    Route::get('/dean/opcr/create', [OpcrFormController::class, 'create'])->name('dean.opcr.create');
    Route::post('/dean/opcr/store', [OpcrFormController::class, 'store'])->name('dean.opcr.store');
    Route::get('/dean/opcr/{form}/show', [OpcrFormController::class, 'show'])->name('dean.opcr.show');
    Route::get('/dean/ipcr', [IpcrFormController::class, 'deanIndex'])->name('dean.ipcr.index');
    Route::get('/dean/ipcr/{form}/review', [IpcrFormController::class, 'deanReview'])->name('dean.ipcr.review');
    Route::post('/dean/ipcr/{form}/review', [IpcrFormController::class, 'deanAction'])->name('dean.ipcr.action');
    Route::get('/dean/opcr/queue', [OpcrFormController::class, 'reviewQueue'])->name('dean.opcr.index');
    Route::get('/dean/opcr/{form}/review', [OpcrFormController::class, 'review'])->name('dean.opcr.review');
    Route::post('/dean/opcr/{form}/review', [OpcrFormController::class, 'submitReview'])->name('dean.opcr.action');
    Route::get('/dean/ipcr/{form}/show', [IpcrFormController::class, 'deanShow'])->name('dean.ipcr.show');
});

// 6. DIRECTOR (OPCR Only + IPCR Endorse + OPCR Rating Queue)
Route::middleware(RoleMiddleware::class.':director')->group(function () {
    Route::get('/director/dashboard', [DashboardController::class, 'director'])->name('director.dashboard');
    Route::get('/director/opcr/my-forms', [OpcrFormController::class, 'myForms'])->name('director.opcr.my_forms');
    Route::get('/director/opcr/create', [OpcrFormController::class, 'create'])->name('director.opcr.create');
    Route::post('/director/opcr/store', [OpcrFormController::class, 'store'])->name('director.opcr.store');
    Route::get('/director/opcr/{form}/show', [OpcrFormController::class, 'show'])->name('director.opcr.show');
    Route::get('/director/ipcr', [IpcrFormController::class, 'directorIndex'])->name('director.ipcr.index');
    Route::get('/director/ipcr/{form}/review', [IpcrFormController::class, 'directorReview'])->name('director.ipcr.review');
    Route::post('/director/ipcr/{form}/review', [IpcrFormController::class, 'directorAction'])->name('director.ipcr.action');
    Route::get('/director/opcr/queue', [OpcrFormController::class, 'reviewQueue'])->name('director.opcr.index');
    Route::get('/director/opcr/{form}/review', [OpcrFormController::class, 'review'])->name('director.opcr.review');
    Route::post('/director/opcr/{form}/review', [OpcrFormController::class, 'submitReview'])->name('director.opcr.action');
});

// 7. VICE PRESIDENT (OPCR Only + OPCR Rating Queue)
Route::middleware(RoleMiddleware::class.':vp')->group(function () {
    Route::get('/vp/dashboard', [DashboardController::class, 'vp'])->name('vp.dashboard');
    Route::get('/vp/opcr/my-forms', [OpcrFormController::class, 'myForms'])->name('vp.opcr.my_forms');
    Route::get('/vp/opcr/create', [OpcrFormController::class, 'create'])->name('vp.opcr.create');
    Route::post('/vp/opcr/store', [OpcrFormController::class, 'store'])->name('vp.opcr.store');
    Route::get('/vp/opcr/{form}/show', [OpcrFormController::class, 'show'])->name('vp.opcr.show');
    Route::get('/vp/opcr/queue', [OpcrFormController::class, 'reviewQueue'])->name('vp.opcr.index');
    Route::get('/vp/opcr/{form}/review', [OpcrFormController::class, 'review'])->name('vp.opcr.review');
    Route::post('/vp/opcr/{form}/review', [OpcrFormController::class, 'submitReview'])->name('vp.opcr.action');
});

// 8. PRESIDENT (OPCR Only + OPCR Rating Queue)
Route::middleware(RoleMiddleware::class.':president')->group(function () {
    Route::get('/president/dashboard', [DashboardController::class, 'president'])->name('president.dashboard');
    Route::get('/president/opcr/my-forms', [OpcrFormController::class, 'myForms'])->name('president.opcr.my_forms');
    Route::get('/president/opcr/create', [OpcrFormController::class, 'create'])->name('president.opcr.create');
    Route::post('/president/opcr/store', [OpcrFormController::class, 'store'])->name('president.opcr.store');
    Route::get('/president/opcr/{form}/show', [OpcrFormController::class, 'show'])->name('president.opcr.show');
    Route::get('/president/opcr/queue', [OpcrFormController::class, 'reviewQueue'])->name('president.opcr.index');
    Route::get('/president/opcr/{form}/review', [OpcrFormController::class, 'review'])->name('president.opcr.review');
    Route::post('/president/opcr/{form}/review', [OpcrFormController::class, 'submitReview'])->name('president.opcr.action');
});

// 9. HR PERSONNEL
Route::middleware(RoleMiddleware::class.':hr')->group(function () {
    Route::get('/hr/dashboard', [DashboardController::class, 'hr'])->name('hr.dashboard');
    Route::get('/hr/ipcr/my-forms', [IpcrFormController::class, 'myForms'])->name('hr.ipcr.my_forms');
    Route::get('/hr/ipcr/create', [IpcrFormController::class, 'facultyCreate'])->name('hr.ipcr.create');
    Route::post('/hr/ipcr/store', [IpcrFormController::class, 'storeSubmission'])->name('hr.ipcr.store');
    Route::get('/hr/ipcr/archives', [IpcrFormController::class, 'hrIndex'])->name('hr.ipcr.index');
    Route::get('/hr/ipcr/{form}/show', [IpcrFormController::class, 'hrShow'])->name('hr.ipcr.show');
});

// 10. IT SUPPORT
Route::middleware(RoleMiddleware::class.':it')->group(function () {
    Route::get('/it/dashboard', [DashboardController::class, 'it'])->name('it.dashboard');
    Route::get('/it/ipcr', [IpcrFormController::class, 'myForms'])->name('it.ipcr.index');
    Route::get('/it/ipcr/create', [IpcrFormController::class, 'facultyCreate'])->name('it.ipcr.create');
    Route::post('/it/ipcr/store', [IpcrFormController::class, 'storeSubmission'])->name('it.ipcr.store');
});

// 11. ADMIN
Route::middleware(RoleMiddleware::class.':admin')->group(function () {
    Route::get('/admin/dashboard', [DashboardController::class, 'admin'])->name('admin.dashboard');
    Route::get('/admin/ipcr', [IpcrFormController::class, 'adminIndex'])->name('admin.ipcr.index');

    Route::get('/admin/templates', function () {
        return view('admin.templates');
    })->name('admin.templates');
});