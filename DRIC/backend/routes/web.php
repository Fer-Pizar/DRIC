<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\PasswordRecoveryController;
use Illuminate\Support\Facades\Route;

Route::get('/admin/error-preview/{status}', function (string $status) {
    abort_unless(app()->environment('local'), 404);
    return response()->view('errors.'.$status, [], (int) $status);
})->whereIn('status', ['403', '404', '419']);

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('admin.dashboard')
        : redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/admin/login', [AuthController::class, 'create'])->name('login');
    Route::post('/admin/login', [AuthController::class, 'store'])->middleware('throttle:20,1')->name('admin.login.store');
});

Route::get('/admin/password/recover', [PasswordRecoveryController::class, 'create'])->name('admin.password.request');
Route::post('/admin/password/recover', [PasswordRecoveryController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('admin.password.email');

Route::get('/admin/password/reset/{token}', [PasswordRecoveryController::class, 'edit'])
    ->name('admin.password.reset');
Route::post('/admin/password/reset', [PasswordRecoveryController::class, 'update'])
    ->middleware('throttle:5,1')
    ->name('admin.password.update');

Route::post('/admin/logout', [AuthController::class, 'destroy'])
    ->middleware('auth')
    ->name('admin.logout');
