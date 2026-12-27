<x-layout :title="$project->title" :description="Str::limit($project->summary, 155)" :image="$project->imageUrl()">
    <article class="project-page">
        <a class="text-link" href="{{ route('projects.index') }}">Усі проєкти</a>
        <h1>{{ $project->title }}</h1>

        @if ($project->image)
            <div class="project-page__media" style="view-transition-name: project-{{ $project->slug }}"><img src="{{ $project->imageUrl() }}" alt="Скріншот: {{ $project->title }}"></div>
        @endif

        <div class="project-page__columns">
            <div>
                <p class="project-page__summary">{{ $project->summary }}</p>
                @if ($project->body)
                    <x-markdown :text="$project->body" />
                @endif
            </div>

            <aside>
                @if ($project->role || $project->year || $project->technologies->isNotEmpty())
                    <dl>
                        @if ($project->role) <dt>Роль</dt> <dd>{{ $project->role }}</dd> @endif
                        @if ($project->year) <dt>Рік</dt> <dd>{{ $project->year }}</dd> @endif
                        @if ($project->technologies->isNotEmpty())
                            <dt>Технології</dt> <dd><x-tags :tags="$project->technologies->pluck('name')" /></dd>
                        @endif
                    </dl>
                @endif
                @if ($project->url)
                    <x-button :href="$project->url" external>Відкрити сайт</x-button>
                @endif
                @if ($project->repo_url)
                    <x-button :href="$project->repo_url" variant="ghost" external>Код на GitHub</x-button>
                @endif
            </aside>
        </div>
    </article>

    @include('blocks.project-grid', ['title' => 'Інші проєкти', 'projects' => $others])
</x-layout>
