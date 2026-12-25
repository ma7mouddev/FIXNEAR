<div class="mx-auto max-w-2xl">
    <form wire:submit="save" class="rounded-[var(--radius-card)] border border-line bg-surface p-4 sm:p-6">
        <div class="mb-5">
            <p class="mb-2 text-xs font-semibold uppercase tracking-[0.14em] text-signal-lime">{{ $editing ? 'Update submission' : 'Community contribution' }}</p>
            <h1 class="font-heading text-xl font-bold text-ink">{{ $editing ? __('fixnear.reports.edit') : __('fixnear.reports.create_title') }}</h1>
        </div>

        @if ($errors->hasAny(['title', 'description', 'category_id', 'location', 'image']))
            <div class="mb-5"><x-alert type="error">{{ __('fixnear.reports.fix_errors') }}</x-alert></div>
        @endif

        <div class="mb-5">
            <label for="report-title" class="mb-1.5 block text-sm font-medium text-ink">{{ __('fixnear.reports.title') }}</label>
            <input id="report-title" type="text" wire:model="title" required maxlength="150"
                class="w-full rounded-[var(--radius-btn)] border border-line bg-input px-3 py-2.5 text-ink focus:border-signal-lime focus:outline-none focus:ring-2 focus:ring-signal-lime/30 @error('title') border-danger @enderror">
            @error('title') <p class="mt-1 text-xs text-danger">{{ $message }}</p> @enderror
        </div>

        <div class="mb-5">
            <label for="report-description" class="mb-1.5 block text-sm font-medium text-ink">{{ __('fixnear.reports.description') }}</label>
            <textarea id="report-description" wire:model="description" rows="5" required
                class="w-full rounded-[var(--radius-btn)] border border-line bg-input px-3 py-2.5 text-ink focus:border-signal-lime focus:outline-none focus:ring-2 focus:ring-signal-lime/30 @error('description') border-danger @enderror"></textarea>
            <p class="mt-1 text-xs text-ink-75">{{ __('fixnear.reports.description_hint') }}</p>
            @error('description') <p class="mt-1 text-xs text-danger">{{ $message }}</p> @enderror
        </div>

        <div class="mb-5">
            <label for="report-category" class="mb-1.5 block text-sm font-medium text-ink">{{ __('fixnear.reports.category') }}</label>
            <select id="report-category" wire:model="category_id" required
                class="w-full rounded-[var(--radius-btn)] border border-line bg-input px-3 py-2.5 text-ink focus:border-signal-lime focus:outline-none focus:ring-2 focus:ring-signal-lime/30">
                <option value="0">{{ __('fixnear.filters.all_categories') }}</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}">{{ $category->label ?? $category->name }}</option>
                @endforeach
            </select>
            @error('category_id') <p class="mt-1 text-xs text-danger">{{ $message }}</p> @enderror
        </div>

        <div class="mb-5">
            <label for="report-location" class="mb-1.5 block text-sm font-medium text-ink">{{ __('fixnear.reports.location') }}</label>
            <input id="report-location" type="text" wire:model="location" required placeholder="{{ __('fixnear.reports.location_placeholder') }}"
                class="w-full rounded-[var(--radius-btn)] border border-line bg-input px-3 py-2.5 text-ink placeholder:text-muted focus:border-signal-lime focus:outline-none focus:ring-2 focus:ring-signal-lime/30 @error('location') border-danger @enderror">
            @error('location') <p class="mt-1 text-xs text-danger">{{ $message }}</p> @enderror
        </div>

        <div class="mb-5">
            <label for="report-image" class="mb-1.5 block text-sm font-medium text-ink">{{ __('fixnear.reports.image') }}</label>
            <p class="mb-2 text-xs text-ink-75">{{ __('fixnear.reports.image_help') }}</p>
            <input id="report-image" type="file" wire:model="image" accept="image/jpeg,image/png,image/webp" class="block w-full text-sm text-ink-75 file:mr-3 file:rounded-md file:border-0 file:bg-field-green file:px-4 file:py-2 file:font-semibold file:text-[#EEECE4]">
            @error('image') <p class="mt-1 text-xs text-danger">{{ $message }}</p> @enderror
            <div wire:loading wire:target="image" class="mt-2 text-xs text-signal-lime" role="status">Uploading photo...</div>

            @if ($report && $report->image_url)
                <div class="mt-4">
                    <p class="mb-2 text-xs text-ink-75">{{ __('fixnear.reports.current_image') }}</p>
                    <img src="{{ $report->image_url }}" alt="" class="max-h-36 rounded-md border border-line object-cover">
                </div>
            @endif
        </div>

        <div class="flex flex-col gap-3 sm:flex-row">
            <button type="submit" wire:loading.attr="disabled" wire:target="save,image" class="flex-1 rounded-[var(--radius-btn)] bg-signal-lime px-5 py-2.5 font-heading font-bold text-[#202820] transition-colors hover:bg-[#e3ee83] disabled:cursor-wait disabled:opacity-60">
                {{ $editing ? __('fixnear.reports.save_changes') : __('fixnear.reports.submit') }}
            </button>

            @if ($editing)
                <button type="button" wire:click="delete" wire:confirm="{{ __('fixnear.reports.delete_confirm') }}" class="rounded-[var(--radius-btn)] border border-danger px-5 py-3 font-semibold text-danger transition-colors hover:bg-danger/10">
                    {{ __('fixnear.reports.delete') }}
                </button>
            @endif
        </div>
    </form>
</div>
