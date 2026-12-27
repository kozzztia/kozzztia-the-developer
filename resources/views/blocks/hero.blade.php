<section class="hero">
    <div class="hero__text">
        <p class="hero__role">{{ $site['role'] }}</p>
        <h1>{{ $site['headline'] }}</h1>
        <p class="hero__intro">{{ $site['intro'] }}</p>
        <div class="hero__actions">
            <x-button :href="route('projects.index')">Дивитись проєкти</x-button>
            <x-button href="#contact" variant="ghost">Написати мені</x-button>
        </div>
    </div>
    <x-animation name="intro" :layers="10" class="hero__art" />
</section>
