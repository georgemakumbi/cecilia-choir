<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#123b32">
    <title>@yield('title', 'Administration') | {{ config('choir.name') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
    <link href="{{ asset('css/admin.css') }}" rel="stylesheet">
</head>
<body class="admin-body">
<header class="admin-header">
    <div class="container-fluid admin-header-inner">
        <a class="admin-brand" href="{{ route('admin.dashboard') }}"><span class="admin-mark">SC</span><span>{{ config('choir.name') }}<small>Administration</small></span></a>
        <nav class="admin-nav" aria-label="Administration navigation">
            <a href="{{ route('admin.dashboard') }}" @if (request()->routeIs('admin.dashboard')) aria-current="page" @endif>Dashboard</a>
            @if (auth()->user()->can('applications.view'))<a href="{{ route('admin.membership-applications.index') }}" @if (request()->routeIs('admin.membership-applications.*')) aria-current="page" @endif>Applications</a>@endif
            @if (auth()->user()->can('members.view'))<a href="{{ route('admin.members.index') }}" @if (request()->routeIs('admin.members.*')) aria-current="page" @endif>Members</a>@endif
            @if (auth()->user()->can('music.manage'))<a href="{{ route('admin.content.index', 'albums') }}" @if (request()->routeIs('admin.content.*') && in_array(request()->route('module'), ['albums', 'songs'])) aria-current="page" @endif>Music</a>@endif
            @if (auth()->user()->can('videos.manage'))<a href="{{ route('admin.content.index', 'videos') }}" @if (request()->routeIs('admin.content.*') && request()->route('module') === 'videos') aria-current="page" @endif>Videos</a>@endif
            @if (auth()->user()->can('events.manage'))<a href="{{ route('admin.content.index', 'events') }}" @if (request()->routeIs('admin.content.*') && request()->route('module') === 'events') aria-current="page" @endif>Events</a>@endif
            @if (auth()->user()->can('announcements.manage'))<a href="{{ route('admin.content.index', 'announcements') }}" @if (request()->routeIs('admin.content.*') && request()->route('module') === 'announcements') aria-current="page" @endif>News</a>@endif
            @if (auth()->user()->can('galleries.manage'))<a href="{{ route('admin.content.index', 'galleries') }}" @if (request()->routeIs('admin.content.*') && request()->route('module') === 'galleries') aria-current="page" @endif>Gallery</a>@endif
            @if (auth()->user()->can('contact_messages.manage'))<a href="{{ route('admin.contact-messages.index') }}" @if (request()->routeIs('admin.contact-messages.*')) aria-current="page" @endif>Messages</a>@endif
            @if (auth()->user()->can('reports.view'))<a href="{{ route('admin.reports.index') }}" @if (request()->routeIs('admin.reports.*')) aria-current="page" @endif>Reports</a>@endif
            @if (auth()->user()->can('audit.view'))<a href="{{ route('admin.audit.index') }}" @if (request()->routeIs('admin.audit.*')) aria-current="page" @endif>Audit log</a>@endif
            @if (auth()->user()->can('admins.manage'))<a href="{{ route('admin.administrators.index') }}" @if (request()->routeIs('admin.administrators.*')) aria-current="page" @endif>Admins</a>@endif
            @if (auth()->user()->can('settings.manage'))<a href="{{ route('admin.settings.edit') }}" @if (request()->routeIs('admin.settings.*')) aria-current="page" @endif>Settings</a>@endif
        </nav>
        <div class="admin-account"><a class="text-white text-decoration-none" href="{{ route('admin.profile.edit') }}">{{ auth()->user()->name }}</a><form method="POST" action="{{ route('admin.logout') }}">@csrf<button type="submit">Sign out</button></form></div>
    </div>
</header>
<main class="container-fluid admin-main">
    @if (session('status'))<div class="alert alert-success" role="status">{{ session('status') }}</div>@endif
    @if ($errors->any())<div class="alert alert-danger" role="alert">{{ $errors->first() }}</div>@endif
    @yield('content')
</main>
</body>
</html>
