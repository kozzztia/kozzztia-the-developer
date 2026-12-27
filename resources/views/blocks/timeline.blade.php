{{-- title, items --}}
<section class="timeline">
    <h2>{{ $title }}</h2>
    <ol class="timeline__items">
        @foreach ($items as $item)
            <li class="timeline__item" data-reveal>
                <details data-accordion @if ($loop->first) open @endif>
                    <summary>
                        <span class="timeline__title">{{ $item->title }}</span>
                        <span class="timeline__place">{{ $item->place }}@if ($item->period), {{ $item->period }}@endif</span>
                        <x-icon name="arrow" />
                    </summary>
                    <x-markdown :text="$item->body" />
                </details>
            </li>
        @endforeach
    </ol>
</section>
