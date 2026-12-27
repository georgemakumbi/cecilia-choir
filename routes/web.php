<?php

use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdministratorController;
use App\Http\Controllers\Admin\AuditLogController;
use App\Http\Controllers\Admin\AuthenticatedSessionController;
use App\Http\Controllers\Admin\ContactMessageController as AdminContactMessageController;
use App\Http\Controllers\Admin\ContentManagementController;
use App\Http\Controllers\Admin\InterviewAssessmentController;
use App\Http\Controllers\Admin\MemberController;
use App\Http\Controllers\Admin\MembershipApplicationController;
use App\Http\Controllers\Admin\PasswordResetController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\ContactMessageController;
use App\Http\Controllers\PublicMembershipApplicationController;
use App\Http\Controllers\PublicSiteController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicSiteController::class, 'home'])->name('home');
Route::get('/about', [PublicSiteController::class, 'about'])->name('about');
Route::get('/music', [PublicSiteController::class, 'music'])->name('music.index');
Route::get('/music/albums/{album:slug}', [PublicSiteController::class, 'album'])->name('music.albums.show');
Route::get('/videos', [PublicSiteController::class, 'videos'])->name('videos.index');
Route::get('/events', [PublicSiteController::class, 'events'])->name('events.index');
Route::get('/events/{event:slug}', [PublicSiteController::class, 'event'])->name('events.show');
Route::get('/announcements', [PublicSiteController::class, 'announcements'])->name('announcements.index');
Route::get('/announcements/{announcement:slug}', [PublicSiteController::class, 'announcement'])->name('announcements.show');
Route::get('/gallery', [PublicSiteController::class, 'galleries'])->name('galleries.index');
Route::get('/gallery/{gallery:slug}', [PublicSiteController::class, 'gallery'])->name('galleries.show');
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
        Route::get('/forgot-password', [PasswordResetController::class, 'create'])->name('password.request');
        Route::post('/forgot-password', [PasswordResetController::class, 'store'])
            ->middleware('throttle:admin-login')
            ->name('password.email');
        Route::get('/reset-password/{token}', [PasswordResetController::class, 'edit'])->name('password.reset');
        Route::post('/reset-password', [PasswordResetController::class, 'update'])
            ->middleware('throttle:admin-login')
            ->name('password.update');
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

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->middleware(['auth', 'active.admin'])
        ->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])
        ->middleware(['auth', 'active.admin'])
        ->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])
        ->middleware(['auth', 'active.admin'])
        ->name('profile.password');

    Route::get('/administrators', [AdministratorController::class, 'index'])
        ->middleware(['auth', 'active.admin', 'permission:admins.manage'])
        ->name('administrators.index');
    Route::get('/administrators/create', [AdministratorController::class, 'create'])
        ->middleware(['auth', 'active.admin', 'permission:admins.manage'])
        ->name('administrators.create');
    Route::post('/administrators', [AdministratorController::class, 'store'])
        ->middleware(['auth', 'active.admin', 'permission:admins.manage'])
        ->name('administrators.store');
    Route::get('/administrators/{administrator}/edit', [AdministratorController::class, 'edit'])
        ->middleware(['auth', 'active.admin', 'permission:admins.manage'])
        ->name('administrators.edit');
    Route::put('/administrators/{administrator}', [AdministratorController::class, 'update'])
        ->middleware(['auth', 'active.admin', 'permission:admins.manage'])
        ->name('administrators.update');
    Route::patch('/administrators/{administrator}/toggle-active', [AdministratorController::class, 'toggleActive'])
        ->middleware(['auth', 'active.admin', 'permission:admins.manage'])
        ->name('administrators.toggle-active');

    Route::get('/settings', [SettingController::class, 'edit'])
        ->middleware(['auth', 'active.admin', 'permission:settings.manage'])
        ->name('settings.edit');
    Route::put('/settings', [SettingController::class, 'update'])
        ->middleware(['auth', 'active.admin', 'permission:settings.manage'])
        ->name('settings.update');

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
    Route::post('/interviews/{interviewAssessment}/cancel', [InterviewAssessmentController::class, 'cancel'])
        ->middleware(['auth', 'active.admin', 'permission:interviews.manage'])
        ->name('interviews.cancel');
    Route::post('/membership-applications/{membershipApplication}/decision', [MembershipApplicationController::class, 'decide'])
        ->middleware(['auth', 'active.admin', 'permission:applications.decide'])
        ->name('membership-applications.decide');

    Route::get('/members', [MemberController::class, 'index'])
        ->middleware(['auth', 'active.admin', 'permission:members.view'])
        ->name('members.index');
    Route::get('/members/create', [MemberController::class, 'create'])
        ->middleware(['auth', 'active.admin', 'permission:members.manage'])
        ->name('members.create');
    Route::post('/members', [MemberController::class, 'store'])
        ->middleware(['auth', 'active.admin', 'permission:members.manage'])
        ->name('members.store');
    Route::get('/members/{member}', [MemberController::class, 'show'])
        ->middleware(['auth', 'active.admin', 'permission:members.view'])
        ->name('members.show');
    Route::get('/members/{member}/edit', [MemberController::class, 'edit'])
        ->middleware(['auth', 'active.admin', 'permission:members.manage'])
        ->name('members.edit');
    Route::put('/members/{member}', [MemberController::class, 'update'])
        ->middleware(['auth', 'active.admin', 'permission:members.manage'])
        ->name('members.update');
    Route::delete('/members/{member}', [MemberController::class, 'destroy'])
        ->middleware(['auth', 'active.admin', 'permission:members.manage'])
        ->name('members.destroy');

    Route::get('/contact-messages', [AdminContactMessageController::class, 'index'])
        ->middleware(['auth', 'active.admin', 'permission:contact_messages.manage'])
        ->name('contact-messages.index');
    Route::get('/contact-messages/{contactMessage}', [AdminContactMessageController::class, 'show'])
        ->middleware(['auth', 'active.admin', 'permission:contact_messages.manage'])
        ->name('contact-messages.show');
    Route::patch('/contact-messages/{contactMessage}/read', [AdminContactMessageController::class, 'toggleRead'])
        ->middleware(['auth', 'active.admin', 'permission:contact_messages.manage'])
        ->name('contact-messages.toggle-read');
    Route::delete('/contact-messages/{contactMessage}', [AdminContactMessageController::class, 'destroy'])
        ->middleware(['auth', 'active.admin', 'permission:contact_messages.manage'])
        ->name('contact-messages.destroy');

    Route::prefix('content')->name('content.')->middleware(['auth', 'active.admin'])->group(function (): void {
        Route::post('/galleries/{id}/images', [ContentManagementController::class, 'storeGalleryImages'])->whereNumber('id')->name('gallery-images.store');
        Route::patch('/gallery-images/{imageId}', [ContentManagementController::class, 'updateGalleryImage'])->whereNumber('imageId')->name('gallery-images.update');
        Route::delete('/gallery-images/{imageId}', [ContentManagementController::class, 'destroyGalleryImage'])->whereNumber('imageId')->name('gallery-images.destroy');
        Route::post('/gallery-images/{imageId}/restore', [ContentManagementController::class, 'restoreGalleryImage'])->whereNumber('imageId')->name('gallery-images.restore');
        Route::delete('/gallery-images/{imageId}/force', [ContentManagementController::class, 'forceDestroyGalleryImage'])->whereNumber('imageId')->name('gallery-images.force-destroy');
        Route::get('/{module}', [ContentManagementController::class, 'index'])->name('index');
        Route::get('/{module}/create', [ContentManagementController::class, 'create'])->name('create');
        Route::post('/{module}', [ContentManagementController::class, 'store'])->name('store');
        Route::get('/{module}/{id}/edit', [ContentManagementController::class, 'edit'])->whereNumber('id')->name('edit');
        Route::put('/{module}/{id}', [ContentManagementController::class, 'update'])->whereNumber('id')->name('update');
        Route::delete('/{module}/{id}', [ContentManagementController::class, 'destroy'])->whereNumber('id')->name('destroy');
        Route::post('/{module}/{id}/restore', [ContentManagementController::class, 'restore'])->whereNumber('id')->name('restore');
        Route::delete('/{module}/{id}/force', [ContentManagementController::class, 'forceDestroy'])->whereNumber('id')->name('force-destroy');
    });
});
