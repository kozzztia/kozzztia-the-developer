<x-layout title="Сторінку не знайдено">
    <section class="not-found">
        <x-animation name="404" motion="error" :layers="5" ratio="750 / 500" />
        <h1>Такої сторінки немає</h1>
        <x-button :href="route('home')">На головну</x-button>
    </section>
</x-layout>
