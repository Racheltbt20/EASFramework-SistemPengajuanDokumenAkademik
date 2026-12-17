@props(['column', 'label'])

@php
    $icon = '';
    if (request('sort') === $column) {
        $icon = request('direction') === 'asc' ? '↑' : '↓';
    }
@endphp

<th class="px-4 py-2 text-left sort-th cursor-pointer select-none" data-column="{{ $column }}">
    {{ $label }} <span class="sort-icon">{{ $icon }}</span>
</th>