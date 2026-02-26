<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateReportResultsRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     * Only Admin and Technician may enter results, AND the report must be editable.
     */
    public function authorize(): bool
    {
        $user = $this->user();
        if (! $user || (! $user->isAdmin() && ! $user->isTechnician())) {
            return false;
        }

        // Check report editability (route model binding)
        $report = $this->route('report');
        if ($report && ! $report->isEditableBy($user)) {
            return false;
        }

        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'results'                  => ['required', 'array', 'min:1'],
            'results.*.result_value'   => ['nullable', 'numeric', 'min:0', 'max:999999.9999'],
        ];
    }

    /**
     * Custom validation messages.
     */
    public function messages(): array
    {
        return [
            'results.required'                   => 'No result data was submitted.',
            'results.*.result_value.numeric'     => 'Result values must be numeric.',
            'results.*.result_value.min'         => 'Result values cannot be negative.',
            'results.*.result_value.max'         => 'Result value exceeds the maximum allowed range.',
        ];
    }
}
