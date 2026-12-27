@props(['title'])

<!doctype html>
<html lang="uk">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>{{ $title }} · Адмінка</title>
    <link rel="icon" href="{{ asset('favicon.svg') }}?v=2" type="image/svg+xml">
    @vite(['resources/css/admin.css', 'resources/js/admin.js'])
</head>
<body>
    @auth
        <header class="admin-bar">
            <nav>
                @foreach (['projects.index' => 'Проєкти', 'experiences.index' => 'Досвід', 'settings.edit' => 'Тексти й контакти', 'messages.index' => 'Повідомлення'] as $route => $label)
                    <a href="{{ route('admin.'.$route) }}" @if (request()->routeIs('admin.'.Str::before($route, '.').'.*')) aria-current="page" @endif>{{ $label }}</a>
                @endforeach
            </nav>
            <a href="{{ route('home') }}" target="_blank">Відкрити сайт</a>
            <form method="post" action="{{ route('admin.logout') }}">@csrf <button class="link">Вийти</button></form>
        </header>
    @endauth

    <main>
        @if (session('status')) <p class="notice" role="status">{{ session('status') }}</p> @endif
        @if ($errors->any()) <p class="notice notice--error" role="alert">Не збережено: перевірте позначені поля.</p> @endif
        {{ $slot }}
    </main>

    <dialog class="confirm" data-confirm-dialog aria-labelledby="confirm-text">
        <p id="confirm-text"></p>
        <form method="dialog">
            <button value="no" autofocus>Залишити</button>
            <button class="danger" value="yes">Видалити</button>
        </form>
    </dialog>
</body>
</html>
