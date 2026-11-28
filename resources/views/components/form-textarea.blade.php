@props(['name', 'label', 'value' => null])
<label for="{{ $name }}">{{ $label }}</label><textarea {{ $attributes }} id="{{ $name }}" name="{{ $name }}">{{ old($name, $value) }}</textarea>
