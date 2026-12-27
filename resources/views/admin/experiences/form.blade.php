<x-admin.layout :title="$experience->title ?? 'Новий запис'">
    <form class="card" method="post"
          action="{{ $experience->exists ? route('admin.experiences.update', $experience) : route('admin.experiences.store') }}">
        @csrf
        @if ($experience->exists) @method('put') @endif

        <h1>{{ $experience->exists ? 'Редагувати запис' : 'Новий запис' }}</h1>

        <label class="field">
            <span>Розділ</span>
            <select name="kind">
                @foreach (App\Models\Experience::KINDS as $kind => $label)
                    <option value="{{ $kind }}" @selected(old('kind', $experience->kind) === $kind)>{{ $label }}</option>
                @endforeach
            </select>
        </label>
        <x-admin.field name="title" label="Посада або спеціальність" :value="$experience->title" required />
        <x-admin.field name="place" label="Де" :value="$experience->place" required />
        <div class="columns">
            <x-admin.field name="period" label="Роки" :value="$experience->period" />
            <x-admin.field name="sort" type="number" label="Порядок" :value="$experience->sort" min="0" required />
        </div>
        <x-admin.field name="body" label="Опис" :value="$experience->body" rows="8" hint="Працює Markdown." />

        <button class="primary">Зберегти</button>
    </form>
</x-admin.layout>
