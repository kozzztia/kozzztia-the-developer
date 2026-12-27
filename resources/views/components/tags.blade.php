@props(['tags'])

<ul class="tags">
    @foreach ($tags as $tag)
        <li>{{ $tag }}</li>
    @endforeach
</ul>
