<?php

namespace App\Livewire;

use App\Models\Category;
use App\Models\Report;
use App\Support\ReportRules;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Validator;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class ReportFilters extends Component
{
    use WithPagination;

    #[Url(except: '')]
    public ?string $search = null;

    #[Url(except: '')]
    public ?string $status = null;

    #[Url(except: '')]
    public ?int $category_id = null;

    #[Url(except: '')]
    public int $per_page = 10;

    #[Locked]
    public string $scope = 'public';

    public function mount(): void
    {
        if ($this->scope === 'admin') {
            Gate::authorize('updateStatus', Report::class);
        }

        $this->validateFilters();
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
        $this->validateFilters();
    }

    public function updatedStatus(): void
    {
        $this->resetPage();
        $this->validateFilters();
    }

    public function updatedCategoryId(): void
    {
        $this->resetPage();
        $this->validateFilters();
    }

    public function updatedPerPage(): void
    {
        $this->resetPage();
        $this->validateFilters();
    }

    protected function validateFilters(): void
    {
        $data = [
            'search' => $this->search,
            'status' => $this->status,
            'category_id' => $this->category_id,
            'per_page' => $this->per_page,
        ];

        $validator = Validator::make($data, ReportRules::filters());

        if ($validator->fails()) {
            $this->search = null;
            $this->status = null;
            $this->category_id = null;
            $this->per_page = config('fixnear.per_page_default');
        }
    }

    public function reports()
    {
        $query = Report::with('category', 'user:id,name')->filter([
            'status' => $this->status,
            'category_id' => $this->category_id,
            'search' => $this->search,
        ])->latestFirst();

        if ($this->scope === 'mine') {
            $query->where('user_id', auth()->id());
        } elseif ($this->scope === 'admin') {
            Gate::authorize('updateStatus', Report::class);
        }

        return $query->paginate($this->per_page);
    }

    public function categories()
    {
        return Category::orderBy('name')->get();
    }

    public function render()
    {
        return view('livewire.report-filters', [
            'reports' => $this->reports(),
            'categories' => $this->categories(),
        ]);
    }
}
