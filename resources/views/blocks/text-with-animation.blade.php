{{-- title, text, animation, layers; необов’язкові: reverse, link, linkText --}}
<section @class(['text-with-animation', 'text-with-animation--reverse' => $reverse ?? false])>
    <div class="text-with-animation__text">
        <h2>{{ $title }}</h2>
        <x-markdown :text="$text" />
        @isset($link)
            <x-button :href="$link" variant="ghost">{{ $linkText }}</x-button>
        @endisset
    </div>
    <x-animation :name="$animation" :layers="$layers" />
</section>
