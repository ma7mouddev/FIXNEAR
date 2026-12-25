<?php

namespace App\Models;

use App\Enums\ReportStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['title', 'description', 'category_id', 'location', 'image_path'])]
class Report extends Model
{
    use HasFactory;

    /**
     * Default status for new reports.
     */
    protected $attributes = [
        'status' => ReportStatus::Pending->value,
    ];

    /**
     * The attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status' => ReportStatus::class,
        ];
    }

    /**
     * The user who owns this report.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * The category of this report.
     */
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * The status change history for this report.
     */
    public function updates()
    {
        return $this->hasMany(ReportUpdate::class)->latest('created_at');
    }

    /**
     * Scope a query to only include the latest reports first.
     */
    public function scopeLatestFirst(Builder $query): Builder
    {
        return $query->orderBy('created_at', 'desc')->orderBy('id', 'desc');
    }

    /**
     * Scope a query to filter reports by status, category, or search text.
     */
    public function scopeFilter(Builder $query, array $filters): Builder
    {
        if (! empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (! empty($filters['category_id'])) {
            $query->where('category_id', $filters['category_id']);
        }

        if (! empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function (Builder $q) use ($search) {
                $q->where('title', 'like', '%'.addcslashes($search, '%\_\\').'%')
                    ->orWhere('description', 'like', '%'.addcslashes($search, '%\_\\').'%')
                    ->orWhere('location', 'like', '%'.addcslashes($search, '%\_\\').'%');
            });
        }

        return $query;
    }

    /**
     * Get the full URL to the stored image, if any.
     */
    public function getImageUrlAttribute(): ?string
    {
        if (! $this->image_path) {
            return null;
        }

        return asset('storage/'.$this->image_path);
    }
}
