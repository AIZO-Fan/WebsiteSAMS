<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Import Controllers
|--------------------------------------------------------------------------
*/
use App\Http\Controllers\UserController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\GradeController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\StashStockController;
use App\Http\Controllers\StashLogController;
use App\Http\Controllers\SalaryController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\PermitController;
use App\Http\Controllers\ResignationController;
use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\AuthController;

use App\Models\Salary;
use App\Models\Permit;
use App\Models\Resignation;
use App\Models\User;

/*
|--------------------------------------------------------------------------
| Public Routes (NO LOGIN REQUIRED)
|--------------------------------------------------------------------------
*/

// Redirect root ke login
Route::get('/', function () {
    return redirect('/login');
});

// LOGIN
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

// LOGOUT
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


/*
|--------------------------------------------------------------------------
| Protected Routes (LOGIN REQUIRED)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {

    // 🔥 BULK DELETE HARUS DI ATAS
    Route::delete('/grades/bulk-delete', [GradeController::class, 'bulkDelete'])
        ->name('grades.bulkDelete');

    // 🔥 HANYA SEKALI
    Route::resource('grades', GradeController::class);

    // dashboard
    Route::get('/dashboard', function () {
        return view('dashboard', [
            'totalUsers' => User::count(),
            'totalSalary' => Salary::sum('amount'),
            'pendingPermits' => Permit::where('status', 'pending')->count(),
            'pendingResignations' => Resignation::where('status', 'pending')->count(),

            'weeklyUsers' => User::where('created_at', '>=', now()->subDays(7))->count(),
            'weeklySalary' => Salary::where('created_at', '>=', now()->subDays(7))->sum('amount'),
            'approvedPermits' => Permit::where('status', 'approved')->count(),
            'approvedResignations' => Resignation::where('status', 'approved')->count(),
        ]);
    })->name('dashboard');

    Route::resource('users', UserController::class);
    Route::resource('employees', EmployeeController::class);

    Route::resource('items', ItemController::class);
    Route::resource('stash-stocks', StashStockController::class)->only(['index', 'show']);
    Route::resource('stash-logs', StashLogController::class);
    Route::resource('salaries', SalaryController::class);
    Route::resource('reports', ReportController::class);
    Route::resource('permits', PermitController::class);
    Route::resource('resignations', ResignationController::class);
    Route::resource('activity-logs', ActivityLogController::class)->only(['index', 'show']);

    Route::prefix('accounts')->group(function () {

    Route::get('/chiefs', [UserController::class, 'chiefs'])
        ->name('accounts.chiefs');

    Route::get('/employees', [UserController::class, 'employees'])
        ->name('accounts.employees');

    Route::get('/stash/deposit', [StashLogController::class, 'deposit'])
    ->name('stash.deposit');

    Route::get('/stash/withdraw', [StashLogController::class, 'withdraw'])
    ->name('stash.withdraw');

    Route::get('/stash/deposit', [StashLogController::class, 'deposit'])->name('stash.deposit');
Route::get('/stash/withdraw', [StashLogController::class, 'withdraw'])->name('stash.withdraw');

Route::post('/stash/store', [StashLogController::class, 'store'])->name('stash.store');

Route::delete('/stash/{stashLog}', [StashLogController::class, 'destroy'])->name('stash.destroy');

});
});
