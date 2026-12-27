@props(['name', 'label', 'checked' => false])

<label class="checkbox">
    <input type="checkbox" name="{{ $name }}" value="1" @checked($errors->any() ? old($name) : $checked)>
    <span>{{ $label }}</span>
</label>
