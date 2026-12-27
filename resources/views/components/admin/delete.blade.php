@props(['action', 'question'])

<form method="post" action="{{ $action }}" data-confirm="{{ $question }}">
    @csrf
    @method('delete')
    <button class="link link--danger">Видалити</button>
</form>
