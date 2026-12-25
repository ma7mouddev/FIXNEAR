<?php

namespace App\Support;

use Illuminate\Validation\Rule;

class ReportRules
{
    /**
     * Validation rules for creating/updating a report.
     *
     * @return array<string, array>
     */
    public static function report(): array
    {
        return [
            'title' => ['required', 'string', 'max:120'],
            'description' => ['required', 'string', 'min:20', 'max:2000'],
            'category_id' => ['required', 'exists:categories,id'],
            'location' => ['required', 'string', 'max:180'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:'.config('fixnear.image_max_kb')],
        ];
    }

    /**
     * Validation rules for filtering the public reports list.
     *
     * @return array<string, array>
     */
    public static function filters(): array
    {
        return [
            'search' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', Rule::in(['pending', 'in_progress', 'resolved', 'rejected'])],
            'category_id' => ['nullable', 'exists:categories,id'],
            'page' => ['nullable', 'integer', 'min:1'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:'.config('fixnear.per_page_max')],
        ];
    }

    /**
     * Validation rules for changing a report status.
     *
     * @return array<string, array>
     */
    public static function status(): array
    {
        return [
            'status' => ['required', Rule::in(['in_progress', 'resolved', 'rejected'])],
            'note' => ['nullable', 'string', 'max:500'],
        ];
    }
}
