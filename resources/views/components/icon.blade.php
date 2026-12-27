@props(['name'])

<svg {{ $attributes->class('icon') }} aria-hidden="true"><use href="{{ asset('assets/svg/sprite.svg') }}#icon-{{ $name }}"></use></svg>
