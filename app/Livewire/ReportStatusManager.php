<?php

namespace App\Livewire;

use App\Actions\Reports\ChangeReportStatus;
use App\Enums\ReportStatus;
use App\Models\Report;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Locked;
use Livewire\Component;

class ReportStatusManager extends Component
{
    #[Locked]
    public int $reportId;

    public ?string $newStatus = null;

    public ?string $note = null;

    public function mount(): void
    {
        Gate::authorize('updateStatus', Report::class);

        $this->newStatus = null;
        $this->note = null;
    }

    public function updatedNewStatus(): void
    {
        if (! $this->newStatus) {
            return;
        }

        $this->validate([
            'newStatus' => ['required', Rule::in(ReportStatus::values())],
        ]);

        $report = Report::findOrFail($this->reportId);
        $target = ReportStatus::from($this->newStatus);

        if (! $report->status->canTransitionTo($target)) {
            $this->newStatus = null;
            $this->addError('newStatus', __('fixnear.errors.invalid_transition'));
        }
    }

    public function save(ChangeReportStatus $changeStatus): void
    {
        Gate::authorize('updateStatus', Report::class);

        $validated = $this->validate([
            'newStatus' => ['required', Rule::in(ReportStatus::values())],
            'note' => ['nullable', 'string', 'max:1000'],
        ]);

        $report = Report::findOrFail($this->reportId);
        $target = ReportStatus::from($validated['newStatus']);

        if (! $report->status->canTransitionTo($target)) {
            $this->addError('newStatus', __('fixnear.errors.invalid_transition'));

            return;
        }

        $changeStatus->handle($report, auth()->user(), $target, $validated['note'] ?? null);

        $this->newStatus = null;
        $this->note = null;

        $this->dispatch('status-changed');
        $this->redirectRoute('admin.reports.show', ['report' => $report->getKey()], navigate: true);
    }

    public function render()
    {
        $report = Report::findOrFail($this->reportId);
        $current = $report->status;
        $allowed = ReportStatus::allowedTransitions()[$current->value] ?? [];

        return view('livewire.report-status-manager', [
            'report' => $report,
            'currentStatus' => $current,
            'allowedTransitions' => $allowed,
        ]);
    }
}
