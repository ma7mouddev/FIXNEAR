<?php

namespace App\Livewire;

use App\Actions\Reports\DeleteReport;
use App\Actions\Reports\StoreReport;
use App\Actions\Reports\UpdateReport;
use App\Models\Category;
use App\Models\Report;
use App\Support\ReportRules;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Gate;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithFileUploads;

class ReportForm extends Component
{
    use WithFileUploads;

    #[Locked]
    public ?int $reportId = null;

    public string $title = '';

    public string $description = '';

    public int $category_id = 0;

    public string $location = '';

    public ?UploadedFile $image = null;

    #[Locked]
    public bool $editing = false;

    public function mount(): void
    {
        if ($this->reportId) {
            $this->editing = true;
            $report = Report::findOrFail($this->reportId);

            Gate::authorize('update', $report);

            $this->title = $report->title;
            $this->description = $report->description;
            $this->category_id = $report->category_id;
            $this->location = $report->location;
        } else {
            Gate::authorize('create', Report::class);
        }
    }

    public function save(): void
    {
        $validated = $this->validate(ReportRules::report());

        if ($this->editing && $this->reportId) {
            $report = Report::findOrFail($this->reportId);
            Gate::authorize('update', $report);

            app(UpdateReport::class)->handle($report, auth()->user(), $validated, $this->image);

            $this->dispatch('report-updated');
            $this->redirect(route('reports.show', $report));

            return;
        }

        Gate::authorize('create', Report::class);
        $report = app(StoreReport::class)->handle(auth()->user(), $validated, $this->image);

        $this->dispatch('report-created');
        $this->redirect(route('reports.show', $report));
    }

    public function delete(): void
    {
        if (! $this->reportId) {
            return;
        }

        $report = Report::findOrFail($this->reportId);
        Gate::authorize('delete', $report);

        app(DeleteReport::class)->handle($report, auth()->user());

        $this->dispatch('report-deleted');
        $this->redirect(route('reports.index'));
    }

    public function render()
    {
        return view('livewire.report-form', [
            'categories' => Category::orderBy('name')->get(),
            'report' => $this->reportId ? Report::find($this->reportId) : null,
        ]);
    }
}
