<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\Api\AppointmentApiController;
use App\Http\Controllers\Api\ContactApiController;
use App\Http\Controllers\Api\NewsletterApiController;
use App\Http\Controllers\Api\PatientApiController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

// ---------- Public pages ----------
Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/services', [PageController::class, 'services'])->name('services.index');
Route::get('/booking', [PageController::class, 'booking'])->name('booking');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::get('/blog', [PageController::class, 'blog'])->name('blog');
Route::get('/videos', [PageController::class, 'videos'])->name('videos');
Route::get('/patient-portal', [PageController::class, 'portal'])->name('portal');

// The Next app links to /services/{slug} detail pages that never existed (404s).
// Redirecting to /services is the friendlier near-parity behaviour.
Route::redirect('/services/{slug}', '/services');

// ---------- Admin (no auth — demo parity with the Next app) ----------
Route::prefix('admin')->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/patients', [AdminController::class, 'patients'])->name('admin.patients');
    Route::get('/appointments', [AdminController::class, 'appointments'])->name('admin.appointments');
    Route::get('/ivf', [AdminController::class, 'ivf'])->name('admin.ivf');
    Route::get('/settings/permissions', [AdminController::class, 'permissions'])->name('admin.permissions');
});

// ---------- JSON API (web middleware → session/CSRF apply; Alpine sends X-CSRF-TOKEN) ----------
Route::prefix('api')->group(function () {
    Route::get('/appointments', [AppointmentApiController::class, 'index']);
    Route::post('/appointments', [AppointmentApiController::class, 'store']);
    Route::get('/patients', [PatientApiController::class, 'index']);
    Route::post('/patients', [PatientApiController::class, 'store']);
    Route::post('/contact', [ContactApiController::class, 'store']);
    Route::post('/newsletter', [NewsletterApiController::class, 'store']);
    Route::get('/health', function () {
        try {
            DB::select('select 1');

            return response()->json(['ok' => true]);
        } catch (\Throwable) {
            return response()->json(['ok' => false], 500);
        }
    });
});
