
<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\InternshipApplicationController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return redirect()->route('login');
})->name('home');

Route::middleware(['auth'])->group(function () {

    // Redirect based on user role
    Route::get('/dashboard', function () {

        $url = auth()->user()->role === 'admin'
            ? route('admin.dashboard')
            : route('internship.index');

        return Inertia::location($url);

    })->name('dashboard');

    // Student routes
    Route::middleware('role:student')->group(function () {

        Route::resource(
            'internship',
            InternshipApplicationController::class
        )->except(['show']);

    });

    // Admin routes
    Route::middleware('role:admin')
        ->prefix('admin')
        ->name('admin.')
        ->group(function () {

            // Pending Applications
            Route::get(
                '/dashboard',
                [AdminController::class, 'dashboard']
            )->name('dashboard');

            // All Applications
            Route::get(
                '/applications',
                [AdminController::class, 'allApplications']
            )->name('all');

            // Approve Application
            Route::patch(
                '/applications/{application}/approve',
                [AdminController::class, 'approve']
            )->name('approve');

            // Reject Application
            Route::patch(
                '/applications/{application}/reject',
                [AdminController::class, 'reject']
            )->name('reject');

            // Approved Application Details
            Route::get(
                '/applications/{application}/approved',
                [AdminController::class, 'approved']
            )->name('approved');

            // Rejected Application Details
            Route::get(
                '/applications/{application}/rejected',
                [AdminController::class, 'rejected']
            )->name('rejected');

        });
});

require __DIR__.'/settings.php';
