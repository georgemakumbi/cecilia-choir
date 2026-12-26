<?php

use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AuditLogController;
use App\Http\Controllers\Admin\AuthenticatedSessionController;
use App\Http\Controllers\Admin\ContentManagementController;
use App\Http\Controllers\Admin\InterviewAssessmentController;
use App\Http\Controllers\Admin\MemberController;
use App\Http\Controllers\Admin\MembershipApplicationController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\ContactMessageController;
use App\Http\Controllers\PublicMembershipApplicationController;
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
Route::view('/privacy', 'public.privacy')->name('privacy');
Route::post('/contact', [ContactMessageController::class, 'store'])
    ->middleware('throttle:public-contact')
    ->name('contact.store');
Route::get('/membership/apply', [PublicMembershipApplicationController::class, 'create'])->name('membership.create');
Route::post('/membership/apply', [PublicMembershipApplicationController::class, 'store'])
    ->middleware('throttle:public-application')
    ->name('membership.store');
Route::get('/membership/received', [PublicMembershipApplicationController::class, 'received'])->name('membership.received');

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

    Route::get('/reports', [ReportController::class, 'index'])
        ->middleware(['auth', 'active.admin', 'permission:reports.view'])
        ->name('reports.index');
    Route::get('/reports/members.csv', [ReportController::class, 'members'])
        ->middleware(['auth', 'active.admin', 'permission:reports.export'])
        ->name('reports.members');
    Route::get('/reports/applications.csv', [ReportController::class, 'applications'])
        ->middleware(['auth', 'active.admin', 'permission:reports.export'])
        ->name('reports.applications');
    Route::get('/audit-log', [AuditLogController::class, 'index'])
        ->middleware(['auth', 'active.admin', 'permission:audit.view'])
        ->name('audit.index');

    Route::get('/membership-applications', [MembershipApplicationController::class, 'index'])
        ->middleware(['auth', 'active.admin', 'permission:applications.view'])
        ->name('membership-applications.index');
    Route::get('/membership-applications/{membershipApplication}', [MembershipApplicationController::class, 'show'])
        ->middleware(['auth', 'active.admin', 'permission:applications.view'])
        ->name('membership-applications.show');
    Route::patch('/membership-applications/{membershipApplication}/review', [MembershipApplicationController::class, 'review'])
        ->middleware(['auth', 'active.admin', 'permission:applications.review'])
        ->name('membership-applications.review');
    Route::post('/membership-applications/{membershipApplication}/interviews', [InterviewAssessmentController::class, 'store'])
        ->middleware(['auth', 'active.admin', 'permission:interviews.manage'])
        ->name('membership-applications.interviews.store');
    Route::post('/interviews/{interviewAssessment}/assessment', [InterviewAssessmentController::class, 'assess'])
        ->middleware(['auth', 'active.admin', 'permission:interviews.manage'])
        ->name('interviews.assess');
    Route::post('/membership-applications/{membershipApplication}/decision', [MembershipApplicationController::class, 'decide'])
        ->middleware(['auth', 'active.admin', 'permission:applications.decide'])
        ->name('membership-applications.decide');
    Route::get('/members', [MemberController::class, 'index'])
        ->middleware(['auth', 'active.admin', 'permission:members.view'])
        ->name('members.index');
    Route::get('/members/{member}', [MemberController::class, 'show'])
        ->middleware(['auth', 'active.admin', 'permission:members.view'])
        ->name('members.show');

    Route::prefix('content')->name('content.')->middleware(['auth', 'active.admin'])->group(function (): void {
        Route::get('/{module}', [ContentManagementController::class, 'index'])->name('index');
        Route::get('/{module}/create', [ContentManagementController::class, 'create'])->name('create');
        Route::post('/{module}', [ContentManagementController::class, 'store'])->name('store');
        Route::get('/{module}/{id}/edit', [ContentManagementController::class, 'edit'])->whereNumber('id')->name('edit');
        Route::put('/{module}/{id}', [ContentManagementController::class, 'update'])->whereNumber('id')->name('update');
        Route::delete('/{module}/{id}', [ContentManagementController::class, 'destroy'])->whereNumber('id')->name('destroy');
        Route::post('/galleries/{id}/images', [ContentManagementController::class, 'storeGalleryImages'])->whereNumber('id')->name('gallery-images.store');
        Route::delete('/gallery-images/{imageId}', [ContentManagementController::class, 'destroyGalleryImage'])->whereNumber('imageId')->name('gallery-images.destroy');
        Route::patch('/gallery-images/{imageId}', [ContentManagementController::class, 'updateGalleryImage'])->whereNumber('imageId')->name('gallery-images.update');
    });
});
