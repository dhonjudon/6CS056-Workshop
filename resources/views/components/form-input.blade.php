@props(['name', 'label', 'value' => null, 'type' => 'text'])
<div class="min-w-0">
    <label class="mb-1.5 block text-sm font-medium text-slate-700" for="{{ $name }}">{{ $label }}</label>
    <input {{ $attributes->class(['block w-full min-w-0 rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-base text-slate-950 focus:border-blue-600 focus:ring-2 focus:ring-blue-200 focus:outline-none']) }}
        id="{{ $name }}" name="{{ $name }}" type="{{ $type }}" value="{{ $type === 'password' ? '' : old($name, $value) }}">
    @error($name)
        <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
    @enderror
</div>
