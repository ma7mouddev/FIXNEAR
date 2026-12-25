@extends('layouts.app')

@section('title', __('fixnear.reports.public'))

@section('content')
<div class="mx-auto max-w-[1200px]">
    <div class="mb-6 flex flex-col items-start justify-between gap-4 sm:flex-row sm:items-end">
        <div>
            <p class="mb-2 text-xs font-semibold uppercase tracking-[0.14em] text-signal-lime">Community activity</p>
            <h1 class="font-heading text-2xl font-bold text-ink">{{ __('fixnear.reports.public') }}</h1>
            <p class="mt-2 text-sm text-ink-75">Browse issues reported by people in your community.</p>
        </div>

        @auth
            @if (auth()->user()->isCitizen())
                <a href="{{ route('reports.create') }}" class="rounded-[var(--radius-btn)] bg-signal-lime px-5 py-2.5 font-heading text-sm font-bold text-[#202820] transition-colors hover:bg-[#e3ee83]">{{ __('fixnear.home.cta_report') }}</a>
            @endif
        @else
            <a href="{{ route('login') }}" class="rounded-[var(--radius-btn)] border border-line bg-elevated px-5 py-2.5 text-sm font-semibold text-ink transition-colors hover:border-field-green">{{ __('fixnear.home.cta_report') }}</a>
        @endauth
    </div>

    <livewire:report-filters scope="public" />
</div>
@endsection
