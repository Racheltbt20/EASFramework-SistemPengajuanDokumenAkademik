@props([
    'type' => 'success',
    'dismissible' => false,
])

@php
    $styles = [
        'success' => 'bg-emerald-50 text-emerald-700',
        'error' => 'bg-rose-50 text-rose-700',
        'warning' => 'bg-amber-50 text-amber-700',
    ];

    $classes = 'px-4 py-3 rounded-xl mb-4 flex justify-between items-start gap-3 ' . ($styles[$type] ?? $styles['success']);
@endphp

<div {{ $attributes->merge(['class' => $classes]) }}>
    <div class="flex-1">
        {{ $slot }}
    </div>

    @if ($dismissible)
        <button type="button" onclick="this.closest('.rounded-xl').remove()" class="font-bold px-1 hover:opacity-70 shrink-0">
            &times;
        </button>
    @endif
</div>