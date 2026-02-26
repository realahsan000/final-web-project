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
            'name'           => ['required', 'string', 'max:255'],
            'description'    => ['nullable', 'string', 'max:1000'],
            'tests'          => ['required', 'array', 'min:1'],
            'tests.*'        => ['exists:tests,id,is_active,1'],
            'total_price'    => ['required', 'numeric', 'min:0'],
            'discount_type'  => ['nullable', 'string', 'in:fixed,percentage', 'required_with:discount_value'],
            'discount_value' => ['nullable', 'numeric', 'min:0', 'required_with:discount_type'],
            'is_active'      => ['nullable', 'boolean'],
        ];
    }

    /**
     * Additional validation logic.
     */
    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $discountType  = $this->input('discount_type');
            $discountValue = $this->input('discount_value');
            $totalPrice    = (string) $this->input('total_price');

            if (empty($this->input('tests'))) {
                return;
            }

            // Calculate the raw sum of selected tests
            $tests = \App\Models\Test::whereIn('id', $this->input('tests'))->get();
            $sum = '0.00';
            foreach ($tests as $test) {
                $sum = bcadd($sum, (string) $test->price, 2);
            }

            // Case 1: Manual Total Price Override - must not exceed sum
            if (bccomp($totalPrice, $sum, 2) === 1) {
                $validator->errors()->add('total_price', "Final price (Rs {$totalPrice}) cannot exceed the total sum of tests (Rs {$sum}).");
            }

            // Case 2: Fixed Discount Value - must not exceed sum
            if ($discountType === \App\Models\Package::DISCOUNT_FIXED && $discountValue > 0) {
                if (bccomp((string) $discountValue, $sum, 2) === 1) {
                    $validator->errors()->add('discount_value', "Discount cannot exceed the total sum of tests (Rs {$sum}).");
                }
            }
        });
    }

    /**
     * Custom validation messages.
     */
    public function messages(): array
    {
        return [
            'tests.required' => 'Please select at least one active test for the package.',
            'tests.min'      => 'Please select at least one active test for the package.',
            'tests.*.exists' => 'One or more selected tests are invalid or inactive.',
        ];
    }
}
