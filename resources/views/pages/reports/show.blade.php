@extends('layouts.app')

@section('title', __('fixnear.reports.detail_title', ['id' => $report->id]))

@section('content')
<div class="mx-auto max-w-[1200px]">
    <header class="mb-6 flex flex-col items-start justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <p class="mb-2 text-xs font-semibold uppercase tracking-[0.14em] text-signal-lime">{{ __('fixnear.reports.detail_title', ['id' => $report->id]) }}</p>
            <h1 class="font-heading text-xl font-bold text-ink sm:text-2xl">{{ $report->title }}</h1>
            <p class="mt-2 text-sm text-ink-75">{{ $report->category?->label ?? $report->category?->name ?? __('fixnear.reports.uncategorized') }}</p>
        </div>

        <div class="flex flex-wrap gap-2">
            @can('update', $report)
                <a href="{{ route('reports.edit', $report) }}" class="rounded-md border border-line bg-elevated px-4 py-2 text-sm font-medium text-ink transition-colors hover:border-field-green">{{ __('fixnear.reports.edit') }}</a>
                <form method="POST" action="{{ route('reports.destroy', $report) }}" onsubmit="return confirm('{{ __('fixnear.reports.delete_confirm') }}');" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="rounded-md border border-danger px-4 py-2 text-sm font-medium text-danger transition-colors hover:bg-danger/10">{{ __('fixnear.reports.delete') }}</button>
                </form>
            @endcan

            @if (auth()->check() && auth()->user()->isAdmin())
                <a href="{{ route('admin.reports.show', $report) }}" class="rounded-md bg-field-green px-4 py-2 text-sm font-semibold text-paper transition-colors hover:bg-[#426b56]">{{ __('fixnear.nav.admin_reports') }}</a>
            @endif
        </div>
    </header>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
        <div class="lg:col-span-8">
            <section class="mb-6 rounded-[var(--radius-card)] border border-line bg-surface p-4 sm:p-5">
                <p class="whitespace-pre-line text-base leading-relaxed text-ink">{{ $report->description }}</p>
            </section>

            @if ($report->image_url)
                <div class="mb-6 aspect-video overflow-hidden rounded-[var(--radius-card)] border border-line bg-elevated">
                    <img src="{{ $report->image_url }}" alt="" loading="lazy" class="h-full w-full object-contain">
                </div>
            @endif

            <section class="rounded-[var(--radius-card)] border border-line bg-surface p-4 sm:p-5">
                <h2 class="mb-5 border-b border-line pb-3 font-heading text-lg font-semibold text-ink">{{ __('fixnear.reports.history') }}</h2>

                @if ($report->updates->isNotEmpty())
                    <ol class="space-y-5">
                        @foreach ($report->updates as $update)
                            <li class="flex gap-3">
                                <span class="flex h-7 w-7 flex-shrink-0 items-center justify-center rounded-full border border-line bg-elevated font-mono text-xs font-bold text-signal-lime">{{ $loop->iteration }}</span>
                                <div class="min-w-0 flex-1">
                                    <p class="mb-1 text-sm text-ink">
                                        <span class="font-semibold">{{ $update->admin?->name ?? __('fixnear.roles.admin') }}</span>
                                        changed the status from
                                        <span class="font-semibold text-info">{{ __('fixnear.statuses.'.$update->old_status->value) }}</span>
                                        to
                                        <span class="font-semibold text-signal-lime">{{ __('fixnear.statuses.'.$update->new_status->value) }}</span>.
                                    </p>
                                    @if ($update->note)
                                        <p class="mb-1 text-sm italic text-ink-75">{{ $update->note }}</p>
                                    @endif
                                    <p class="font-mono text-xs text-muted">{{ $update->created_at->timezone(config('fixnear.display_timezone'))->format('M j, Y · H:i') }}</p>
                                </div>
                            </li>
                        @endforeach
                    </ol>
                @else
                    <p class="text-sm text-ink-75">{{ __('fixnear.reports.no_history') }}</p>
                @endif
            </section>
        </div>

        <aside class="lg:col-span-4">
            <section class="rounded-[var(--radius-card)] border border-line bg-surface p-5 sm:sticky sm:top-24">
                <h2 class="mb-5 font-heading text-base font-semibold text-ink">{{ __('fixnear.reports.details') }}</h2>

                <div class="mb-5">
                    <p class="mb-2 text-xs font-semibold uppercase tracking-wider text-ink-75">{{ __('fixnear.reports.status') }}</p>
                    <x-status-badge :status="$report->status" />
                </div>
                <div class="mb-5">
                    <p class="mb-1 text-xs font-semibold uppercase tracking-wider text-ink-75">{{ __('fixnear.reports.location') }}</p>
                    <p class="whitespace-pre-line text-sm text-ink">{{ $report->location }}</p>
                </div>
                <div class="mb-5">
                    <p class="mb-1 text-xs font-semibold uppercase tracking-wider text-ink-75">{{ __('fixnear.reports.category') }}</p>
                    <p class="text-sm text-ink">{{ $report->category?->label ?? $report->category?->name ?? __('fixnear.reports.uncategorized') }}</p>
                </div>
                <div class="mb-5">
                    <p class="mb-1 text-xs font-semibold uppercase tracking-wider text-ink-75">{{ __('fixnear.reports.reporter') }}</p>
                    <p class="text-sm text-ink">{{ $report->user?->name ?? '—' }}</p>
                </div>
                <div class="mb-5">
                    <p class="mb-1 text-xs font-semibold uppercase tracking-wider text-ink-75">{{ __('fixnear.reports.report_number') }}</p>
                    <p class="font-mono text-sm font-semibold text-signal-lime">#{{ $report->id }}</p>
                </div>
                <div>
                    <p class="mb-1 text-xs font-semibold uppercase tracking-wider text-ink-75">{{ __('fixnear.reports.created_at') }}</p>
                    <p class="font-mono text-sm text-ink">{{ $report->created_at->timezone(config('fixnear.display_timezone'))->format('M j, Y · H:i') }}</p>
                </div>
            </section>
        </aside>
    </div>
</div>
@endsection
