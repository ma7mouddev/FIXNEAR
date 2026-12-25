<nav aria-label="Main navigation" class="flex flex-col gap-3 sm:gap-4 lg:flex-row lg:items-center lg:justify-between">
    <a href="{{ route('home') }}" class="inline-flex items-center gap-3 font-heading text-lg font-bold sm:text-xl tracking-tight text-ink" aria-label="FixNear home">
        <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-field-green text-signal-lime">F</span>
        <span>FixNear</span>
    </a>

    <div class="flex w-full flex-wrap items-center gap-1.5 sm:gap-2 lg:w-auto lg:justify-end">
        <a href="{{ route('home') }}" class="rounded-[var(--radius-btn)] border border-line px-2.5 py-1.5 text-xs sm:px-3 sm:py-2 sm:text-sm text-ink transition-colors hover:bg-elevated focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-signal-lime">
            {{ __('fixnear.nav.home') }}
        </a>
        <a href="{{ route('reports.index') }}" class="rounded-[var(--radius-btn)] border border-line px-2.5 py-1.5 text-xs sm:px-3 sm:py-2 sm:text-sm text-ink transition-colors hover:bg-elevated focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-signal-lime">
            {{ __('fixnear.nav.reports') }}
        </a>

        @auth
            @if (auth()->user()->isCitizen())
                <a href="{{ route('my-reports') }}" class="rounded-[var(--radius-btn)] border border-line px-2.5 py-1.5 text-xs sm:px-3 sm:py-2 sm:text-sm text-ink transition-colors hover:bg-elevated focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-signal-lime">
                    {{ __('fixnear.nav.my_reports') }}
                </a>
                <a href="{{ route('reports.create') }}" class="rounded-[var(--radius-btn)] bg-signal-lime px-3 py-1.5 text-xs sm:px-4 sm:py-2 sm:text-sm font-semibold text-[#202820] transition-colors hover:bg-[#e3ee83] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-paper">
                    {{ __('fixnear.nav.report_issue') }}
                </a>
            @else
                <a href="{{ route('admin.reports') }}" class="rounded-[var(--radius-btn)] border border-line px-2.5 py-1.5 text-xs sm:px-3 sm:py-2 sm:text-sm text-ink transition-colors hover:bg-elevated focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-signal-lime">
                    {{ __('fixnear.nav.admin_reports') }}
                </a>
            @endif

            <form method="POST" action="{{ route('logout') }}" class="inline">
                @csrf
                <button type="submit" class="rounded-[var(--radius-btn)] border border-danger/60 px-2.5 py-1.5 text-xs sm:px-3 sm:py-2 sm:text-sm text-danger transition-colors hover:bg-danger/10 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-danger">
                    {{ __('fixnear.auth.logout') }}
                </button>
            </form>
        @else
            <a href="{{ route('login') }}" class="rounded-[var(--radius-btn)] border border-line px-2.5 py-1.5 text-xs sm:px-3 sm:py-2 sm:text-sm text-ink transition-colors hover:bg-elevated focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-signal-lime">
                {{ __('fixnear.auth.login') }}
            </a>
            <a href="{{ route('register') }}" class="rounded-[var(--radius-btn)] bg-signal-lime px-3 py-1.5 text-xs sm:px-4 sm:py-2 sm:text-sm font-semibold text-[#202820] transition-colors hover:bg-[#e3ee83] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-paper">
                {{ __('fixnear.auth.register') }}
            </a>
        @endauth
    </div>
</nav>
