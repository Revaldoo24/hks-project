@props([
    'label',
    'name',
    'type' => 'text',
    'value' => '',
    'required' => false,
])

<div>
    <label for="{{ $name }}" class="mb-1 block text-sm font-medium text-slate-700">
        {{ $label }}
    </label>
    <input
        id="{{ $name }}"
        name="{{ $name }}"
        type="{{ $type }}"
        value="{{ old(str_replace(['][', '[', ']'], ['.', '.', ''], $name), $value) }}"
        @if ($required) required @endif
        {{ $attributes->merge(['class' => 'w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-slate-500 focus:ring-slate-500']) }}
    >
    @error(str_replace(['][', '[', ']'], ['.', '.', ''], $name))
        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
    @enderror
</div>
