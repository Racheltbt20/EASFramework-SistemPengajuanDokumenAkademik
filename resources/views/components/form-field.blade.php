@props([
    'label',
    'name',
    'type' => 'text',
    'value' => '',
    'placeholder' => '',
    'showError' => true,
])

@php
    $hasError = $showError && $errors->has($name);

    $inputClasses = 'w-full border rounded-xl px-4 py-3 text-base focus:outline-none focus:ring-2 '
        . ($hasError
            ? 'border-rose-400 focus:ring-rose-400'
            : 'border-slate-300 focus:ring-teal-500');
@endphp

<div>
    <label for="{{ $name }}" class="block text-base font-medium mb-2 text-slate-700">
        {{ $label }}
    </label>

    <input
        type="{{ $type }}"
        id="{{ $name }}"
        name="{{ $name }}"
        value="{{ $type === 'password' ? '' : old($name, $value) }}"
        placeholder="{{ $placeholder }}"
        {{ $attributes->merge(['class' => $inputClasses]) }}
    >

    @if ($showError)
        @error($name)
            <p class="text-rose-600 text-sm mt-1">{{ $message }}</p>
        @enderror
    @endif
</div>