@props(['href' => null, 'variant' => 'primary', 'external' => false])

@php($classes = "button button--{$variant}")

@if ($href)
    <a href="{{ $href }}" {{ $attributes->class($classes) }} @if ($external) target="_blank" rel="noopener" @endif>{{ $slot }}</a>
@else
    <button {{ $attributes->class($classes)->merge(['type' => 'submit']) }}>{{ $slot }}</button>
@endif
