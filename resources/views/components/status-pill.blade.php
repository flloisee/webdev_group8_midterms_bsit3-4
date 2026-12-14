@props(['statusId' => null, 'label' => null])

@php
    $color = match((int) $statusId) {
        1 => 'text-success bg-success-subtle',
        2 => 'text-danger bg-danger-subtle',
        default => 'text-secondary bg-secondary-subtle'
    }
@endphp

<div class="{{ $color }} rounded-pill px-2 py-1 text-center d-inline-block" style="
    --bs-bg-opacity: .25;
">
    {{ $label ?: 'No Status' }}
</div>