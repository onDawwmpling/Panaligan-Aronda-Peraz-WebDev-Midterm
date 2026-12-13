@props(['status' => null])

@php
    $label = $status ? $status->name : 'No status';
    $isActive = $status && strtolower($status->name) === 'active';
    $badgeClass = $isActive
        ? 'bg-success-subtle text-success border border-success-subtle'
        : 'bg-secondary-subtle text-secondary border border-secondary-subtle';
@endphp

<span {{ $attributes->merge(['class' => "badge rounded-pill fw-medium px-2 py-1 $badgeClass"]) }}>
    {{ $label }}
</span>
