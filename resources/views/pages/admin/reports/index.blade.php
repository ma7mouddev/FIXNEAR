@extends('layouts.app')

@section('title', __('fixnear.admin.reports'))

@section('content')
<div class="mx-auto max-w-[1200px]">
    <div class="mb-6">
        <p class="mb-2 text-xs font-semibold uppercase tracking-[0.14em] text-signal-lime">Administration</p>
        <h1 class="font-heading text-2xl font-bold text-ink">{{ __('fixnear.admin.reports') }}</h1>
        <p class="mt-2 text-sm text-ink-75">Review submitted reports and manage their status.</p>
    </div>

    <livewire:report-filters scope="admin" />
</div>
@endsection
