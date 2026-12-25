@props(['action', 'method' => 'POST', 'report' => null, 'categories', 'buttonLabel'])

<form action="{{ $action }}" method="{{ $method }}" class="rounded-[var(--radius-card)] border border-line bg-surface p-6" enctype="multipart/form-data">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    <h2 class="mb-6 font-heading text-xl font-bold text-ink">{{ $buttonLabel }}</h2>

    <div class="mb-4">
        <label for="report-title" class="mb-1.5 block text-sm font-medium text-ink">{{ __('fixnear.reports.title') }}</label>
        <input id="report-title" type="text" name="title" value="{{ old('title', $report?->title ?? '') }}" required
            class="w-full rounded-[var(--radius-btn)] border border-line bg-input px-3 py-2 text-ink focus:border-signal-lime focus:outline-none focus:ring-2 focus:ring-signal-lime/30 @error('title') border-danger @enderror">
        @error('title') <p class="mt-1 text-xs text-danger">{{ $message }}</p> @enderror
    </div>

    <div class="mb-4">
        <label for="report-description" class="mb-1.5 block text-sm font-medium text-ink">{{ __('fixnear.reports.description') }}</label>
        <textarea id="report-description" name="description" rows="5" required
            class="w-full rounded-[var(--radius-btn)] border border-line bg-input px-3 py-2 text-ink focus:border-signal-lime focus:outline-none focus:ring-2 focus:ring-signal-lime/30 @error('description') border-danger @enderror">{{ old('description', $report?->description ?? '') }}</textarea>
        @error('description') <p class="mt-1 text-xs text-danger">{{ $message }}</p> @enderror
        <p class="mt-1 text-xs text-ink-75">{{ __('fixnear.reports.description_hint') }}</p>
    </div>

    <div class="mb-4">
        <label for="report-category" class="mb-1.5 block text-sm font-medium text-ink">{{ __('fixnear.reports.category') }}</label>
        <select id="report-category" name="category_id" required class="w-full rounded-[var(--radius-btn)] border border-line bg-input px-3 py-2 text-ink focus:border-signal-lime focus:outline-none focus:ring-2 focus:ring-signal-lime/30">
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected(old('category_id', $report?->category_id) == $category->id)>{{ $category->label ?? $category->name }}</option>
            @endforeach
        </select>
    </div>

    <div class="mb-4">
        <label for="report-location" class="mb-1.5 block text-sm font-medium text-ink">{{ __('fixnear.reports.location') }}</label>
        <input id="report-location" type="text" name="location" value="{{ old('location', $report?->location ?? '') }}" required
            class="w-full rounded-[var(--radius-btn)] border border-line bg-input px-3 py-2 text-ink focus:border-signal-lime focus:outline-none focus:ring-2 focus:ring-signal-lime/30 @error('location') border-danger @enderror"
            placeholder="{{ __('fixnear.reports.location_placeholder') }}">
        @error('location') <p class="mt-1 text-xs text-danger">{{ $message }}</p> @enderror
    </div>

    <div class="mb-6">
        <label for="report-image" class="mb-1.5 block text-sm font-medium text-ink">{{ __('fixnear.reports.image') }}</label>
        <p class="mb-2 text-xs text-ink-75">{{ __('fixnear.reports.image_help') }}</p>
        <input id="report-image" type="file" name="image" accept="image/jpeg,image/png,image/webp" class="block w-full text-sm text-ink-75 file:mr-3 file:rounded-md file:border-0 file:bg-field-green file:px-4 file:py-2 file:font-semibold file:text-[#EEECE4]">
        @error('image') <p class="mt-1 text-xs text-danger">{{ $message }}</p> @enderror
    </div>

    @if ($report && $report->image_url)
        <div class="mb-6">
            <p class="mb-2 text-xs text-ink-75">{{ __('fixnear.reports.current_image') }}</p>
            <img src="{{ $report->image_url }}" alt="" class="max-h-32 rounded-md border border-line object-cover">
            <p class="mt-2 text-xs text-ink-75">{{ __('fixnear.reports.replace_image') }}</p>
        </div>
    @endif

    <button type="submit" class="w-full rounded-[var(--radius-btn)] bg-signal-lime py-3 font-heading font-semibold text-[#202820] transition-colors hover:bg-[#e3ee83] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-paper">
        {{ $buttonLabel }}
    </button>
</form>
