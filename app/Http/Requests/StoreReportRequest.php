<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreReportRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     * Only Admin and Technician may create reports.
     */
    public function authorize(): bool
    {
        return $this->user() && ($this->user()->isAdmin() || $this->user()->isTechnician());
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'patient_id'   => ['required', 'exists:patients,id,deleted_at,NULL'],
            'doctor_id'    => ['nullable', 'exists:users,id'],
            'report_date'  => ['required', 'date', 'before_or_equal:today'],
            'test_ids'     => ['nullable', 'array'],
            'test_ids.*'   => ['exists:tests,id,is_active,1'],
            'package_id'   => ['nullable', 'exists:packages,id,is_active,1'],
        ];
    }

    /**
     * Additional validation after the main rules pass.
     */
    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $hasTests   = ! empty($this->input('test_ids'));
            $hasPackage = ! empty($this->input('package_id'));

            if (! $hasTests && ! $hasPackage) {
                $validator->errors()->add('test_ids', 'You must select at least one test or a package.');
            }
        });
    }

    /**
     * Custom validation messages.
     */
    public function messages(): array
    {
        return [
            'patient_id.required' => 'Please select a patient.',
            'patient_id.exists'   => 'The selected patient does not exist.',
            'report_date.before_or_equal' => 'Report date cannot be in the future.',
        ];
    }
}
