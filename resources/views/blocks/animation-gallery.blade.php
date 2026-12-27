@php
    $items = [
        ['basket', 4, 'live', '561 / 531'],
        ['cash-back', 4, 'live', '485 / 532'],
        ['mobile-wallet', 4, 'live', '512 / 630'],
        ['search', 4, 'live', '574 / 584'],
    ];
@endphp

<section class="animation-gallery">
    <div class="animation-gallery__item animation-gallery__item--wide">
        <x-animation name="drone" :layers="3" />
    </div>
    @foreach ($items as [$name, $layers, $motion, $ratio])
        <div class="animation-gallery__item">
            <x-animation :$name :$layers :$motion :$ratio />
        </div>
    @endforeach
</section>
