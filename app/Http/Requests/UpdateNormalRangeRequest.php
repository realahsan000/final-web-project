<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateNormalRangeRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     * Only Admin may manage normal ranges.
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
        $testId  = $this->route('test')?->id ?? $this->route('test');
        $rangeId = $this->route('range')?->id ?? $this->route('range');

        return [
            'gender'    => [
                'required',
                Rule::in(['male', 'female', 'child']),
                Rule::unique('test_normal_ranges')->where(function ($query) use ($testId) {
                    return $query->where('test_id', $testId);
                })->ignore($rangeId),
            ],
            'min_value' => ['required', 'numeric', 'min:0'],
            'max_value' => ['required', 'numeric', 'min:0', 'gt:min_value'],
        ];
    }

    /**
     * Custom validation messages.
     */
    public function messages(): array
    {
        return [
            'gender.unique'  => 'A normal range for this gender already exists for this test.',
            'gender.in'      => 'Gender must be male, female, or child.',
            'max_value.gt'   => 'Max value must be greater than min value.',
        ];
    }
}
