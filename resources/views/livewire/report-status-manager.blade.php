<section class="mb-6 rounded-[var(--radius-card)] border border-line bg-surface p-5" aria-labelledby="status-manager-title">
    <h2 id="status-manager-title" class="mb-4 font-heading text-base font-semibold text-ink">{{ __('fixnear.admin.change_status') }}</h2>

    <p class="mb-4 text-sm text-ink-75">
        {{ __('fixnear.admin.current_status') }}:
        <span class="font-semibold text-ink">{{ $currentStatus?->label() ?? '—' }}</span>
    </p>

    @if (count($allowedTransitions) === 0)
        <p class="text-sm text-ink-75">{{ __('fixnear.admin.final_status') }}</p>
    @else
        <form wire:submit="save" class="space-y-3">
            <div>
                <label for="new-report-status" class="mb-1.5 block text-xs font-semibold text-ink-75">{{ __('fixnear.admin.new_status') }}</label>
                <select id="new-report-status" wire:model.live="newStatus" class="w-full rounded-md border border-line bg-input px-3 py-2 text-sm text-ink focus:border-signal-lime focus:outline-none focus:ring-2 focus:ring-signal-lime/30">
                    <option value="">{{ __('fixnear.admin.choose_status') }}</option>
                    @foreach ($allowedTransitions as $value)
                        <option value="{{ $value }}">{{ __('fixnear.statuses.'.$value) }}</option>
                    @endforeach
                </select>
                @error('newStatus') <p class="mt-1 text-xs text-danger">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="status-note" class="mb-1.5 block text-xs font-semibold text-ink-75">Update note</label>
                <textarea id="status-note" wire:model="note" rows="3" maxlength="1000" placeholder="{{ __('fixnear.admin.note_placeholder') }}"
                    class="w-full rounded-md border border-line bg-input px-3 py-2 text-sm text-ink placeholder:text-muted focus:border-signal-lime focus:outline-none focus:ring-2 focus:ring-signal-lime/30"></textarea>
                @error('note') <p class="mt-1 text-xs text-danger">{{ $message }}</p> @enderror
            </div>

            <button type="submit" wire:loading.attr="disabled" class="rounded-md bg-field-green px-4 py-2.5 text-sm font-semibold text-[#EEECE4] transition-colors hover:bg-[#426b56] disabled:cursor-wait disabled:opacity-60">
                {{ __('fixnear.admin.update') }}
            </button>
        </form>
    @endif
</section>
