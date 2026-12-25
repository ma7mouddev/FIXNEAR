@props(['report'])

<article class="flex h-full flex-col rounded-[var(--radius-card)] border border-line bg-surface p-4 transition-colors hover:border-field-green/80">
    <div class="mb-3 flex items-start justify-between gap-3">
        <x-status-badge :status="$report->status" />
        <span class="font-mono text-xs text-ink-75">#{{ $report->id }}</span>
    </div>

    @if ($report->image_url)
        <div class="mb-3 aspect-video w-full overflow-hidden rounded-md border border-line bg-elevated">
            <img src="{{ $report->image_url }}" alt="" loading="lazy" class="h-full w-full object-cover">
        </div>
    @endif

    <h3 class="mb-2 line-clamp-2 font-heading text-base font-semibold text-ink">
        {{ $report->title }}
    </h3>

    <div class="mb-4 flex flex-wrap items-center gap-2 text-xs text-ink-75">
        <span>{{ $report->category?->label ?? $report->category?->name ?? __('fixnear.reports.uncategorized') }}</span>
        <span aria-hidden="true" class="h-1 w-1 rounded-full bg-muted"></span>
        <span>{{ $report->location }}</span>
    </div>

    <a href="{{ route('reports.show', $report) }}" class="mt-auto inline-flex items-center gap-2 text-sm font-semibold text-signal-lime hover:underline focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-signal-lime">
        {{ __('fixnear.reports.view') }}
        <span aria-hidden="true">&rarr;</span>
    </a>
</article>
