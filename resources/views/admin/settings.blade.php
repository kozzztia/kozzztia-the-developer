<x-admin.layout title="Тексти й контакти">
    <form class="card" method="post" action="{{ route('admin.settings.update') }}">
        @csrf
        @method('put')

        <h1>Тексти й контакти</h1>

        <div class="columns">
            <x-admin.field name="name" label="Ім’я або нік" :value="$settings['name']" required />
            <x-admin.field name="role" label="Хто ви" :value="$settings['role']" required />
        </div>
        <x-admin.field name="headline" label="Заголовок на головній" :value="$settings['headline']" required />
        <x-admin.field name="intro" label="Текст під заголовком" :value="$settings['intro']" rows="3" required />
        <x-admin.field name="about" label="Про мене (головна)" :value="$settings['about']" rows="7" hint="Працює Markdown." />
        <x-admin.field name="story" label="Історія (сторінка «Про мене»)" :value="$settings['story']" rows="8" />
        <x-admin.field name="hobbies" label="Поза роботою" :value="$settings['hobbies']" rows="6" />

        <h2>Контакти</h2>
        <p>Порожні поля на сайті не показуються.</p>
        <div class="columns">
            <x-admin.field name="email" type="email" label="Пошта" :value="$settings['email']" />
            <x-admin.field name="telegram" label="Telegram" :value="$settings['telegram']" placeholder="@kozzztia" hint="Нік або посилання." />
            <x-admin.field name="github" type="url" label="GitHub" :value="$settings['github']" />
            <x-admin.field name="facebook" type="url" label="Facebook" :value="$settings['facebook']" />
        </div>

        <button class="primary">Зберегти</button>
    </form>
</x-admin.layout>
