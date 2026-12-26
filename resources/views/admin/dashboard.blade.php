<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#123b32">
    <title>Dashboard | St. Cecilia Choir</title>
    <style>
        :root { --green: #123b32; --gold: #c5a04b; --ivory: #f7f4ec; --ink: #252a29; }
        * { box-sizing: border-box; }
        body { margin: 0; background: var(--ivory); color: var(--ink); font: 16px/1.5 Inter, ui-sans-serif, system-ui, sans-serif; }
        header { display: flex; align-items: center; justify-content: space-between; gap: 20px; padding: 18px clamp(20px, 6vw, 88px); background: var(--green); color: white; }
        .brand { font: 600 1.2rem Georgia, serif; }
        .account { display: flex; align-items: center; gap: 18px; color: #f2eee3; font-size: .92rem; }
        button { padding: 9px 14px; border: 1px solid #ffffff70; border-radius: 7px; background: transparent; color: white; font: inherit; cursor: pointer; }
        main { width: min(1120px, 100% - 40px); margin: 54px auto; }
        .eyebrow { margin: 0 0 8px; color: #7d6935; font-size: .75rem; font-weight: 750; letter-spacing: .14em; text-transform: uppercase; }
        h1 { margin: 0; color: var(--green); font: 600 clamp(2rem, 5vw, 3rem)/1.15 Georgia, serif; }
        .intro { margin: 12px 0 34px; color: #59615e; }
        .grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 16px; }
        article { min-height: 170px; padding: 23px; border: 1px solid #e2ded4; border-radius: 12px; background: #fffefa; }
        article strong { display: block; margin-bottom: 9px; color: var(--green); font: 600 1.18rem Georgia, serif; }
        article p { margin: 0; color: #626a66; }
        .status { display: inline-block; margin-top: 15px; padding: 5px 9px; border-radius: 20px; background: #eee8d8; color: #66552c; font-size: .75rem; font-weight: 700; }
        @media (max-width: 680px) { header { align-items: flex-start; flex-direction: column; } .grid { grid-template-columns: 1fr; } main { margin-top: 36px; } }
    </style>
</head>
<body>
<header>
    <div class="brand">St. Cecilia Choir</div>
    <div class="account">
        <span>{{ auth()->user()->name }} · {{ auth()->user()->getRoleNames()->join(', ') }}</span>
        <form method="POST" action="{{ route('admin.logout') }}">
            @csrf
            <button type="submit">Sign out</button>
        </form>
    </div>
</header>
<main>
    <p class="eyebrow">Administration</p>
    <h1>Choir dashboard</h1>
    <p class="intro">Your secure workspace for St. Cecilia Choir.</p>
    <section class="grid" aria-label="System modules">
        <article><strong>Membership</strong><p>Application review, interviews, and member records will be available in the membership phase.</p><span class="status">Next phase</span></article>
        <article><strong>Media and music</strong><p>Albums, songs, videos, and choir galleries will be managed here.</p><span class="status">Planned</span></article>
        <article><strong>Events and news</strong><p>Events and announcements will be managed here.</p><span class="status">Planned</span></article>
    </section>
</main>
</body>
</html>
