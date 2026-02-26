<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePackageRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     * Only Admin may manage packages.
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
            'name'        => ['required', 'string', 'max:255'],
            'tests'       => ['required', 'array', 'min:1'],
            'tests.*'     => ['exists:tests,id'],
            'total_price' => ['required', 'numeric', 'min:0'],
            'is_active'   => ['nullable', 'boolean'],
        ];
    }

    /**
     * Custom validation messages.
     */
    public function messages(): array
    {
        return [
            'tests.required'  => 'Please select at least one test for the package.',
            'tests.min'       => 'Please select at least one test for the package.',
            'total_price.min' => 'Total price cannot be negative.',
        ];
    }
}
