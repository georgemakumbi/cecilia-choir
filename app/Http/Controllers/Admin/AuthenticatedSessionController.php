<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\AdminLoginRequest;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    private const ADMIN_ROLES = [
        'Super Administrator',
        'Choir Administrator',
        'Membership Manager',
        'Media Manager',
        'Events Manager',
    ];

    public function create(): View
    {
        return view('admin.auth.login');
    }

    public function store(AdminLoginRequest $request, AuditLogger $audit): RedirectResponse
    {
        $credentials = $request->validated();

        $remember = (bool) ($credentials['remember'] ?? false);
        unset($credentials['remember']);

        if (! Auth::attempt($credentials + ['is_active' => true], $remember)) {
            $audit->record('admin.login_failed', null, null, [], [], ['email' => $credentials['email']]);
            throw ValidationException::withMessages([
                'email' => 'These credentials do not match our records.',
            ]);
        }

        $request->session()->regenerate();
        $user = $request->user();

        if (! $user->hasAnyRole(self::ADMIN_ROLES)) {
            $audit->record('admin.login_rejected', $user, $user, [], [], ['reason' => 'role_not_allowed']);
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            throw ValidationException::withMessages([
                'email' => 'This account is not authorized to access the administration area.',
            ]);
        }

        $user->forceFill(['last_login_at' => now()])->save();
        $audit->record('admin.login_succeeded', $user, $user);

        return redirect()->intended(route('admin.dashboard'));
    }

    public function destroy(Request $request, AuditLogger $audit): RedirectResponse
    {
        $audit->record('admin.logout', $request->user(), $request->user());
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }
}
