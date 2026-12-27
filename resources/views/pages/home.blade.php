<x-layout>
    @include('blocks.hero')

    @include('blocks.project-grid', [
        'title' => 'Проєкти',
        'projects' => $featured,
        'size' => 'large',
    ])

    @include('blocks.text-with-animation', [
        'title' => 'Про мене',
        'text' => $site['about'],
        'animation' => 'coding',
        'layers' => 4,
        'link' => route('about'),
        'linkText' => 'Мій шлях',
    ])

    @include('blocks.project-slider', [
        'title' => 'Пет-проєкти',
        'projects' => $pets,
        'link' => route('projects.index'),
        'linkText' => 'Усі проєкти',
    ])

    @include('blocks.contact')
</x-layout>
