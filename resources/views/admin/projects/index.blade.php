<x-admin.layout title="Проєкти">
    <div class="head">
        <h1>Проєкти</h1>
        <a class="primary" href="{{ route('admin.projects.create') }}">Додати проєкт</a>
    </div>

    <ul class="rows">
        @forelse ($projects as $project)
            <li>
                <div class="rows__media">@if ($project->image) <img src="{{ $project->imageUrl() }}" alt=""> @endif</div>
                <div class="rows__main">
                    <a href="{{ route('admin.projects.edit', $project) }}">{{ $project->title }}</a>
                    <small>
                        {{ collect([
                            $project->is_featured ? 'на головній' : null,
                            $project->is_placeholder ? 'заглушка' : null,
                            $project->is_published ? null : 'приховано',
                            $project->technologies->pluck('name')->implode(', '),
                        ])->filter()->implode(' · ') }}
                    </small>
                </div>
                <x-admin.delete :action="route('admin.projects.destroy', $project)" question="Видалити проєкт «{{ $project->title }}»?" />
            </li>
        @empty
            <li>Проєктів ще немає. Додайте перший.</li>
        @endforelse
    </ul>
</x-admin.layout>
