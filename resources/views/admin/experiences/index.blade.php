<x-admin.layout title="Досвід">
    <div class="head">
        <h1>Досвід і навчання</h1>
        <a class="primary" href="{{ route('admin.experiences.create') }}">Додати запис</a>
    </div>

    @foreach (App\Models\Experience::KINDS as $kind => $label)
        <h2>{{ $label }}</h2>
        <ul class="rows">
            @forelse ($groups->get($kind, []) as $experience)
                <li>
                    <div class="rows__main">
                        <a href="{{ route('admin.experiences.edit', $experience) }}">{{ $experience->title }}</a>
                        <small>{{ $experience->place }} {{ $experience->period }}</small>
                    </div>
                    <x-admin.delete :action="route('admin.experiences.destroy', $experience)" question="Видалити запис «{{ $experience->title }}»?" />
                </li>
            @empty
                <li>Записів ще немає.</li>
            @endforelse
        </ul>
    @endforeach
</x-admin.layout>
