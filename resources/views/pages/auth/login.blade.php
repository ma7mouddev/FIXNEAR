@extends('layouts.app')

@section('title', __('fixnear.auth.login'))

@section('content')
<div class="mx-auto max-w-md py-5 sm:py-8">
    <form method="POST" action="{{ route('login.post') }}" class="rounded-[var(--radius-card)] border border-line bg-surface p-4 sm:p-6">
        @csrf

        <div class="mb-7 text-center">
            <span class="mb-4 inline-flex h-11 w-11 items-center justify-center rounded-xl bg-field-green font-heading text-xl font-bold text-signal-lime">F</span>
            <h1 class="font-heading text-xl font-bold text-ink sm:text-2xl">{{ __('fixnear.auth.login') }}</h1>
            <p class="mt-2 text-sm text-ink-75">Sign in to continue to your FixNear account.</p>
        </div>

        @if (! empty($loginError))
            <div class="mb-5"><x-alert type="error">{{ $loginError }}</x-alert></div>
        @elseif ($errors->has('email'))
            <div class="mb-5"><x-alert type="error">{{ $errors->first('email') }}</x-alert></div>
        @endif

        <div class="mb-5">
            <label for="email" class="mb-1.5 block text-sm font-medium text-ink">{{ __('fixnear.auth.email') }}</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username" autofocus
                class="w-full rounded-[var(--radius-btn)] border border-line bg-input px-3 py-2.5 text-ink placeholder:text-muted focus:border-signal-lime focus:outline-none focus:ring-2 focus:ring-signal-lime/30"
                placeholder="you@example.com">
            @error('email') <p class="mt-1 text-xs text-danger">{{ $message }}</p> @enderror
        </div>

        <div class="mb-5">
            <label for="login-password" class="mb-1.5 block text-sm font-medium text-ink">{{ __('fixnear.auth.password') }}</label>
            <div class="relative">
                <input id="login-password" type="password" name="password" required autocomplete="current-password"
                    class="w-full rounded-[var(--radius-btn)] border border-line bg-input py-2.5 pl-3 pr-12 text-ink placeholder:text-muted focus:border-signal-lime focus:outline-none focus:ring-2 focus:ring-signal-lime/30">
                <button type="button" data-password-toggle aria-controls="login-password" aria-pressed="false" aria-label="{{ __('fixnear.auth.show_password') }}" title="{{ __('fixnear.auth.show_password') }}"
                    class="absolute inset-y-0 right-0 inline-flex w-11 items-center justify-center rounded-r-[var(--radius-btn)] text-muted transition-colors hover:bg-elevated hover:text-ink focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-signal-lime">
                    <svg aria-hidden="true" viewBox="0 0 24 24" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></svg>
                </button>
            </div>
        </div>

        <label class="mb-6 inline-flex items-center gap-2 text-sm text-ink-75">
            <input type="checkbox" name="remember" value="1" class="rounded border-line bg-input text-signal-lime focus:ring-signal-lime">
            {{ __('fixnear.auth.remember_me') }}
        </label>

        <button type="submit" class="w-full rounded-[var(--radius-btn)] bg-signal-lime py-3 font-heading font-semibold text-[#202820] transition-colors hover:bg-[#e3ee83] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-paper">
            {{ __('fixnear.auth.login') }}
        </button>

        <p class="mt-6 text-center text-sm text-ink-75">
            {{ __('fixnear.auth.no_account') }}
            <a href="{{ route('register') }}" class="font-semibold text-signal-lime hover:underline">{{ __('fixnear.auth.register') }}</a>
        </p>
    </form>
</div>
@endsection
