<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', $site['name'] . ' — ' . $site['role'])</title>
    <meta name="description" content="@yield('description', $site['tagline'])">
    <link rel="canonical" href="{{ url()->current() }}">

    <meta property="og:type" content="website">
    <meta property="og:locale" content="id_ID">
    <meta property="og:site_name" content="{{ $site['name'] }}">
    <meta property="og:title" content="@yield('title', $site['name'])">
    <meta property="og:description" content="@yield('description', $site['tagline'])">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ asset('images/og.jpg') }}">
    <meta name="twitter:card" content="summary_large_image">

    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <script>if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) document.documentElement.classList.add('js-reveal');</script>
    <link rel="preconnect" href="https://fonts.bunny.net" crossorigin>
    <link rel="stylesheet" href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600|instrument-serif:400,400i&display=swap">
    <link rel="stylesheet" href="{{ asset('css/site.css') }}?v={{ filemtime(public_path('css/site.css')) }}">
</head>
<body>
    <a class="skip-link" href="#main">Lompat ke isi</a>
    <div class="scroll-progress" data-progress aria-hidden="true"></div>

    <header class="site-head">
        <div class="wrap site-head__inner">
            <a class="brand" href="{{ route('home') }}">{{ $site['name'] }}</a>

            <button class="nav-toggle" type="button" data-nav-toggle aria-expanded="false" aria-controls="site-nav">
                Menu
            </button>

            <nav class="nav" id="site-nav" aria-label="Navigasi utama">
                @foreach ($site['nav'] as $item)
                    @php
                        $active = request()->routeIs($item['route'])
                            || ($item['route'] === 'projects.index' && request()->routeIs('projects.*'));
                    @endphp
                    <a href="{{ route($item['route']) }}" @if ($active) aria-current="page" @endif>{{ $item['label'] }}</a>
                @endforeach
            </nav>
        </div>
    </header>

    <main id="main">
        @yield('content')
    </main>

    <footer class="site-foot">
        <div class="wrap">
            <div class="site-foot__grid">
                <div>
                    <p class="site-foot__note">{{ $site['tagline'] }} {{ $site['location'] }}.</p>
                </div>
                <div class="site-foot__links">
                    <a href="{{ $site['github'] }}" target="_blank" rel="noopener noreferrer">GitHub</a>
                    <a href="{{ $site['instagram'] }}" target="_blank" rel="noopener noreferrer">Instagram</a>
                    <a href="{{ $site['tiktok'] }}" target="_blank" rel="noopener noreferrer">TikTok</a>
                    @if ($site['email'])
                        <a href="mailto:{{ $site['email'] }}">Email</a>
                    @endif
                    @if ($site['linkedin'])
                        <a href="{{ $site['linkedin'] }}" target="_blank" rel="noopener noreferrer">LinkedIn</a>
                    @endif
                    <a href="{{ route('projects.index') }}">Proyek</a>
                </div>
            </div>
            <div class="site-foot__bottom">
                <span>&copy; {{ date('Y') }} {{ $site['name'] }}</span>
                <span>Dibangun dengan Laravel &middot; tanpa kerangka CSS</span>
            </div>
        </div>
    </footer>

    <script src="{{ asset('js/site.js') }}?v={{ filemtime(public_path('js/site.js')) }}" defer></script>
</body>
</html>
