<?php

use App\Http\Controllers\InternshipApplicationController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return redirect()->route('login');
})->name('home');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', function () {
        return auth()->user()->role === 'admin'
            ? redirect()->route('admin.dashboard')
            : redirect()->route('internship.index');
    })->name('dashboard');

    Route::middleware('role:student')->group(function () {
        Route::resource('internship', InternshipApplicationController::class)->except(['show']);
    });

    Route::view('/admin/dashboard', 'admin.dashboard')
        ->middleware('role:admin')
        ->name('admin.dashboard');
});

require __DIR__.'/settings.php';
