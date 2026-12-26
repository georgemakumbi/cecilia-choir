<?php

use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AuthenticatedSessionController;
use App\Http\Controllers\ContactMessageController;
use App\Http\Controllers\PublicSiteController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicSiteController::class, 'home'])->name('home');
Route::get('/about', [PublicSiteController::class, 'about'])->name('about');
Route::get('/music', [PublicSiteController::class, 'music'])->name('music.index');
Route::get('/videos', [PublicSiteController::class, 'videos'])->name('videos.index');
Route::get('/events', [PublicSiteController::class, 'events'])->name('events.index');
Route::get('/announcements', [PublicSiteController::class, 'announcements'])->name('announcements.index');
Route::get('/gallery', [PublicSiteController::class, 'galleries'])->name('galleries.index');
Route::get('/contact', [PublicSiteController::class, 'contact'])->name('contact.create');
Route::post('/contact', [ContactMessageController::class, 'store'])
    ->middleware('throttle:public-contact')
    ->name('contact.store');

Route::prefix('admin')->name('admin.')->group(function (): void {
    Route::middleware('guest')->group(function (): void {
        Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
        Route::post('/login', [AuthenticatedSessionController::class, 'store'])
            ->middleware('throttle:admin-login')
            ->name('login.store');
    });

    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
        ->middleware('auth')
        ->name('logout');

    Route::get('/', AdminDashboardController::class)
        ->middleware([
            'auth',
            'active.admin',
            'role:Super Administrator|Choir Administrator|Membership Manager|Media Manager|Events Manager',
            'permission:dashboard.view',
        ])
        ->name('dashboard');
});
