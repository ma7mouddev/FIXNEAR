<?php

namespace App\Http\Requests\Report;

use App\Support\ReportRules;
use Illuminate\Foundation\Http\FormRequest;

class StoreReportRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->isCitizen() ?? false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, array>
     */
    public function rules(): array
    {
        return ReportRules::report();
    }

    /**
     * Prepare the data for validation (normalize email-like inputs).
     */
    protected function prepareForValidation(): void
    {
        //
    }
}
