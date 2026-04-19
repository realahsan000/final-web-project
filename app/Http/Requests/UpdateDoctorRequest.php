<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateDoctorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() && $this->user()->isAdmin();
    }

    public function rules(): array
    {
        return [
            'doctor_name'      => ['required', 'string', 'max:255'],
            'phone'            => ['nullable', 'string', 'max:20'],
            'commission_type'  => ['required', 'in:percentage,fixed'],
            'commission_value' => ['required', 'numeric', 'min:0'],
            'status'           => ['required', 'in:active,inactive'],
            'photo'            => ['nullable', 'image', 'mimes:jpeg,png,jpg', 'max:2048'],
            'shortcut_id'      => ['nullable', 'integer', 'min:1',
                                   Rule::unique('doctors', 'shortcut_id')->ignore($this->route('doctor'))],
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            if ($this->commission_type === 'percentage' && $this->commission_value > 100) {
                $validator->errors()->add('commission_value', 'Percentage commission must be between 0 and 100.');
            }
        });
    }
}
