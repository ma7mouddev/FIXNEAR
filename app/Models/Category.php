<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['name', 'label', 'description'])]
class Category extends Model
{
    use HasFactory;

    /**
     * Return the English category label, with safe fallbacks for older records.
     */
    protected function label(): Attribute
    {
        return Attribute::get(fn (?string $value): string => $value
            ?? $this->attributes['name']
            ?? 'Other');
    }

    /**
     * The reports in this category.
     */
    public function reports()
    {
        return $this->hasMany(Report::class);
    }
}
