@props([
    'variant' => 'primary',
    'type' => 'button',
    'href' => null,
    'icon' => null,
])

@php
    $variants = [
        'primary' => 'bg-teal-600 text-white hover:bg-teal-700 focus:ring-teal-500',
        'secondary' => 'bg-slate-100 text-slate-700 hover:bg-slate-200 focus:ring-slate-400',
        'danger' => 'bg-rose-600 text-white hover:bg-rose-700 focus:ring-rose-500',
    ];

    $iconVariants = [
        'edit' => 'bg-teal-50 text-teal-600 hover:bg-teal-100 focus:ring-teal-400',
        'delete' => 'bg-rose-50 text-rose-600 hover:bg-rose-100 focus:ring-rose-400',
        'back' => 'bg-slate-100 text-slate-600 hover:bg-slate-200 focus:ring-slate-400',
    ];

    $isIconOnly = !is_null($icon);

    $baseClasses = $isIconOnly
        ? 'inline-flex items-center justify-center w-9 h-9 rounded-xl transition focus:outline-none focus:ring-2'
        : 'inline-flex items-center justify-center px-5 py-2.5 rounded-xl text-sm font-medium transition focus:outline-none focus:ring-2';

    $colorClasses = $isIconOnly
        ? ($iconVariants[$icon] ?? $iconVariants['edit'])
        : ($variants[$variant] ?? $variants['primary']);

    $classes = $baseClasses . ' ' . $colorClasses;
@endphp

@if ($type === 'link')
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        @if ($isIconOnly)
            @include('components.partials.icon-' . $icon)
        @else
            {{ $slot->isEmpty() ? ($label ?? '') : $slot }}
        @endif
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>
        @if ($isIconOnly)
            @include('components.partials.icon-' . $icon)
        @else
            {{ $slot->isEmpty() ? ($label ?? '') : $slot }}
        @endif
    </button>
@endif