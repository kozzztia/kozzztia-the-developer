{{--
    Анімація з шарів: public/assets/svg/animation/{name}-1.svg, -2.svg …
    motion — файл із рухом: resources/css/animations/{motion}.css
--}}
@props(['name', 'layers', 'motion' => null, 'ratio' => '1 / 1'])

<div {{ $attributes->class('animation') }} style="--ratio: {{ $ratio }}" data-reveal aria-hidden="true">
    @for ($i = 1; $i <= $layers; $i++)
        <img class="{{ $motion ?? $name }}__{{ $i }}" src="{{ asset("assets/svg/animation/{$name}-{$i}.svg") }}" alt="">
    @endfor
</div>
