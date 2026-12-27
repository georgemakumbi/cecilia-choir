<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#123b32">
    <meta name="description" content="@yield('description', config('choir.tagline'))">
    <title>@yield('title', config('choir.name')) | {{ config('choir.name') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css"
          rel="stylesheet"
          integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX"
          crossorigin="anonymous">
    <link href="{{ asset('css/site.css') }}" rel="stylesheet">
    @stack('head')
</head>
<body>
<a class="skip-link" href="#main-content">Skip to content</a>
<div class="site-ribbon">
    <div class="container d-flex flex-wrap justify-content-between gap-2">
        <span>{{ config('choir.location') }}</span>
        <span>{{ config('choir.tagline') }}</span>
    </div>
</div>

<header class="site-header">
    <nav class="navbar navbar-expand-lg site-nav" aria-label="Main navigation">
        <div class="container">
            <a class="navbar-brand choir-brand" href="{{ route('home') }}" aria-label="{{ config('choir.name') }} home">
                <span class="brand-mark" aria-hidden="true">SC</span>
                <span class="brand-name">{{ config('choir.name') }}<small>{{ config('choir.location') }}</small></span>
            </a>
            <button class="navbar-toggler nav-toggle" type="button" aria-controls="primary-navigation" aria-expanded="false" aria-label="Open navigation">
                <span class="toggle-lines" aria-hidden="true"></span>
            </button>
            <div class="navbar-collapse site-nav-links" id="primary-navigation">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-1">
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}" @if (request()->routeIs('about')) aria-current="page" @endif>About</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('music.*') ? 'active' : '' }}" href="{{ route('music.index') }}" @if (request()->routeIs('music.*')) aria-current="page" @endif>Music</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('videos.*') ? 'active' : '' }}" href="{{ route('videos.index') }}" @if (request()->routeIs('videos.*')) aria-current="page" @endif>Videos</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('events.*') ? 'active' : '' }}" href="{{ route('events.index') }}" @if (request()->routeIs('events.*')) aria-current="page" @endif>Events</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('announcements.*') ? 'active' : '' }}" href="{{ route('announcements.index') }}" @if (request()->routeIs('announcements.*')) aria-current="page" @endif>News</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('galleries.*') ? 'active' : '' }}" href="{{ route('galleries.index') }}" @if (request()->routeIs('galleries.*')) aria-current="page" @endif>Gallery</a></li>
                    <li class="nav-item nav-contact"><a class="nav-link {{ request()->routeIs('contact.*') ? 'active' : '' }}" href="{{ route('contact.create') }}" @if (request()->routeIs('contact.*')) aria-current="page" @endif>Contact</a></li>
                    <li class="nav-item ms-lg-2"><a class="btn btn-primary btn-sm" href="{{ route('membership.create') }}">Join the choir</a></li>
                </ul>
            </div>
        </div>
    </nav>
</header>

<main id="main-content">
    @yield('content')
</main>

<footer class="site-footer">
    <div class="container">
        <div class="row g-4 align-items-start">
            <div class="col-lg-5">
                <a class="footer-brand" href="{{ route('home') }}">{{ config('choir.name') }}</a>
                <p class="footer-tagline">{{ config('choir.tagline') }}</p>
            </div>
            <div class="col-6 col-lg-3">
                <h2 class="footer-heading">Explore</h2>
                <a href="{{ route('music.index') }}">Music</a>
                <a href="{{ route('events.index') }}">Events</a>
                <a href="{{ route('galleries.index') }}">Gallery</a>
                <a href="{{ route('privacy') }}">Privacy notice</a>
            </div>
            <div class="col-6 col-lg-4">
                <h2 class="footer-heading">Get in touch</h2>
                <a href="{{ route('contact.create') }}">Contact the choir</a>
                <span>{{ config('choir.location') }}</span>
                @if (config('choir.email'))<a href="mailto:{{ config('choir.email') }}">{{ config('choir.email') }}</a>@endif
                @if (config('choir.phone'))<a href="tel:{{ config('choir.phone') }}">{{ config('choir.phone') }}</a>@endif
                <div class="social-links" aria-label="Social media">
                    @foreach (config('choir.social_links', []) as $network => $url)
                        @if ($url)<a href="{{ $url }}" target="_blank" rel="noopener noreferrer">{{ $network }}</a>@endif
                    @endforeach
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <span>© {{ now()->year }} {{ config('choir.name') }}</span>
            <a href="{{ route('admin.login') }}">Administrator sign in</a>
        </div>
    </div>
</footer>
<dialog id="gallery-lightbox" aria-label="Image preview" style="max-width: min(94vw, 1080px); padding: 12px; border: 0; border-radius: 10px; background: #101614; color: #f7f4ec;">
    <div style="display: flex; justify-content: flex-end; margin-bottom: 8px;">
        <button type="button" id="gallery-lightbox-close" aria-label="Close preview" style="border: 1px solid #ffffff55; border-radius: 4px; padding: 4px 10px; background: transparent; color: #f7f4ec; cursor: pointer;">Close</button>
    </div>
    <img id="gallery-lightbox-img" src="" alt="" style="display: block; max-width: 100%; max-height: 78vh; margin: 0 auto; border-radius: 6px;">
    <p id="gallery-lightbox-caption" style="margin: 10px 0 0; text-align: center; font-size: .95rem;"></p>
</dialog>
<script src="{{ asset('js/site.js') }}" defer></script>
@stack('scripts')
</body>
</html>
