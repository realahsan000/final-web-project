<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateTestRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     * Only Admin may manage tests.
     */
    public function authorize(): bool
    {
        return $this->user() && $this->user()->isAdmin();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'category_id' => ['required', 'exists:test_categories,id'],
            'name'        => ['required', 'string', 'max:255', Rule::unique('tests', 'name')->ignore($this->route('test'))],
            'short_name'  => ['nullable', 'string', 'max:50'],
            'price'       => ['required', 'numeric', 'min:0'],
            'unit'        => ['nullable', 'string', 'max:50'],
            'is_active'   => ['nullable', 'boolean'],
            'test_frequency'    => ['nullable', 'string', 'max:50'],
            'report_turnaround' => ['nullable', 'string', 'max:50'],
            'report_format'      => ['nullable', 'string', 'in:standard,graphical_trend,glucose_bar'],
            'report_description' => ['nullable', 'string', 'max:2000'],
            'report_reference'   => ['nullable', 'string', 'max:500'],
        ];
    }

    /**
     * Custom validation messages.
     */
    public function messages(): array
    {
        return [
            'name.unique'        => 'A test with this name already exists.',
            'category_id.exists' => 'The selected category does not exist.',
            'price.min'          => 'Price cannot be negative.',
        ];
    }
}
