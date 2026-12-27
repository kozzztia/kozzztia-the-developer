<x-layout title="Проєкти" description="Роботи та пет-проєкти: сайти, інтерфейси, вправи з API й анімації.">
    <div class="page-head">
        <h1>Проєкти</h1>
        @include('blocks.project-filter')
    </div>

    @include('blocks.project-grid', ['projects' => $projects])
</x-layout>
