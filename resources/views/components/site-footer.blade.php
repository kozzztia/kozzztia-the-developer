@php
    $links = array_filter([
        'telegram' => $site['telegram'],
        'github' => $site['github'],
        'facebook' => $site['facebook'],
    ]);
@endphp

<footer class="site-footer">
    <div class="site-footer__inner">
        <p>{{ $site['name'] }}, {{ mb_strtolower($site['role']) }}</p>

        @if ($site['email'])
            <a class="site-footer__mail" href="mailto:{{ $site['email'] }}">{{ $site['email'] }}</a>
        @endif

        <ul class="socials">
            @foreach ($links as $name => $url)
                <li><a href="{{ $url }}" target="_blank" rel="noopener" aria-label="{{ ucfirst($name) }}"><x-icon :name="$name" /></a></li>
            @endforeach
        </ul>
    </div>
</footer>
