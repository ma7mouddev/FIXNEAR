@props(['status'])

@php
    $statusValue = is_string($status) ? $status : $status->value;
    $classes = match ($statusValue) {
        'pending' => 'border border-line bg-elevated text-ink-75',
        'in_progress' => 'border border-field-green/70 bg-field-green/25 text-[#B7D2C0]',
        'resolved' => 'border border-signal-lime/60 bg-signal-lime text-[#202820]',
        'rejected' => 'border border-danger/60 bg-danger/10 text-danger',
        default => 'border border-line bg-elevated text-ink-75',
    };
@endphp

<span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-semibold {{ $classes }}">
    @if ($statusValue === 'pending')
        <span aria-hidden="true" class="h-1.5 w-1.5 rounded-full bg-signal-lime"></span>
    @endif
    {{ __('fixnear.statuses.'.$statusValue) }}
</span>
