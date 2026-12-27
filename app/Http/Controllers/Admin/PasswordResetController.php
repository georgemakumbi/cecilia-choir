<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PasswordResetController extends Controller
{
    public function create(): View
    {
        return view('admin.auth.forgot-password');
    }

    public function store(Request $request, AuditLogger $audit): RedirectResponse
    {
        $data = $request->validate([
            'email' => ['required', 'email:rfc', 'max:255'],
        ]);

        $email = Str::lower(trim($data['email']));
        $user = User::query()->where('email', $email)->where('is_active', true)->first();

        if ($user) {
            Password::broker()->sendResetLink(['email' => $email]);
            $audit->record('admin.password_reset_requested', $user, $user);
        }

        return back()->with('status', 'If an active administrator account matches that email address, a password reset link has been sent.');
    }

    public function edit(Request $request, string $token): View
    {
        return view('admin.auth.reset-password', [
            'token' => $token,
            'email' => (string) $request->query('email', ''),
        ]);
    }

    public function update(Request $request, AuditLogger $audit): RedirectResponse
    {
        $data = $request->validate([
            'token' => ['required', 'string'],
            'email' => ['required', 'email:rfc', 'max:255'],
            'password' => ['required', 'string', 'min:12', 'confirmed'],
        ]);

        $email = Str::lower(trim($data['email']));
        $target = User::query()->where('email', $email)->first();

        if (! $target?->is_active) {
            return back()->withInput($request->only('email'))
                ->withErrors(['email' => 'This administrator account is not eligible for password reset.']);
        }

        $status = Password::broker()->reset(
            [
                'email' => $email,
                'password' => $data['password'],
                'password_confirmation' => $request->input('password_confirmation'),
                'token' => $data['token'],
            ],
            function (User $user, string $password) use ($audit): void {
                $user->forceFill([
                    'password' => $password,
                    'remember_token' => Str::random(60),
                ])->save();

                $audit->record('admin.password_reset_completed', $user, $user);
            },
        );

        if ($status === Password::PasswordReset) {
            return redirect()->route('admin.login')->with('status', 'Your password has been reset. You can now sign in.');
        }

        return back()->withInput($request->only('email'))
            ->withErrors(['email' => __($status)]);
    }
}
