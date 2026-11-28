@props(['name', 'label', 'value' => null, 'type' => 'text'])
<label for="{{ $name }}">{{ $label }}</label><input {{ $attributes }} id="{{ $name }}" name="{{ $name }}" type="{{ $type }}" value="{{ old($name, $value) }}">
