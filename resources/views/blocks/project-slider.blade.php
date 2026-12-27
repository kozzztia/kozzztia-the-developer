{{-- title, projects, link, linkText --}}
<section class="project-slider" data-project-slider aria-label="{{ $title }}">
    <div class="section-head">
        <h2>{{ $title }}</h2>
        <a class="text-link" href="{{ $link }}">{{ $linkText }}</a>
    </div>

    <div class="project-slider__stage">
        <div class="project-slider__window swiper">
            <div class="swiper-wrapper">
                @foreach ($projects as $project)
                    <div class="swiper-slide"><x-project-card :$project /></div>
                @endforeach
            </div>
        </div>
        <button class="project-slider__arrow project-slider__arrow--prev" type="button" data-prev><x-icon name="arrow" /></button>
        <button class="project-slider__arrow project-slider__arrow--next" type="button" data-next><x-icon name="arrow" /></button>
    </div>

    <div class="project-slider__dots" data-dots></div>
</section>
