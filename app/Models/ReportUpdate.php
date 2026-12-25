<?php

namespace App\Models;

use App\Enums\ReportStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable([])]
class ReportUpdate extends Model
{
    use HasFactory;

    /**
     * No mass-assignment allowed; instances are created with explicit assignment.
     *
     * @var array<string>
     */
    protected $guarded = ['*'];

    const UPDATED_AT = null;

    /**
     * The attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'old_status' => ReportStatus::class,
            'new_status' => ReportStatus::class,
        ];
    }

    /**
     * The report this update belongs to.
     */
    public function report()
    {
        return $this->belongsTo(Report::class);
    }

    /**
     * The admin user who performed the status change.
     */
    public function admin()
    {
        return $this->belongsTo(User::class, 'admin_id');
    }

    /**
     * Scope a query to only include the latest updates first.
     */
    public function scopeLatestFirst(Builder $query): Builder
    {
        return $query->orderBy('created_at', 'desc');
    }
}
