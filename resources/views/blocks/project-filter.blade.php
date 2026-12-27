<div class="project-filter" role="group" aria-label="Фільтр за технологією" data-filter hidden>
    <button type="button" aria-pressed="true" data-tag="">Усі</button>
    @foreach ($technologies as $technology)
        <button type="button" aria-pressed="false" data-tag="{{ $technology }}">{{ $technology }}</button>
    @endforeach
</div>
