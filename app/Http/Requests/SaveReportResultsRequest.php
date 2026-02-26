<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SaveReportResultsRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            'results'                         => ['required', 'array', 'min:1'],
            'results.*.test_id'               => ['required', 'exists:tests,id'],
            'results.*.test_component_name'   => ['required', 'string', 'max:255'],
            'results.*.result_value'          => ['required', 'string', 'max:255'],
            'results.*.unit'                  => ['nullable', 'string', 'max:50'],
            'results.*.normal_range'          => ['nullable', 'string', 'max:100'],
        ];
    }

    /**
     * Custom error messages.
     */
    public function messages(): array
    {
        return [
            'results.required'                        => 'Please enter at least one result.',
            'results.*.test_component_name.required'  => 'Component name is required for each result row.',
            'results.*.result_value.required'         => 'Result value is required for each component.',
        ];
    }
}
