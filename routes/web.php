<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AuthController;

Route::middleware('guest')->group(function () {
    Route::get('/auth/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/auth/login', [AuthController::class, 'login']);
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

Route::middleware(['auth'])->group(function () {

    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('product', ProductController::class)->only(['index', 'show']);
    Route::resource('customer', CustomerController::class);
    Route::resource('transaction', TransactionController::class);
    Route::get('/report', [ReportController::class, 'index'])->name('report.index');

    Route::group([
        'middleware' => function ($request, $next) {
            try {
                if (Auth::user()->role !== 'administrator') {
                    abort(403, 'Unauthorized action.');
                }
            } catch (\Exception $e) {
                abort(403, 'Unauthorized action.');
            }
            return $next($request);
        }
    ], function () {
        Route::resource('user', UserController::class);
        Route::resource('product', ProductController::class)->except(['index', 'show']);
    });
});
