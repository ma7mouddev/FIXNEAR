@extends('layouts.app')

@section('title', __('fixnear.reports.own'))

@section('content')
<div class="mx-auto max-w-[1200px]">
    <div class="mb-6">
        <p class="mb-2 text-xs font-semibold uppercase tracking-[0.14em] text-signal-lime">Your activity</p>
        <h1 class="font-heading text-2xl font-bold text-ink">{{ __('fixnear.reports.own') }}</h1>
        <p class="mt-2 text-sm text-ink-75">Track the reports you have submitted to your community.</p>
    </div>

    <livewire:report-filters scope="mine" />
</div>
@endsection
