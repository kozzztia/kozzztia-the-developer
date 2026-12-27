{{-- HTML із тексту вирізається, небезпечні посилання теж: у вивід іде лише Markdown. --}}
@props(['text'])

<div {{ $attributes->class('prose') }}>{!! Str::markdown($text ?? '', ['html_input' => 'strip', 'allow_unsafe_links' => false]) !!}</div>
