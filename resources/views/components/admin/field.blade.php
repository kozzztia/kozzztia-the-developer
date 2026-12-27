@props(['name', 'label', 'value' => null, 'type' => 'text', 'rows' => null, 'hint' => null])

<label class="field">
    <span>{{ $label }}</span>
    @if ($rows)
        <textarea name="{{ $name }}" rows="{{ $rows }}" {{ $attributes }}>{{ old($name, $value) }}</textarea>
    @elseif ($type === 'password' || $type === 'file')
        <input type="{{ $type }}" name="{{ $name }}" {{ $attributes }}>
    @else
        <input type="{{ $type }}" name="{{ $name }}" value="{{ old($name, $value) }}" {{ $attributes }}>
    @endif
    @if ($hint) <small>{{ $hint }}</small> @endif
    @error($name) <small class="field__error">{{ $message }}</small> @enderror
</label>
