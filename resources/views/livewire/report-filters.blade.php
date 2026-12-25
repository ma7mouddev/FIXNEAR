<div>
    <div class="mb-6 grid grid-cols-1 gap-3 rounded-[var(--radius-card)] border border-line bg-surface p-3 sm:p-4 sm:grid-cols-2 lg:grid-cols-4">
        <div>
            <label for="report-search" class="mb-1.5 block text-xs font-semibold text-ink-75">{{ __('fixnear.filters.search') }}</label>
            <input id="report-search" type="search" wire:model.live.debounce.500ms="search" placeholder="{{ __('fixnear.reports.search_placeholder') }}"
                class="w-full rounded-md border border-line bg-input px-3 py-2 text-sm text-ink placeholder:text-muted focus:border-signal-lime focus:outline-none focus:ring-2 focus:ring-signal-lime/30">
        </div>
        <div>
            <label for="report-status" class="mb-1.5 block text-xs font-semibold text-ink-75">{{ __('fixnear.filters.status') }}</label>
            <select id="report-status" wire:model.live="status" class="w-full rounded-md border border-line bg-input px-3 py-2 text-sm text-ink focus:border-signal-lime focus:outline-none focus:ring-2 focus:ring-signal-lime/30">
                <option value="">{{ __('fixnear.filters.all_statuses') }}</option>
                @foreach (\App\Enums\ReportStatus::cases() as $statusOption)
                    <option value="{{ $statusOption->value }}">{{ $statusOption->label() }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="report-category" class="mb-1.5 block text-xs font-semibold text-ink-75">{{ __('fixnear.filters.category') }}</label>
            <select id="report-category" wire:model.live="category_id" class="w-full rounded-md border border-line bg-input px-3 py-2 text-sm text-ink focus:border-signal-lime focus:outline-none focus:ring-2 focus:ring-signal-lime/30">
                <option value="">{{ __('fixnear.filters.all_categories') }}</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}">{{ $category->label ?? $category->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="flex items-end">
            <label for="report-per-page" class="sr-only">{{ __('fixnear.filters.per_page') }}</label>
            <select id="report-per-page" wire:model.live="per_page" class="w-full rounded-md border border-line bg-input px-3 py-2 text-sm text-ink focus:border-signal-lime focus:outline-none focus:ring-2 focus:ring-signal-lime/30">
                <option value="10">10 {{ __('fixnear.filters.per_page') }}</option>
                <option value="20">20 {{ __('fixnear.filters.per_page') }}</option>
            </select>
        </div>
    </div>

    <div wire:loading.delay class="mb-4 text-xs font-medium text-signal-lime" role="status">Updating reports...</div>

    @if ($reports->count())
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($reports as $report)
                <x-report-card :report="$report" />
            @endforeach
        </div>
        <div class="mt-6 flex justify-center">
            {{ $reports->links() }}
        </div>
    @else
        <x-empty-state :message="__('fixnear.reports.no_reports')" />
    @endif
</div>
