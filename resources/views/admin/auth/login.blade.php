<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#123b32">
    <title>Administrator sign in | St. Cecilia Choir</title>
    <style>
        :root { color-scheme: light; --green: #123b32; --gold: #c5a04b; --ivory: #f7f4ec; --ink: #252a29; }
        * { box-sizing: border-box; }
        body { margin: 0; min-height: 100vh; display: grid; place-items: center; padding: 24px; background: var(--ivory); color: var(--ink); font: 16px/1.5 Inter, ui-sans-serif, system-ui, sans-serif; }
        main { width: min(100%, 440px); padding: clamp(28px, 7vw, 48px); border: 1px solid #e3ded2; border-radius: 18px; background: #fffefa; box-shadow: 0 24px 70px #123b3212; }
        .mark { display: grid; place-items: center; width: 52px; height: 52px; margin-bottom: 24px; border-radius: 50%; background: var(--green); color: var(--gold); font: 700 1.25rem Georgia, serif; }
        h1 { margin: 0 0 8px; color: var(--green); font: 600 2rem/1.15 Georgia, serif; }
        p { margin: 0 0 28px; color: #59615e; }
        label { display: block; margin: 18px 0 7px; font-weight: 650; }
        input[type=email], input[type=password] { width: 100%; min-height: 48px; padding: 11px 13px; border: 1px solid #c9cec9; border-radius: 8px; background: white; color: var(--ink); font: inherit; }
        input:focus { outline: 3px solid #c5a04b55; border-color: var(--green); }
        .remember { display: flex; align-items: center; gap: 9px; margin: 18px 0 22px; }
        .remember label { margin: 0; font-weight: 450; }
        button { width: 100%; min-height: 49px; border: 0; border-radius: 8px; background: var(--green); color: white; font: inherit; font-weight: 650; cursor: pointer; }
        button:hover { background: #1c5145; }
        .error { margin: 7px 0 0; color: #9b2525; font-size: .9rem; }
        .notice { padding: 12px 14px; border-radius: 8px; background: #f9e7e5; color: #7d1f1f; }
        .status { padding: 12px 14px; border-radius: 8px; background: #e3efe5; color: #27633a; margin-bottom: 12px; }
        .forgot { display: block; margin-top: 16px; text-align: center; color: var(--green); font-size: .9rem; text-decoration: none; }
        footer { margin-top: 24px; color: #69716d; font-size: .85rem; text-align: center; }
    </style>
</head>
<body>
<main>
    <div class="mark" aria-hidden="true">SC</div>
    <h1>Glory be to God</h1>
    <p>Sign in to the St. Cecilia Choir administration platform.</p>

    @if (session('status'))
        <div class="status" role="status">{{ session('status') }}</div>
    @endif
    @if ($errors->any())
        <div class="notice" role="alert">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('admin.login.store') }}">
        @csrf
        <label for="email">Email address</label>
        <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="username" required autofocus>

        <label for="password">Password</label>
        <input id="password" name="password" type="password" autocomplete="current-password" required>

        <div class="remember">
            <input id="remember" name="remember" type="checkbox" value="1" @checked(old('remember'))>
            <label for="remember">Keep me signed in</label>
        </div>

        <button type="submit">Sign in</button>
    </form>
    <a class="forgot" href="{{ route('admin.password.request') }}">Forgot your password?</a>
    <footer>United in Harmony, Singing to the Glory of the Almighty God.</footer>
</main>
</body>
</html>
