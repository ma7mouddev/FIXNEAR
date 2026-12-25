@extends('layouts.app')

@section('title', '429 - Too many requests')

@section('content')
<div class="mx-auto max-w-md py-16 text-center">
    <p class="mb-2 font-mono text-sm font-semibold tracking-[0.2em] text-info">RATE LIMIT REACHED</p>
    <h1 class="mb-3 font-heading text-5xl font-bold text-ink">429</h1>
    <p class="mb-7 text-base text-ink-75">{{ __('fixnear.errors.too_many_requests') }}</p>
    <a href="{{ route('home') }}" class="inline-flex rounded-[var(--radius-btn)] bg-signal-lime px-6 py-2.5 font-semibold text-[#202820] transition-colors hover:bg-[#e3ee83]">Return home</a>
</div>
@endsection
