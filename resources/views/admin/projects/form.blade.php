<x-admin.layout :title="$project->exists ? $project->title : 'Новий проєкт'">
    <form class="card" method="post" enctype="multipart/form-data"
          action="{{ $project->exists ? route('admin.projects.update', $project) : route('admin.projects.store') }}">
        @csrf
        @if ($project->exists) @method('put') @endif

        <h1>{{ $project->exists ? 'Редагувати проєкт' : 'Новий проєкт' }}</h1>

        <x-admin.field name="title" label="Назва" :value="$project->title" required />
        <x-admin.field name="summary" label="Короткий опис" :value="$project->summary" rows="3" hint="Видно на картці та на початку сторінки." required />
        <x-admin.field name="body" label="Детально" :value="$project->body" rows="8" hint="Задача, що зробили ви, результат. Працює Markdown: **жирний**, [текст](https://…)" />

        <div class="columns">
            <x-admin.field name="role" label="Ваша роль" :value="$project->role" />
            <x-admin.field name="year" type="number" label="Рік" :value="$project->year" />
            <x-admin.field name="url" type="url" label="Посилання на сайт" :value="$project->url" />
            <x-admin.field name="repo_url" type="url" label="Посилання на код" :value="$project->repo_url" />
        </div>

        <x-admin.field name="technologies" label="Технології" :value="$project->technologies->pluck('name')->implode(', ')" hint="Через кому: Laravel, Vue, Tailwind CSS" />

        @if ($project->image) <img class="preview" src="{{ $project->imageUrl() }}" alt="Поточна картинка"> @endif
        <x-admin.field name="image" type="file" label="Картинка" accept="image/jpeg,image/png,image/webp" hint="JPG, PNG або WebP до 4 МБ." />

        <div class="columns">
            <x-admin.field name="slug" label="Адреса сторінки" :value="$project->slug" hint="Порожньо — складеться з назви." />
            <x-admin.field name="sort" type="number" label="Порядок" :value="$project->sort ?? 0" min="0" hint="Менше число — вище у списку." required />
        </div>

        <div class="checks">
            <x-admin.checkbox name="is_published" label="Показувати на сайті" :checked="$project->is_published" />
            <x-admin.checkbox name="is_featured" label="Великою карткою на головній" :checked="$project->is_featured" />
            <x-admin.checkbox name="is_placeholder" label="Це заглушка «скоро»" :checked="$project->is_placeholder" />
        </div>

        <button class="primary">Зберегти</button>
    </form>
</x-admin.layout>
