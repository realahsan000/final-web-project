<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePatientRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     * Only Admin or Receptionist may register patients.
     */
    public function authorize(): bool
    {
        return $this->user() && ($this->user()->isAdmin() || $this->user()->isReceptionist());
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name'             => ['required', 'string', 'max:255'],
            'age'              => ['required', 'numeric', 'integer', 'min:0', 'max:150'],
            'gender'           => ['required', Rule::in(['Male', 'Female', 'Other'])],
            'phone'            => ['required', 'string', 'regex:/^03\d{2}-?\d{7}$/'],
            'address'          => ['nullable', 'string', 'max:500'],
            'referring_doctor' => ['nullable', 'string', 'max:255'],
            'doctor_id'        => ['nullable', 'exists:doctors,id'],
            'consultant_doctor'=> ['nullable', 'string', 'max:255'],
            'email'            => ['nullable', 'email', 'max:255'],
            'blood_group'      => ['nullable', 'string', 'max:10'],
            'cnic'             => ['nullable', 'string', 'regex:/^\d{5}-?\d{7}-?\d$/'],
            'marital_status'   => ['nullable', 'string', Rule::in(['Single', 'Married', 'Divorced', 'Widowed'])],
            'test_ids'         => ['nullable', 'array'],
            'test_ids.*'       => ['exists:tests,id'],
            'discount_type'    => ['nullable', 'string', Rule::in(['percentage', 'fixed'])],
            'discount_value'   => ['nullable', 'numeric', 'min:0'],
            'paid_amount'      => ['nullable', 'numeric', 'min:0'],
            'registration_date'=> 'nullable|date',
            'portal_enabled'   => 'nullable|boolean',
            'sample_source'    => ['required', 'string', Rule::in(['Collected at Lab', 'From Hospital', 'Collected at Home', 'Outside Referral Sample'])],
        ];
    }

    /**
     * Custom validation messages.
     */
    public function messages(): array
    {
        return [
            'name.required'    => 'Patient name is required.',
            'name.max'         => 'Patient name cannot exceed 255 characters.',
            'age.required'     => 'Patient age is required.',
            'age.numeric'      => 'Age must be a number.',
            'age.min'          => 'Age cannot be negative.',
            'age.max'          => 'Age cannot exceed 150.',
            'gender.required'  => 'Gender selection is required.',
            'gender.in'        => 'Gender must be Male, Female, or Other.',
            'phone.required'   => 'Phone number is required.',
            'phone.regex'      => 'Phone must be a valid Pakistani number (e.g. 0300-1234567 or 03001234567).',
            'cnic.regex'       => 'CNIC must be a valid format (e.g. 35201-1234567-1).',
            'email.email'      => 'Please enter a valid email address.',
            'sample_source.required' => 'Please select a sample source option.',
            'sample_source.in'      => 'Invalid sample source selection.',
        ];
    }
}
