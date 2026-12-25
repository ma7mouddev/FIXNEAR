@props(['type' => 'success'])

@php
    $classes = match ($type) {
        'success' => 'bg-field-green/20 border border-field-green text-paper',
        'error' => 'bg-danger/10 border border-danger text-danger',
        'info' => 'bg-info/10 border border-info text-info',
        default => 'bg-elevated border border-line text-ink',
    };
@endphp

<div role="alert" aria-live="polite" class="rounded-[var(--radius-btn)] p-4 {{ $classes }}">
    {{ $slot }}
</div>
