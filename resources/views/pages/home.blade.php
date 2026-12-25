@extends('layouts.app')

@section('title', __('fixnear.app_name'))

@section('content')
<section class="mx-auto max-w-4xl py-6 sm:py-10">
    <div class="overflow-hidden rounded-[var(--radius-card)] border border-line bg-surface">
        <div class="relative isolate px-5 py-8 sm:px-8 sm:py-10">
            <div aria-hidden="true" class="absolute inset-y-0 right-0 -z-10 w-1/2 bg-field-green/20 [clip-path:polygon(42%_0,100%_0,100%_100%,0_100%)]"></div>
            <p class="mb-4 inline-flex items-center gap-2 rounded-full border border-field-green/60 bg-field-green/20 px-3 py-1 text-xs font-semibold uppercase tracking-[0.16em] text-paper">
                <span class="h-2 w-2 rounded-full bg-signal-lime"></span>
                Community-powered reporting
            </p>
            <h1 class="max-w-2xl font-heading text-2xl font-bold leading-tight text-ink sm:text-3xl lg:text-4xl">{{ __('fixnear.home.hero_title') }}</h1>
            <p class="mt-4 max-w-2xl text-sm leading-6 text-ink-75 sm:text-base sm:leading-7">{{ __('fixnear.home.hero_subtitle') }}</p>

            <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                @auth
                    @if (auth()->user()->isCitizen())
                        <a href="{{ route('reports.create') }}" class="inline-flex items-center justify-center rounded-[var(--radius-btn)] bg-signal-lime px-4 py-2.5 text-sm font-bold text-[#202820] transition-colors hover:bg-[#e3ee83]">{{ __('fixnear.home.cta_report') }}</a>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="inline-flex items-center justify-center rounded-[var(--radius-btn)] bg-signal-lime px-4 py-2.5 text-sm font-bold text-[#202820] transition-colors hover:bg-[#e3ee83]">{{ __('fixnear.home.cta_report') }}</a>
                @endauth
                <a href="{{ route('reports.index') }}" class="inline-flex items-center justify-center rounded-[var(--radius-btn)] border border-line bg-elevated px-4 py-2.5 text-sm font-semibold text-ink transition-colors hover:border-field-green">{{ __('fixnear.home.cta_browse') }}</a>
            </div>
        </div>
    </div>

    @if ($latest->count())
        <div class="mt-12">
            <div class="mb-5 flex items-end justify-between gap-4 border-b border-line pb-3">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.14em] text-signal-lime">Latest activity</p>
                    <h2 class="mt-1 font-heading text-xl font-bold text-ink">{{ __('fixnear.reports.latest') }}</h2>
                </div>
                <a href="{{ route('reports.index') }}" class="text-sm font-semibold text-signal-lime hover:underline">{{ __('fixnear.home.cta_browse') }}</a>
            </div>
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($latest as $report)
                    <x-report-card :report="$report" />
                @endforeach
            </div>
        </div>
    @else
        <x-empty-state :message="__('fixnear.reports.empty')" />
    @endif
</section>
@endsection
