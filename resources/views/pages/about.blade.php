<x-layout title="Про мене" :description="Str::limit(strip_tags($site['story'] ?? $site['intro']), 155)">
    <div class="page-head"><h1>Від схем до пікселів</h1></div>

    @include('blocks.text-with-animation', [
        'title' => 'Як я сюди прийшов',
        'text' => $site['story'],
        'animation' => 'learning',
        'layers' => 4,
        'reverse' => true,
    ])

    @foreach (App\Models\Experience::KINDS as $kind => $title)
        @if ($experiences->has($kind))
            @include('blocks.timeline', ['title' => $title, 'items' => $experiences[$kind]])
        @endif
    @endforeach

    @if ($site['hobbies'])
        <section class="hobbies">
            <h2>Поза роботою</h2>
            <x-markdown :text="$site['hobbies']" />
        </section>
    @endif

    @include('blocks.contact')
</x-layout>
