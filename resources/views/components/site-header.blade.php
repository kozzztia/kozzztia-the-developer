@php
    $links = [
        'home' => ['Головна', 'home'],
        'projects.index' => ['Проєкти', 'projects.*'],
        'graphics' => ['Графіка', 'graphics'],
        'about' => ['Про мене', 'about'],
    ];
@endphp

<header class="site-header">
    <div class="site-header__inner">
        <a class="logo" href="{{ route('home') }}">
            <x-icon name="logo" />
            <span>{{ $site['name'] }}</span>
        </a>

        <button class="burger" type="button" aria-expanded="false" aria-controls="site-nav" data-burger>
            <span class="visually-hidden">Меню</span>
            <i></i><i></i>
        </button>

        <nav class="site-nav" id="site-nav" aria-label="Головне меню" data-nav>
            @foreach ($links as $route => [$label, $pattern])
                <a href="{{ route($route) }}" @if (request()->routeIs($pattern)) aria-current="page" @endif>{{ $label }}</a>
            @endforeach
            <span class="site-nav__thumb" aria-hidden="true"></span>
        </nav>
    </div>
</header>
