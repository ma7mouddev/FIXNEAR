<?php

namespace App\Http\Requests\Report;

use App\Support\ReportRules;
use Illuminate\Foundation\Http\FormRequest;

class IndexReportRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, array>
     */
    public function rules(): array
    {
        return ReportRules::filters();
    }
}
