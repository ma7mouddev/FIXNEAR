@extends('layouts.app')

@section('title', __('fixnear.auth.register'))

@section('content')
<div class="mx-auto max-w-md py-5 sm:py-8">
    <form method="POST" action="{{ route('register.post') }}" class="rounded-[var(--radius-card)] border border-line bg-surface p-4 sm:p-6">
        @csrf

        <div class="mb-7 text-center">
            <span class="mb-4 inline-flex h-11 w-11 items-center justify-center rounded-xl bg-field-green font-heading text-xl font-bold text-signal-lime">F</span>
            <h1 class="font-heading text-xl font-bold text-ink sm:text-2xl">{{ __('fixnear.auth.register') }}</h1>
            <p class="mt-2 text-sm text-ink-75">Create a citizen account to report and follow local issues.</p>
        </div>

        @if ($errors->any())
            <div class="mb-5"><x-alert type="error">{{ __('fixnear.reports.fix_errors') }}</x-alert></div>
        @endif

        <div class="mb-4">
            <label for="name" class="mb-1.5 block text-sm font-medium text-ink">{{ __('fixnear.auth.name') }}</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" required autocomplete="name"
                class="w-full rounded-[var(--radius-btn)] border border-line bg-input px-3 py-2.5 text-ink focus:border-signal-lime focus:outline-none focus:ring-2 focus:ring-signal-lime/30">
            @error('name') <p class="mt-1 text-xs text-danger">{{ $message }}</p> @enderror
        </div>

        <div class="mb-4">
            <label for="email" class="mb-1.5 block text-sm font-medium text-ink">{{ __('fixnear.auth.email') }}</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email"
                class="w-full rounded-[var(--radius-btn)] border border-line bg-input px-3 py-2.5 text-ink focus:border-signal-lime focus:outline-none focus:ring-2 focus:ring-signal-lime/30">
            @error('email') <p class="mt-1 text-xs text-danger">{{ $message }}</p> @enderror
        </div>

        <div class="mb-4">
            <label for="register-password" class="mb-1.5 block text-sm font-medium text-ink">{{ __('fixnear.auth.password') }}</label>
            <div class="relative">
                <input id="register-password" type="password" name="password" required autocomplete="new-password"
                    class="w-full rounded-[var(--radius-btn)] border border-line bg-input py-2.5 pl-3 pr-12 text-ink focus:border-signal-lime focus:outline-none focus:ring-2 focus:ring-signal-lime/30">
                <button type="button" data-password-toggle aria-controls="register-password" aria-pressed="false" aria-label="{{ __('fixnear.auth.show_password') }}" title="{{ __('fixnear.auth.show_password') }}"
                    class="absolute inset-y-0 right-0 inline-flex w-11 items-center justify-center rounded-r-[var(--radius-btn)] text-muted transition-colors hover:bg-elevated hover:text-ink focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-signal-lime">
                    <svg aria-hidden="true" viewBox="0 0 24 24" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></svg>
                </button>
            </div>
            @error('password') <p class="mt-1 text-xs text-danger">{{ $message }}</p> @enderror
        </div>

        <div class="mb-6">
            <label for="password-confirmation" class="mb-1.5 block text-sm font-medium text-ink">{{ __('fixnear.auth.password_confirmation') }}</label>
            <div class="relative">
                <input id="password-confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                    class="w-full rounded-[var(--radius-btn)] border border-line bg-input py-2.5 pl-3 pr-12 text-ink focus:border-signal-lime focus:outline-none focus:ring-2 focus:ring-signal-lime/30">
                <button type="button" data-password-toggle aria-controls="password-confirmation" aria-pressed="false" aria-label="{{ __('fixnear.auth.show_password') }}" title="{{ __('fixnear.auth.show_password') }}"
                    class="absolute inset-y-0 right-0 inline-flex w-11 items-center justify-center rounded-r-[var(--radius-btn)] text-muted transition-colors hover:bg-elevated hover:text-ink focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-signal-lime">
                    <svg aria-hidden="true" viewBox="0 0 24 24" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></svg>
                </button>
            </div>
            @error('password_confirmation') <p class="mt-1 text-xs text-danger">{{ $message }}</p> @enderror
        </div>

        <button type="submit" class="w-full rounded-[var(--radius-btn)] bg-signal-lime py-3 font-heading font-semibold text-[#202820] transition-colors hover:bg-[#e3ee83] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-paper">
            {{ __('fixnear.auth.register') }}
        </button>

        <p class="mt-6 text-center text-sm text-ink-75">
            {{ __('fixnear.auth.have_account') }}
            <a href="{{ route('login') }}" class="font-semibold text-signal-lime hover:underline">{{ __('fixnear.auth.login') }}</a>
        </p>
    </form>
</div>
@endsection
