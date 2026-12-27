<x-admin.layout title="Вхід">
    <form class="card card--narrow" method="post" action="{{ route('admin.login.store') }}">
        @csrf
        <h1>Вхід в адмінку</h1>
        <x-admin.field name="email" type="email" label="Пошта" autocomplete="username" required autofocus />
        <x-admin.field name="password" type="password" label="Пароль" autocomplete="current-password" required />
        <x-admin.checkbox name="remember" label="Запам’ятати мене" />
        <button class="primary">Увійти</button>
    </form>
</x-admin.layout>
