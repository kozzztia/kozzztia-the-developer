@props(['project', 'size' => 'small'])

@php($tags = $project->technologies->pluck('name'))

@if ($project->is_placeholder)
    <article class="project-card project-card--{{ $size }} project-card--soon" data-tags="">
        <div class="project-card__media"><x-icon name="logo" /></div>
        <div class="project-card__body">
            <h3>{{ $project->title }}</h3>
            <p>{{ $project->summary }}</p>
        </div>
    </article>
@else
    <article class="project-card project-card--{{ $size }}" data-tags="{{ $tags->implode('|') }}">
        {{-- Однакове ім’я тут і на сторінці проєкту: картинка «перелітає» між ними. --}}
        <div class="project-card__media" style="view-transition-name: project-{{ $project->slug }}">
            @if ($project->image)
                <img src="{{ $project->imageUrl() }}" alt="" loading="lazy">
            @else
                <x-icon name="code" />
            @endif
        </div>
        <div class="project-card__body">
            <h3><a href="{{ route('projects.show', $project) }}">{{ $project->title }}</a></h3>
            <p>{{ $project->summary }}</p>
            @if ($tags->isNotEmpty())
                <x-tags :tags="$tags" />
            @endif
        </div>
    </article>
@endif
