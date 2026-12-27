{{-- projects; необов’язкові: title, size (small | large), link, linkText --}}
<section class="project-grid project-grid--{{ $size ?? 'small' }}">
    @isset($title)
        <div class="section-head">
            <h2>{{ $title }}</h2>
            @isset($link)
                <a class="text-link" href="{{ $link }}">{{ $linkText }}</a>
            @endisset
        </div>
    @endisset

    <div class="project-grid__items">
        @foreach ($projects as $project)
            <x-project-card :project="$project" :size="$size ?? 'small'" />
        @endforeach
    </div>
</section>
