<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#123b32">
    <title>Choose new password | {{ config('choir.name') }}</title>
    <style>
        :root { color-scheme: light; --green: #123b32; --gold: #c5a04b; --ivory: #f7f4ec; --ink: #252a29; }
        * { box-sizing: border-box; }
        body { margin: 0; min-height: 100vh; display: grid; place-items: center; padding: 24px; background: var(--ivory); color: var(--ink); font: 16px/1.5 Inter, ui-sans-serif, system-ui, sans-serif; }
        main { width: min(100%, 440px); padding: clamp(28px, 7vw, 48px); border: 1px solid #e3ded2; border-radius: 18px; background: #fffefa; box-shadow: 0 24px 70px #123b3212; }
        .mark { display: grid; place-items: center; width: 52px; height: 52px; margin-bottom: 24px; border-radius: 50%; background: var(--green); color: var(--gold); font: 700 1.25rem Georgia, serif; }
        h1 { margin: 0 0 8px; color: var(--green); font: 600 1.85rem/1.15 Georgia, serif; }
        p { margin: 0 0 24px; color: #59615e; }
        label { display: block; margin: 16px 0 7px; font-weight: 650; }
        input[type=email], input[type=password] { width: 100%; min-height: 48px; padding: 11px 13px; border: 1px solid #c9cec9; border-radius: 8px; background: white; color: var(--ink); font: inherit; }
        input:focus { outline: 3px solid #c5a04b55; border-color: var(--green); }
        button { width: 100%; min-height: 49px; margin-top: 22px; border: 0; border-radius: 8px; background: var(--green); color: white; font: inherit; font-weight: 650; cursor: pointer; }
        button:hover { background: #1c5145; }
        .notice { padding: 12px 14px; border-radius: 8px; background: #f9e7e5; color: #7d1f1f; }
    </style>
</head>
<body>
<main>
    <div class="mark" aria-hidden="true">SC</div>
    <h1>Choose a new password</h1>
    <p>Enter a new password of at least 12 characters for your administrator account.</p>

    @if ($errors->any())
        <div class="notice" role="alert">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('admin.password.update') }}">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">
        <label for="email">Email address</label>
        <input id="email" name="email" type="email" value="{{ old('email', $email) }}" autocomplete="email" required>
        <label for="password">New password</label>
        <input id="password" name="password" type="password" autocomplete="new-password" required autofocus>
        <label for="password_confirmation">Confirm new password</label>
        <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required>
        <button type="submit">Reset password</button>
    </form>
</main>
</body>
</html>
