<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreLabReportRequest extends FormRequest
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
            'patient_id'    => ['required', 'exists:patients,id'],
            'visit_id'      => ['required', 'exists:patient_visits,id'],
            'test_ids'      => ['required', 'array', 'min:1'],
            'test_ids.*'    => ['exists:tests,id'],
            'report_date'   => ['required', 'date', 'before_or_equal:today'],
            'clinical_info' => ['nullable', 'string'],
            'location'      => ['nullable', 'string', 'max:100'],
            'account_number'=> ['nullable', 'string', 'max:50'],
        ];
    }

    /**
     * Custom validation: ensure visit belongs to selected patient.
     */
    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            if ($this->patient_id && $this->visit_id) {
                $visitBelongsToPatient = \App\Models\PatientVisit::where('id', $this->visit_id)
                    ->where('patient_id', $this->patient_id)
                    ->exists();

                if (! $visitBelongsToPatient) {
                    $validator->errors()->add('visit_id', 'The selected visit does not belong to the selected patient.');
                }
            }
        });
    }

    /**
     * Custom error messages.
     */
    public function messages(): array
    {
        return [
            'patient_id.required'  => 'Please select a patient.',
            'patient_id.exists'    => 'The selected patient is invalid.',
            'visit_id.required'    => 'Please select a visit.',
            'visit_id.exists'      => 'The selected visit is invalid.',
            'test_ids.required'    => 'Please select at least one test.',
            'test_ids.min'         => 'Please select at least one test.',
            'report_date.required' => 'Report date is required.',
            'report_date.before_or_equal' => 'Report date cannot be in the future.',
        ];
    }
}
