<!DOCTYPE html>
<html lang="{{ app()->getLocale() === 'my' ? 'my' : 'en' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', config('mis.institute'))</title>
    <meta name="description" content="@yield('meta', __('site.footer.blurb'))">
    <link rel="icon" href="{{ asset('brand/favicon.png') }}" type="image/png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/site.css') }}?v=20261218-flow">
</head>
<body>
    @auth
        <div class="adminbar">
            <div class="wrap">
                <a href="{{ route('admin.dashboard') }}">{{ __('site.admin.enquiries') }}</a>
                <a href="{{ route('admin.posts.index') }}">{{ __('site.admin.posts') }}</a>
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit">{{ __('site.admin.logout') }}</button>
                </form>
            </div>
        </div>
    @endauth

    <header class="site-header">
        <div class="wrap header-inner">
            <a class="brand" href="{{ route('home') }}">
                <img src="{{ asset('brand/logo.png') }}" alt="{{ config('mis.institute') }}">
            </a>
            <button class="nav-burger" type="button" aria-expanded="false" aria-controls="site-nav" data-nav-toggle>{{ __('site.nav.menu') }}</button>
            <nav class="nav" id="site-nav">
                <a href="{{ route('home') }}" @if(request()->routeIs('home')) aria-current="page" @endif>{{ __('site.nav.home') }}</a>
                <a href="{{ route('courses.index') }}" @if(request()->routeIs('courses.*')) aria-current="page" @endif>{{ __('site.nav.courses') }}</a>
                <a href="{{ route('blog.index') }}" @if(request()->routeIs('blog.*')) aria-current="page" @endif>{{ __('site.nav.blog') }}</a>
                <a href="{{ route('about') }}" @if(request()->routeIs('about')) aria-current="page" @endif>{{ __('site.nav.about') }}</a>
                <a href="{{ route('contact') }}" @if(request()->routeIs('contact')) aria-current="page" @endif>{{ __('site.nav.contact') }}</a>
                @php
                    $params = request()->route()?->parameters() ?? [];
                    $switchName = array_key_exists('locale', $params) ? request()->route()->getName() : 'home';
                    $switchQuery = request()->getQueryString();
                @endphp
                <span class="lang">
                    @foreach (['en' => 'EN', 'my' => 'မြန်မာ'] as $code => $label)
                        <a href="{{ route($switchName, array_merge($params, ['locale' => $code])) }}{{ $switchQuery ? '?'.$switchQuery : '' }}" @if(app()->getLocale() === $code) aria-current="true" @endif>{{ $label }}</a>
                    @endforeach
                </span>
                <a class="btn small" href="{{ route('contact') }}">{{ __('site.nav.enquire') }}</a>
            </nav>
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="wrap footer-grid">
            <div>
                <h2>{{ config('mis.institute') }}</h2>
                <p>{{ config('mis.company') }}. {{ __('site.footer.blurb') }}</p>
            </div>
            <div>
                <h3>{{ __('site.footer.explore') }}</h3>
                <a href="{{ route('courses.index', ['provider' => 'mis']) }}">{{ __('site.footer.catalogue') }}</a>
                <a href="{{ route('courses.index', ['provider' => 'kyc']) }}">{{ __('site.footer.kyc') }}</a>
                <a href="{{ route('courses.index', ['provider' => 'pecb_skills']) }}">{{ __('site.footer.skills') }}</a>
                <a href="{{ route('blog.index') }}">{{ __('site.footer.blog') }}</a>
                <a href="{{ route('about') }}">{{ __('site.footer.about') }}</a>
            </div>
            <div>
                <h3>{{ __('site.footer.contact') }}</h3>
                <a href="mailto:{{ config('mis.email') }}">{{ config('mis.email') }}</a>
                @foreach (config('mis.phones') as $phone)
                    <a href="tel:{{ preg_replace('/\s+/', '', $phone) }}">{{ $phone }}</a>
                @endforeach
                <p class="address">{{ config('mis.address.'.app()->getLocale()) }}</p>
                <a href="https://{{ config('mis.website') }}" rel="noopener">{{ config('mis.website') }}</a>
                <a href="{{ route('contact') }}">{{ __('site.footer.enquiry') }}</a>
                <a href="{{ config('mis.google_form') }}" target="_blank" rel="noopener">{{ __('site.footer.google') }}</a>
            </div>
        </div>
        <div class="wrap legal">
            <p>{{ __('site.footer.legal') }}</p>
            <p>© {{ date('Y') }} {{ config('mis.company') }}</p>
        </div>
    </footer>
    <script>
        document.querySelectorAll('[data-nav-toggle]').forEach((button) => {
            const nav = document.getElementById(button.getAttribute('aria-controls'));
            if (!nav) return;
            const setOpen = (open) => {
                button.setAttribute('aria-expanded', open ? 'true' : 'false');
                nav.classList.toggle('is-open', open);
            };
            button.addEventListener('click', () => setOpen(button.getAttribute('aria-expanded') !== 'true'));
            document.addEventListener('keydown', (event) => {
                if (event.key === 'Escape' && button.getAttribute('aria-expanded') === 'true') {
                    setOpen(false);
                    button.focus();
                }
            });
        });
    </script>
    @stack('scripts')
</body>
</html>
